<?php

namespace App\Http\Controllers;

use App\Models\Clic;
use App\Models\Correo;
use App\Models\Mensaje;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InicioController extends Controller
{
    public function __invoke(Request $request): Response
    {
        if (! $request->user()) {
            return response()->view('inicio');
        }

        return response()->view('inicio', ['gestion' => $this->gestion($request)])
            ->header('Cache-Control', 'no-store, private');
    }

    /**
     * Lo que ve Genesis en su sección: un mensaje, los correos o la lista de mensajes.
     *
     * @return array<string, mixed>
     */
    private function gestion(Request $request): array
    {
        if ($request->filled('mensaje')) {
            $mensaje = Mensaje::with(['correos' => fn ($q) => $q->oldest('id')])->findOrFail($request->integer('mensaje'));

            return ['vista' => 'mensaje', 'mensaje' => $mensaje];
        }

        if ($request->has('correos')) {
            return ['vista' => 'correos', 'correos' => Correo::with('mensaje')->latest('id')->simplePaginate(20)->withQueryString()->fragment('gestion')];
        }

        $estado = $request->string('estado')->value();
        $estado = array_key_exists($estado, Mensaje::ESTADOS) ? $estado : null;
        $buscar = $request->string('buscar')->trim()->value();

        return [
            'vista' => 'mensajes',
            'mensajes' => Mensaje::query()
                ->when($estado, fn ($q) => $q->where('estado', $estado))
                ->when($buscar !== '', fn ($q) => $q->whereAny(['nombre', 'correo', 'telefono'], 'like', "%{$buscar}%"))
                ->latest('id')->simplePaginate(20)->withQueryString()->fragment('gestion'),
            'estado' => $estado,
            'buscar' => $buscar,
            'cantidad' => Mensaje::toBase()->selectRaw('estado, count(*) as total')->groupBy('estado')->pluck('total', 'estado'),
            'clics' => Clic::toBase()->where('created_at', '>=', now()->subDays(30))->selectRaw('canal, count(*) as total')->groupBy('canal')->pluck('total', 'canal'),
        ];
    }
}
