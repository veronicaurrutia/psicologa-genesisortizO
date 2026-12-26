@extends('layouts.app')

@section('contenido')
    <div class="primera">
        @include('partials.encabezado')

        @isset($gestion)
            @include('partials.gestion')
        @endisset

        <main class="ancho inicio">
            <div class="texto">
                <h1>Pide tu hora con Genesis Ortiz</h1>
                <p>Atención psicológica online para adultos. Elige el día y la hora que más te acomoden.</p>
            </div>

            @include('partials.reserva')

            <img class="planta" src="{{ asset('imagenes/psicologa.webp') }}" width="1230" height="1207" alt="Ilustración de una psicóloga de pelo rojo y rizado, sentada con una libreta frente a un sillón vacío, con una planta y una mesa con una taza">
        </main>
    </div>

    @include('partials.contacto')
    @include('partials.mensaje')
    @include('partials.pie')
@endsection

@push('scripts')
    <script src="{{ asset('js/letra.js') }}"></script>
    @guest
        <script src="{{ asset('js/clics.js') }}" data-ruta="{{ route('clic', absolute: false) }}" data-token="{{ csrf_token() }}"></script>
    @endguest
@endpush
