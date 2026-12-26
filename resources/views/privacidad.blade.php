@extends('layouts.app')

@section('titulo', 'Privacidad, '.config('app.name'))

@section('contenido')
    <header class="ancho">
        <x-logo />
        <nav><a class="suelto" href="{{ route('inicio') }}">Volver a la página</a></nav>
    </header>
    <main class="ancho lectura">
        <h1>Privacidad</h1>

        <h2>Qué se guarda</h2>
        <p>Si dejas un mensaje, se guardan tu nombre, tu correo, tu teléfono si lo escribes, el mensaje y las respuestas que recibas. El mensaje y las respuestas se guardan cifrados.</p>

        <h2>Para qué se usa</h2>
        <p>Para leer tu mensaje y responderte. No se usa para enviarte publicidad.</p>

        <h2>Cómo pedir una copia, corregir o borrar tus datos</h2>
        <p>Escribe a <a href="mailto:{{ config('agenda.correo') }}">{{ config('agenda.correo') }}</a>. Al borrar tu mensaje se borran también sus respuestas.</p>

        <h2>Reservas</h2>
        <p>Las horas se reservan en Medilink. Los datos que escribes allá no pasan por esta página.</p>

        <h2>Uso de la página</h2>
        <p>Se cuenta cuántas veces se tocan los botones de Medilink, WhatsApp y correo, sin guardar quién lo hizo. La página usa una cookie para que el formulario funcione de forma segura.</p>
    </main>
    @include('partials.pie')
@endsection
