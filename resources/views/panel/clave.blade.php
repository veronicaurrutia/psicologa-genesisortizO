@extends('layouts.panel')

@section('titulo', 'Mi clave')

@section('contenido')
    <form class="tarjeta angosto" method="post" action="{{ route('panel.clave') }}" novalidate>
        @csrf @method('put')
        <h1>Mi clave</h1>
        <x-campo nombre="actual" etiqueta="Clave actual" tipo="password" autocomplete="current-password" required />
        <x-campo nombre="nueva" etiqueta="Clave nueva" ayuda="12 letras o más" tipo="password" autocomplete="new-password" required />
        <x-campo nombre="nueva_confirmation" etiqueta="Repite la clave nueva" tipo="password" autocomplete="new-password" required />
        <button class="boton">Cambiar clave</button>
    </form>
@endsection
