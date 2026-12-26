<?php

namespace Tests\Feature;

use App\Enums\Rol;
use App\Models\Mensaje;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    private const CLAVE = 'clave-larga-de-prueba';

    public function test_la_administradora_no_ve_ni_cambia_los_mensajes(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->administradora()->create());
        $mensaje = Mensaje::create(['nombre' => 'Ana Pérez', 'correo' => 'ana@example.com', 'mensaje' => 'Hola']);
        $correo = $mensaje->correos()->create(['tipo' => 'aviso', 'para' => 'a@example.com', 'asunto' => 'a', 'cuerpo' => 'a']);

        $this->get('/panel')->assertRedirect(route('panel.usuarios'));
        $this->get('/panel/usuarios')->assertOk()->assertDontSee('Correos');
        $this->get('/panel/correos')->assertForbidden();
        $this->get("/panel/mensajes/{$mensaje->id}")->assertForbidden()->assertDontSee('Ana Pérez');
        $this->patch("/panel/mensajes/{$mensaje->id}", ['estado' => 'archivado'])->assertForbidden();
        $this->post("/panel/mensajes/{$mensaje->id}/responder", ['respuesta' => 'x'])->assertForbidden();
        $this->post("/panel/correos/{$correo->id}/reintentar")->assertForbidden();
        $this->delete("/panel/mensajes/{$mensaje->id}")->assertForbidden();

        $this->assertSame('nuevo', $mensaje->fresh()->estado);
        Mail::assertNothingSent();
    }

    public function test_la_psicologa_no_gestiona_usuarios(): void
    {
        $usuario = User::factory()->create();
        $this->actingAs($usuario);

        $this->get('/panel')->assertOk()->assertDontSee('Usuarios');
        $this->get('/panel/usuarios')->assertForbidden();
        $this->post('/panel/usuarios', ['name' => 'X', 'email' => 'x@example.com', 'rol' => 'administradora', 'password' => self::CLAVE])->assertForbidden();
        $this->get("/panel/usuarios/{$usuario->id}")->assertForbidden();
        $this->patch("/panel/usuarios/{$usuario->id}", ['name' => 'X', 'email' => 'x@example.com', 'rol' => 'administradora'])->assertForbidden();
        $this->delete("/panel/usuarios/{$usuario->id}")->assertForbidden();

        $this->assertSame(Rol::Psicologa, $usuario->fresh()->rol);
        $this->assertSame(1, User::count());
    }

    public function test_la_administradora_crea_cambia_y_borra_cuentas(): void
    {
        $this->actingAs(User::factory()->administradora()->create());

        $datos = ['name' => 'Genesis', 'email' => 'genesis@example.com', 'rol' => 'psicologa', 'password' => self::CLAVE];
        $this->post('/panel/usuarios', [...$datos, 'rol' => 'otra', 'password' => 'corta'])->assertSessionHasErrors(['rol', 'password']);
        $this->post('/panel/usuarios', $datos)->assertRedirect(route('panel.usuarios'));
        $this->post('/panel/usuarios', $datos)->assertSessionHasErrors('email');

        $usuario = User::firstWhere('email', 'genesis@example.com');
        $clave = $usuario->password;
        $this->get("/panel/usuarios/{$usuario->id}")->assertOk();
        $this->patch("/panel/usuarios/{$usuario->id}", [...$datos, 'rol' => 'administradora', 'password' => ''])->assertRedirect();
        $this->assertSame([Rol::Administradora, $clave], [$usuario->fresh()->rol, $usuario->fresh()->password]);

        $this->delete("/panel/usuarios/{$usuario->id}")->assertRedirect(route('panel.usuarios'));
        $this->assertSame(1, User::count());
    }

    public function test_siempre_queda_una_administradora(): void
    {
        $admin = User::factory()->administradora()->create();
        $this->actingAs($admin);

        $this->patch("/panel/usuarios/{$admin->id}", ['name' => 'X', 'email' => $admin->email, 'rol' => 'psicologa'])->assertSessionHasErrors('rol');
        $this->delete("/panel/usuarios/{$admin->id}")->assertForbidden();

        $this->assertSame(Rol::Administradora, $admin->fresh()->rol);
    }

    public function test_cada_persona_cambia_su_clave(): void
    {
        $usuario = User::factory()->create(['password' => self::CLAVE]);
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
