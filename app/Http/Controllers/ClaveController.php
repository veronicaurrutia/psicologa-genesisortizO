<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class ClaveController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'actual' => ['required', 'current_password:web'],
            'nueva' => ['required', 'string', Password::min(12), 'max:72', 'confirmed'],
        ], [
            'actual.required' => 'Escribe tu clave actual.',
            'actual.current_password' => 'Esa no es tu clave actual.',
            'nueva.required' => 'Escribe la clave nueva.',
            'nueva.min' => 'La clave debe tener 12 letras o más.',
            'nueva.max' => 'La clave es muy larga.',
            'nueva.confirmed' => 'Las claves nuevas no son iguales.',
        ]);

        $sesion = Auth::guard('web');
        $recordar = $request->hasCookie($sesion->getRecallerName());
        $usuario = $sesion->user();
        $usuario->update(['password' => $datos['nueva']]);
        $sesion->login($usuario, $recordar);

        return redirect()->route('panel.clave')->with('aviso', 'Tu clave cambió. Los otros equipos tendrán que entrar de nuevo.');
    }
}
