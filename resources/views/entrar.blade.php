@extends('layouts.app')

@section('titulo', 'Entrar, '.config('app.name'))

@push('cabeza')
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('contenido')
    <header class="ancho"><x-logo /></header>
    <main class="ancho">
        <form class="tarjeta angosto" method="post" action="{{ route('login') }}" novalidate>
            @csrf
            <h1>Hola, {{ config('agenda.nombre') }}</h1>
            <p>Entra para ver tus mensajes. Si buscas pedir una hora, <a href="{{ route('inicio') }}">vuelve a la página</a>.</p>
            <x-campo nombre="email" etiqueta="Correo" tipo="email" autocomplete="username" required />
            <x-campo nombre="password" etiqueta="Clave" tipo="password" autocomplete="current-password" required />
            <label class="casilla">
                <input type="checkbox" name="recordar" value="1" checked>
                <span>Mantener abierta en este equipo. Desmárcala si no es tuyo.</span>
            </label>
            <button class="boton">Entrar</button>
        </form>
    </main>
@endsection
