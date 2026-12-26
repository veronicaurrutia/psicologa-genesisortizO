@extends('layouts.panel')

@section('titulo', 'Entrar')

@section('contenido')
    <form class="tarjeta angosto" method="post" action="{{ route('login') }}" novalidate>
        @csrf
        <h1>Entrar al panel</h1>
        <x-campo nombre="email" etiqueta="Correo" tipo="email" autocomplete="username" required />
        <x-campo nombre="password" etiqueta="Clave" tipo="password" autocomplete="current-password" required />
        <button class="boton">Entrar</button>
    </form>
@endsection
