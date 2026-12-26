<?php

namespace App\Http\Controllers;

use App\Models\Clic;
use App\Models\Correo;
use App\Models\Mensaje;
use App\Services\Correos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->cannot('ver-mensajes')) {
            return redirect()->route('panel.usuarios');
        }

        $estado = array_key_exists($request->string('estado')->value(), Mensaje::ESTADOS) ? $request->string('estado')->value() : null;
        $buscar = $request->string('buscar')->trim()->value();

        return view('panel.mensajes', [
            'mensajes' => Mensaje::query()
                ->when($estado, fn ($q) => $q->where('estado', $estado))
                ->when($buscar !== '', fn ($q) => $q->whereAny(['nombre', 'correo', 'telefono'], 'like', "%{$buscar}%"))
                ->latest('id')->simplePaginate(20)->withQueryString(),
            'estado' => $estado,
            'buscar' => $buscar,
            'cantidad' => Mensaje::toBase()->selectRaw('estado, count(*) as total')->groupBy('estado')->pluck('total', 'estado'),
            'clics' => Clic::toBase()->where('created_at', '>=', now()->subDays(30))->selectRaw('canal, count(*) as total')->groupBy('canal')->pluck('total', 'canal'),
        ]);
    }

    public function show(Mensaje $mensaje): View
    {
        return view('panel.mensaje', ['mensaje' => $mensaje->load(['correos' => fn ($q) => $q->oldest('id')])]);
    }

    public function update(Request $request, Mensaje $mensaje): RedirectResponse
    {
        $mensaje->update($request->validate(
            ['estado' => ['required', Rule::in(array_keys(Mensaje::ESTADOS))], 'nota' => ['nullable', 'string', 'max:2000']],
            ['nota.max' => 'La nota es muy larga. Puedes usar hasta 2.000 letras.'],
        ));

        return back()->with('aviso', 'Cambios guardados.');
    }

    public function destroy(Mensaje $mensaje): RedirectResponse
    {
        $mensaje->delete();

        return redirect()->route('panel')->with('aviso', 'Mensaje borrado, junto con sus correos.');
    }

    public function responder(Request $request, Mensaje $mensaje, Correos $correos): RedirectResponse
    {
        $datos = $request->validate(
            ['respuesta' => ['required', 'string', 'max:5000']],
            ['respuesta.required' => 'Escribe la respuesta.', 'respuesta.max' => 'La respuesta es muy larga. Puedes usar hasta 5.000 letras.'],
        );

        return $this->resultado($correos->responder($mensaje, $datos['respuesta']));
    }

    public function correos(): View
    {
        return view('panel.correos', ['correos' => Correo::with('mensaje')->latest('id')->simplePaginate(20)]);
    }

    public function reintentar(Correo $correo, Correos $correos): RedirectResponse
    {
        return $this->resultado($correo->estado === 'enviado' ? $correo : $correos->enviar($correo));
    }

    private function resultado(Correo $correo): RedirectResponse
    {
        if ($correo->estado !== 'enviado') {
            return back()->with('error', 'El correo quedó guardado, pero no se pudo enviar. Puedes reintentar más abajo.');
        }

        if ($correo->tipo === 'respuesta') {
            $correo->mensaje->update(['estado' => 'respondido']);
        }

        return back()->with('aviso', 'Correo enviado.');
    }
}
