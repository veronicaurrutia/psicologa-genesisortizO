@extends('layouts.panel')

@section('titulo', 'Sin permiso')

@section('contenido')
    <h1>Esta cuenta no puede entrar</h1>
    <p class="ayuda">El panel es solo para {{ config('agenda.nombre') }}. Toca Salir para usar la cuenta correcta.</p>
@endsection
