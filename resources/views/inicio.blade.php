@extends('layouts.app')

@section('contenido')
    @unless (config('agenda.horarioConfirmado'))
        <p class="aviso">Versión de prueba: los días y horas todavía son de ejemplo.</p>
    @endunless

    <div class="primera">
        @include('partials.encabezado')

        <main class="ancho inicio">
            <div class="texto">
                <h1>Pide tu hora con Genesis Ortiz</h1>
                <p>Elige el día y la hora, y envía tu solicitud por WhatsApp o correo. No necesitas crear una cuenta.</p>
            </div>

            @include('partials.reserva')

            <img class="planta" src="{{ asset('imagenes/psicologa.webp') }}" width="1230" height="1207" alt="Ilustración de una psicóloga de pelo rojo y rizado, sentada con una libreta frente a un sillón vacío, con una planta y una mesa con una taza">
        </main>
    </div>

    @include('partials.contacto')
    @include('partials.pie')
@endsection

@push('scripts')
    <template id="i-wa"><x-iconos.whatsapp /></template>
    <template id="i-mail"><x-iconos.correo /></template>
    <script>window.CONFIG = {{ Illuminate\Support\Js::from(config('agenda')) }};</script>
    <script src="{{ asset('js/agenda.js') }}"></script>
@endpush
