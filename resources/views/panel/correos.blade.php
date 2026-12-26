@extends('layouts.panel')

@section('titulo', 'Correos')

@section('contenido')
    <h1>Correos</h1>
    <p class="ayuda">Todo lo que la página envió o intentó enviar.</p>
    <ul class="historial tarjeta">
        @forelse ($correos as $correo)
            <li>
                <p><a href="{{ route('panel.mensaje', $correo->mensaje) }}">Mensaje de {{ $correo->mensaje->nombre }}</a></p>
                <x-correo-guardado :correo="$correo" />
            </li>
        @empty
            <li>Todavía no hay correos.</li>
        @endforelse
    </ul>
    <x-paginas :lista="$correos" />
@endsection
