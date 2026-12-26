<?php

namespace App\Http\Controllers;

use App\Http\Requests\MensajeRequest;
use App\Models\Mensaje;
use App\Services\Correos;
use Illuminate\Http\RedirectResponse;

class MensajeController extends Controller
{
    public function store(MensajeRequest $request, Correos $correos): RedirectResponse
    {
        // "sitio" está oculto en la página: solo lo llenan los robots.
        if (! $request->filled('sitio')) {
            $mensaje = Mensaje::create([
                ...$request->safe()->except('acepta'),
                'acepto_privacidad_en' => now(),
            ]);
            $correos->avisar($mensaje);
        }

        return redirect()->to(route('inicio').'#escribir')->with('enviado', $request->validated('nombre'));
    }
}
