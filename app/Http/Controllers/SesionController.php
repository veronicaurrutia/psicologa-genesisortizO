<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SesionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate(
            ['email' => ['required', 'string'], 'password' => ['required', 'string']],
            ['email.required' => 'Escribe tu correo.', 'password.required' => 'Escribe tu clave.'],
        );

        if (! Auth::guard('web')->attempt($datos, $request->boolean('recordar'))) {
            throw ValidationException::withMessages(['email' => 'El correo o la clave no coinciden.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('panel'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
