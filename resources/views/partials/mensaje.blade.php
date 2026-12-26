<section class="ancho" id="escribir" aria-labelledby="titulo-mensaje">
    <div class="tarjeta formulario">
        @if (session('enviado'))
            <div role="status">
                <h2 id="titulo-mensaje">Gracias, {{ session('enviado') }}</h2>
                <p>Tu mensaje llegó. {{ config('agenda.nombre') }} te responderá por correo.</p>
            </div>
        @else
            <div>
                <h2 id="titulo-mensaje">Deja tu mensaje</h2>
                <p>{{ config('agenda.nombre') }} te responderá por correo. No hace falta que cuentes detalles personales aquí.</p>
            </div>
            <form method="post" action="{{ route('mensajes') }}" novalidate>
                @csrf
                @error('envio')
                    <p class="falta" role="alert">{{ $message }}</p>
                @enderror
                <x-campo nombre="nombre" etiqueta="Tu nombre" autocomplete="name" maxlength="100" required />
                <x-campo nombre="correo" etiqueta="Tu correo" tipo="email" autocomplete="email" required />
                <x-campo nombre="telefono" etiqueta="Tu teléfono (opcional)" tipo="tel" autocomplete="tel" maxlength="30" />
                <x-campo nombre="mensaje" etiqueta="Tu mensaje" tipo="textarea" rows="5" maxlength="2000" required />
                <div class="trampa" aria-hidden="true">
                    <label for="sitio">No llenes este campo</label>
                    <input id="sitio" name="sitio" tabindex="-1" autocomplete="off">
                </div>
                <label class="acepta">
                    <input type="checkbox" name="acepta" value="1" @checked(old('acepta')) required @error('acepta') aria-invalid="true" aria-describedby="acepta-error" @enderror>
                    <span>Acepto que se guarden estos datos para responderme, como explica la <a href="{{ route('privacidad') }}" target="_blank">página de privacidad</a>.</span>
                </label>
                @error('acepta')
                    <p class="falta" id="acepta-error">{{ $message }}</p>
                @enderror
                <button class="boton">Enviar mensaje</button>
            </form>
        @endif
    </div>
</section>
