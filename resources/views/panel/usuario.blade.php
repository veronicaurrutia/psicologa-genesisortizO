@extends('layouts.panel')

@section('titulo', $usuario->name)

@section('contenido')
    <h1>{{ $usuario->name }}</h1>
    <div class="dos">
        <div>
            <form class="tarjeta" method="post" action="{{ route('panel.usuario', $usuario) }}" novalidate>
                @csrf @method('patch')
                <x-campos-usuario :usuario="$usuario" />
                <button class="boton">Guardar</button>
            </form>
        </div>
        <div>
            @unless ($usuario->is(auth()->user()))
                <details class="tarjeta">
                    <summary>Borrar esta cuenta</summary>
                    <p>{{ $usuario->name }} no podrá entrar más. Los mensajes guardados no se borran.</p>
                    <form method="post" action="{{ route('panel.usuario', $usuario) }}">
                        @csrf @method('delete')
                        <button class="suelto">Borrar cuenta</button>
                    </form>
                </details>
            @endunless
        </div>
    </div>
@endsection
