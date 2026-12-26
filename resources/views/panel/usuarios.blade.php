@extends('layouts.panel')

@section('titulo', 'Usuarios')

@section('contenido')
    <h1>Usuarios</h1>
    <div class="dos">
        <ul class="filas cuentas">
            @foreach ($usuarios as $usuario)
                <li>
                    <a href="{{ route('panel.usuario', $usuario) }}">
                        <b>{{ $usuario->name }}</b>
                        <span class="resumen">{{ $usuario->email }}</span>
                        <span class="estado">{{ $usuario->rol->nombre() }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
        <div>
            <form class="tarjeta" method="post" action="{{ route('panel.usuarios') }}" novalidate>
                @csrf
                <h2>Crear cuenta</h2>
                <x-campos-usuario />
                <button class="boton">Crear cuenta</button>
            </form>
        </div>
    </div>
@endsection
