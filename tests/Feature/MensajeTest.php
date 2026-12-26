<?php

namespace Tests\Feature;

use App\Mail\CorreoGuardado;
use App\Models\Clic;
use App\Models\Correo;
use App\Models\Mensaje;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MensajeTest extends TestCase
{
    use RefreshDatabase;

    private const DATOS = [
        'nombre' => 'Ana Pérez',
        'correo' => 'ana@example.com',
        'telefono' => '+56 9 1234 5678',
        'mensaje' => 'Quiero pedir una hora.',
        'acepta' => '1',
    ];

    public function test_guarda_el_mensaje_cifrado_y_avisa_a_genesis(): void
    {
        Mail::fake();

        $this->post('/mensajes', self::DATOS)->assertRedirect(route('inicio').'#escribir');

        $mensaje = Mensaje::sole();
        $this->assertSame('Quiero pedir una hora.', $mensaje->mensaje);
        $this->assertSame('nuevo', $mensaje->estado);
        $this->assertNotNull($mensaje->acepto_privacidad_en);
        $this->assertStringNotContainsString('hora', DB::table('mensajes')->value('mensaje'));

        $correo = Correo::sole();
        $this->assertSame(['aviso', 'enviado', config('agenda.correo')], [$correo->tipo, $correo->estado, $correo->para]);
        $this->assertStringNotContainsString('Quiero pedir', $correo->cuerpo);
        Mail::assertSent(CorreoGuardado::class, 1);

        $this->get('/')->assertSee('Gracias, Ana Pérez');
    }

    public function test_conserva_el_mensaje_si_el_correo_falla(): void
    {
        Mail::shouldReceive('to->send')->andThrow(new \RuntimeException('Sin conexión'));

        $this->post('/mensajes', self::DATOS)->assertSessionHas('enviado');

        $this->assertSame(1, Mensaje::count());
        $this->assertSame(['fallido', 'Sin conexión'], [Correo::sole()->estado, Correo::sole()->error]);
    }

    public function test_el_enlace_del_aviso_no_depende_de_la_visita(): void
    {
        Mail::fake();
        config(['app.url' => 'https://genesis.example']);

        $this->post('http://otro.example/mensajes', self::DATOS);

        $this->assertStringContainsString('https://genesis.example/panel/mensajes/', Correo::sole()->cuerpo);
        $this->assertStringNotContainsString('otro.example', Correo::sole()->cuerpo);
    }

    public function test_exige_los_datos_y_el_consentimiento(): void
    {
        $this->post('/mensajes', [])->assertSessionHasErrors(['nombre', 'correo', 'mensaje', 'acepta']);
        $this->assertSame(0, Mensaje::count());
    }

    public function test_descarta_a_los_robots(): void
    {
        $this->post('/mensajes', [...self::DATOS, 'sitio' => 'https://spam.example'])->assertRedirect();
        $this->assertSame(0, Mensaje::count());
    }

    public function test_limita_los_envios_seguidos(): void
    {
        Mail::fake();
        for ($i = 0; $i < 6; $i++) {
            $respuesta = $this->post('/mensajes', self::DATOS);
        }

        $respuesta->assertSessionHasErrors('envio');
        $this->assertSame(5, Mensaje::count());
    }

    public function test_cuenta_los_clics_conocidos(): void
    {
        $this->post('/clic', ['canal' => 'medilink'])->assertNoContent();
        $this->postJson('/clic', ['canal' => 'otro'])->assertUnprocessable();
        $this->assertSame(1, Clic::count());
    }
}
