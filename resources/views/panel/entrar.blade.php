@extends('layouts.panel')

@section('titulo', 'Entrar')

@section('contenido')
    <form class="tarjeta angosto" method="post" action="{{ route('login') }}" novalidate>
        @csrf
        <h1>Hola, {{ config('agenda.nombre') }}</h1>
        <p>Entra para ver tus mensajes. Si buscas pedir una hora, <a href="{{ route('inicio') }}">ve a la página</a>.</p>
        <x-campo nombre="email" etiqueta="Correo" tipo="email" autocomplete="username" required />
        <x-campo nombre="password" etiqueta="Clave" tipo="password" autocomplete="current-password" required />
        <label class="casilla">
            <input type="checkbox" name="recordar" value="1" checked>
            <span>Mantener abierta en este equipo. Desmárcala si no es tuyo.</span>
        </label>
        <button class="boton">Entrar</button>
    </form>
@endsection
