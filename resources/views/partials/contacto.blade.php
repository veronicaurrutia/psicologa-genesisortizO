@php
    $saludo = rawurlencode('Hola '.config('agenda.nombre').', tengo una consulta.');
@endphp

<section class="contacto" id="contacto">
    <div class="ancho">
        <div class="panel">
            <div>
                <h2>¿Prefieres escribir directamente?</h2>
                <p>Si te cuesta usar la agenda o tienes una duda, manda un mensaje y pide tu hora por ahí.</p>
            </div>
            <div>
                <a class="boton" data-clic="whatsapp" target="_blank" rel="noopener" href="https://wa.me/{{ config('agenda.whatsapp') }}?text={{ $saludo }}">
                    <x-iconos.whatsapp /><span>WhatsApp<br><span>{{ config('agenda.whatsapp_visible') }}</span></span>
                </a>
                <a class="boton" data-clic="correo" href="mailto:{{ config('agenda.correo') }}?subject=Consulta&amp;body={{ $saludo }}">
                    <x-iconos.correo /><span>Correo<br><span>{!! str_replace('@', '<wbr>@', e(config('agenda.correo'))) !!}</span></span>
                </a>
            </div>
        </div>
    </div>
</section>
