<?php

namespace Tests\Feature;

use App\Models\Mensaje;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AccesoTest extends TestCase
{
    use RefreshDatabase;

    private const CLAVE = 'clave-larga-de-prueba';

    public function test_otra_cuenta_no_puede_entrar(): void
    {
        $otra = User::factory()->create(['password' => self::CLAVE]);

        $this->post('/panel/entrar', ['email' => $otra->email, 'password' => self::CLAVE])->assertSessionHasErrors('email');
        $this->assertGuest('web');
    }

    public function test_otra_cuenta_con_la_sesion_abierta_no_ve_ni_cambia_nada(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->create());
        $mensaje = Mensaje::create(['nombre' => 'Ana Pérez', 'correo' => 'ana@example.com', 'mensaje' => 'Hola']);
        $correo = $mensaje->correos()->create(['tipo' => 'aviso', 'para' => 'a@example.com', 'asunto' => 'a', 'cuerpo' => 'a']);

        $this->get('/panel')->assertForbidden()->assertDontSee('Ana Pérez');
        $this->get('/panel/correos')->assertForbidden();
        $this->get("/panel/mensajes/{$mensaje->id}")->assertForbidden()->assertDontSee('Ana Pérez');
        $this->patch("/panel/mensajes/{$mensaje->id}", ['estado' => 'archivado'])->assertForbidden();
        $this->post("/panel/mensajes/{$mensaje->id}/responder", ['respuesta' => 'x'])->assertForbidden();
        $this->post("/panel/correos/{$correo->id}/reintentar")->assertForbidden();
        $this->delete("/panel/mensajes/{$mensaje->id}")->assertForbidden();
        $this->get('/panel/clave')->assertForbidden();

        $this->assertSame('nuevo', $mensaje->fresh()->estado);
        Mail::assertNothingSent();
        $this->post('/panel/salir')->assertRedirect(route('login'));
    }

    public function test_no_hay_pantalla_para_crear_cuentas(): void
    {
        $this->actingAs(User::factory()->genesis()->create());

        $this->get('/panel')->assertOk()->assertDontSee('Usuarios');
        $this->get('/panel/usuarios')->assertNotFound();
    }

    public function test_genesis_cambia_su_clave(): void
    {
        $usuario = User::factory()->genesis()->create(['password' => self::CLAVE]);
        $recuerdo = $usuario->remember_token;
        $this->post('/panel/entrar', ['email' => $usuario->email, 'password' => self::CLAVE]);

        $nueva = 'otra-clave-de-prueba';
        $this->put('/panel/clave', ['actual' => 'no-es', 'nueva' => $nueva, 'nueva_confirmation' => $nueva])->assertSessionHasErrors('actual');
        $this->put('/panel/clave', ['actual' => self::CLAVE, 'nueva' => $nueva, 'nueva_confirmation' => $nueva])->assertSessionHas('aviso');

        $this->get('/panel')->assertOk();
        $this->assertTrue(password_verify($nueva, $usuario->fresh()->password));
        $this->assertNotSame($recuerdo, $usuario->fresh()->remember_token);
    }

    public function test_un_token_inventado_no_entra(): void
    {
        $this->withToken('1|inventado')->getJson('/panel')->assertUnauthorized();
    }
}
