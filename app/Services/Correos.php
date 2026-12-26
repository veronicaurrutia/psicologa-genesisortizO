<?php

namespace App\Services;

use App\Mail\CorreoGuardado;
use App\Models\Correo;
use App\Models\Mensaje;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Envía correos y deja registro de cada uno, también cuando fallan. */
class Correos
{
    public function avisar(Mensaje $mensaje): Correo
    {
        // El aviso no copia el mensaje: se lee en el panel, con clave.
        // El enlace sale de APP_URL y no de la visita, para que nadie pueda cambiarlo.
        $enlace = rtrim(config('app.url'), '/').route('panel.mensaje', $mensaje, false);

        return $this->enviar($mensaje->correos()->create([
            'tipo' => 'aviso',
            'para' => config('agenda.correo'),
            'asunto' => 'Tienes un mensaje nuevo en tu página',
            'cuerpo' => "{$mensaje->nombre} te escribió desde la página.\n\nLéelo y responde aquí:\n{$enlace}",
        ]));
    }

    public function responder(Mensaje $mensaje, string $respuesta): Correo
    {
        return $this->enviar($mensaje->correos()->create([
            'tipo' => 'respuesta',
            'para' => $mensaje->correo,
            'asunto' => 'Respuesta de Génesis Ortiz, psicóloga',
            'cuerpo' => $respuesta,
        ]));
    }

    public function enviar(Correo $correo): Correo
    {
        try {
            Mail::to($correo->para)->send(new CorreoGuardado($correo));
            $correo->update(['estado' => 'enviado', 'error' => null, 'enviado_en' => now()]);
        } catch (Throwable $e) {
            report($e);
            $correo->update(['estado' => 'fallido', 'error' => mb_substr($e->getMessage(), 0, 1000)]);
        }

        return $correo;
    }
}
