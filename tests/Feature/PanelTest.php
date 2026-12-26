<?php

namespace Tests\Feature;

use App\Mail\CorreoGuardado;
use App\Models\Correo;
use App\Models\Mensaje;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PanelTest extends TestCase
{
    use RefreshDatabase;

    private function mensaje(string $nombre = 'Ana Pérez'): Mensaje
    {
        return Mensaje::create([
            'nombre' => $nombre,
            'correo' => 'ana@example.com',
            'mensaje' => '<b>Hola</b>',
        ]);
    }

    public function test_sin_clave_no_se_ve_ni_se_cambia_nada(): void
    {
        $mensaje = $this->mensaje();
        $correo = $mensaje->correos()->create(['tipo' => 'aviso', 'para' => 'a@example.com', 'asunto' => 'a', 'cuerpo' => 'a']);

        $this->get('/panel')->assertRedirect(route('login'));
        $this->get('/panel/correos')->assertRedirect(route('login'));
        $this->get("/panel/mensajes/{$mensaje->id}")->assertRedirect(route('login'));
        $this->patch("/panel/mensajes/{$mensaje->id}", ['estado' => 'archivado'])->assertRedirect(route('login'));
        $this->post("/panel/mensajes/{$mensaje->id}/responder", ['respuesta' => 'x'])->assertRedirect(route('login'));
        $this->post("/panel/correos/{$correo->id}/reintentar")->assertRedirect(route('login'));
        $this->delete("/panel/mensajes/{$mensaje->id}")->assertRedirect(route('login'));

        $this->assertSame('nuevo', $mensaje->fresh()->estado);
    }

    public function test_la_pagina_principal_es_igual_para_todos(): void
    {
        $this->mensaje();
        $revisar = fn () => $this->get('/')->assertOk()->assertSee('Deja tu mensaje')
            ->assertDontSee('Ana Pérez')->assertDontSee('/panel');

        $revisar();
        $this->actingAs(User::factory()->create());
        $revisar();
    }

    public function test_entra_con_la_clave_y_frena_los_intentos(): void
    {
        $usuario = User::factory()->create(['password' => 'clave-de-prueba']);

        $this->post('/panel/entrar', ['email' => $usuario->email, 'password' => 'clave-de-prueba'])->assertRedirect(route('panel'));
        $this->assertAuthenticatedAs($usuario);
        $this->post('/panel/salir')->assertRedirect(route('login'));
        $this->assertGuest('web');
        $this->app['auth']->shouldUse('web');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/panel/entrar', ['email' => $usuario->email, 'password' => 'otra']);
        }
        $this->post('/panel/entrar', ['email' => $usuario->email, 'password' => 'clave-de-prueba']);
        $this->assertGuest('web');
    }

    public function test_muestra_filtra_y_escapa_los_mensajes(): void
    {
        $this->actingAs(User::factory()->create());
        $mensaje = $this->mensaje();
        $this->mensaje('Luis Soto')->update(['estado' => 'archivado']);

        $this->get('/panel')->assertOk()->assertSee('Ana Pérez')->assertSee('Luis Soto')
            ->assertHeader('Cache-Control', 'no-store, private');
        $this->get('/panel?estado=nuevo')->assertSee('Ana Pérez')->assertDontSee('Luis Soto');
        $this->get('/panel?buscar=Luis')->assertSee('Luis Soto')->assertDontSee('Ana Pérez');
        $this->get("/panel/mensajes/{$mensaje->id}")->assertOk()->assertSee('&lt;b&gt;Hola', false);
    }

    public function test_responde_y_guarda_la_respuesta(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->create());
        $mensaje = $this->mensaje();

        $this->post("/panel/mensajes/{$mensaje->id}/responder", ['respuesta' => 'Hola, Ana.'])->assertSessionHas('aviso');

        $this->assertSame('respondido', $mensaje->fresh()->estado);
        $this->assertSame(['respuesta', 'Hola, Ana.', 'ana@example.com'], [Correo::sole()->tipo, Correo::sole()->cuerpo, Correo::sole()->para]);
        Mail::assertSent(CorreoGuardado::class, fn ($m) => $m->hasTo('ana@example.com') && $m->hasReplyTo(config('agenda.correo')));
        $this->get('/panel/correos')->assertOk()->assertSee('Hola, Ana.');
    }

    public function test_reintenta_solo_lo_que_no_salio(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->create());
        $correo = $this->mensaje()->correos()->create(['tipo' => 'respuesta', 'para' => 'ana@example.com', 'asunto' => 'a', 'cuerpo' => 'a', 'estado' => 'fallido']);

        $this->post("/panel/correos/{$correo->id}/reintentar");
        $this->post("/panel/correos/{$correo->id}/reintentar");

        Mail::assertSent(CorreoGuardado::class, 1);
        $this->assertSame('enviado', $correo->fresh()->estado);
    }

    public function test_guarda_la_nota_y_borra_todo_junto(): void
    {
        $this->actingAs(User::factory()->create());
        $mensaje = $this->mensaje();
        $mensaje->correos()->create(['tipo' => 'aviso', 'para' => 'a@example.com', 'asunto' => 'a', 'cuerpo' => 'a']);

        $this->patch("/panel/mensajes/{$mensaje->id}", ['estado' => 'archivado', 'nota' => 'Llamar el lunes']);
        $this->assertSame(['archivado', 'Llamar el lunes'], [$mensaje->fresh()->estado, $mensaje->fresh()->nota]);

        $this->delete("/panel/mensajes/{$mensaje->id}")->assertRedirect(route('panel'));
        $this->assertSame([0, 0], [Mensaje::count(), Correo::count()]);
    }

    public function test_el_comando_crea_la_cuenta(): void
    {
        $this->artisan('panel:usuario')
            ->expectsQuestion('Nombre', 'Genesis')
            ->expectsQuestion('Correo para entrar', 'genesis@example.com')
            ->expectsQuestion('Rol', 'administradora')
            ->expectsQuestion('Clave (12 letras o más)', 'php artisan serve')
            ->expectsQuestion('Repite la clave', 'otra cosa')
            ->expectsQuestion('Clave (12 letras o más)', 'clave-larga-de-prueba')
            ->expectsQuestion('Repite la clave', 'clave-larga-de-prueba')
            ->assertSuccessful();

        $this->assertTrue(auth()->attempt(['email' => 'genesis@example.com', 'password' => 'clave-larga-de-prueba', 'rol' => 'administradora']));
    }
}
