@extends('layouts.panel')

@section('titulo', $mensaje->nombre)

@section('contenido')
    <h1>{{ $mensaje->nombre }}</h1>
    <p class="ayuda">
        <a href="mailto:{{ $mensaje->correo }}">{{ $mensaje->correo }}</a>
        @if ($mensaje->telefono)
            · <a href="tel:{{ preg_replace('/[^0-9+]/', '', $mensaje->telefono) }}">{{ $mensaje->telefono }}</a>
        @endif
    </p>

    <div class="dos">
        <div>
            <section class="tarjeta">
                <h2>Mensaje</h2>
                <p class="ayuda">{{ $mensaje->created_at->translatedFormat('j M Y, H:i') }}</p>
                <p class="cuerpo">{{ $mensaje->mensaje }}</p>
            </section>
            <section class="tarjeta">
                <h2>Correos</h2>
                <ul class="historial">
                    @forelse ($mensaje->correos as $correo)
                        <li><x-correo-guardado :correo="$correo" /></li>
                    @empty
                        <li>No hay correos.</li>
                    @endforelse
                </ul>
            </section>
        </div>
        <div>
            <form class="tarjeta" method="post" action="{{ route('panel.responder', $mensaje) }}">
                @csrf
                <h2>Responder</h2>
                <x-campo nombre="respuesta" etiqueta="Tu respuesta" :ayuda="'Llega a '.$mensaje->correo" tipo="textarea" rows="7" maxlength="5000" required />
                <button class="boton">Enviar respuesta</button>
            </form>
            <form class="tarjeta" method="post" action="{{ route('panel.mensaje', $mensaje) }}">
                @csrf @method('patch')
                <h2>Seguimiento</h2>
                <div class="campo">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado">
                        @foreach (App\Models\Mensaje::ESTADOS as $clave => $texto)
                            <option value="{{ $clave }}" @selected(old('estado', $mensaje->estado) === $clave)>{{ $texto }}</option>
                        @endforeach
                    </select>
                </div>
                <x-campo nombre="nota" etiqueta="Nota" ayuda="Solo se ve en este panel" tipo="textarea" rows="3" maxlength="2000" :valor="$mensaje->nota" />
                <button class="boton">Guardar</button>
            </form>
            <details class="tarjeta">
                <summary>Borrar este mensaje</summary>
                <p>Se borran el mensaje, la nota y sus correos. No se puede deshacer.</p>
                <form method="post" action="{{ route('panel.mensaje', $mensaje) }}">
                    @csrf @method('delete')
                    <button class="suelto">Borrar para siempre</button>
                </form>
            </details>
        </div>
    </div>
@endsection
