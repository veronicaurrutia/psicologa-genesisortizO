<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        return view('panel.usuarios', ['usuarios' => User::orderBy('name')->get()]);
    }

    public function store(UsuarioRequest $request): RedirectResponse
    {
        $usuario = User::create($request->validated());

        return redirect()->route('panel.usuarios')->with('aviso', "Cuenta de {$usuario->name} creada.");
    }

    public function edit(User $usuario): View
    {
        return view('panel.usuario', ['usuario' => $usuario]);
    }

    public function update(UsuarioRequest $request, User $usuario): RedirectResponse
    {
        $datos = array_filter($request->validated(), fn ($valor) => $valor !== null);

        // Así siempre queda al menos una administradora.
        if ($usuario->is($request->user()) && $datos['rol'] !== $usuario->rol->value) {
            throw ValidationException::withMessages(['rol' => 'No puedes cambiar tu propio rol. Pídeselo a otra administradora.']);
        }

        // La clave propia se cambia en "Mi clave", que pide la actual.
        if ($usuario->is($request->user())) {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('panel.usuarios')->with('aviso', 'Cambios guardados.');
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        abort_if($usuario->is($request->user()), 403);
        $usuario->delete();

        return redirect()->route('panel.usuarios')->with('aviso', "Cuenta de {$usuario->name} borrada.");
    }
}
