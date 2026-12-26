<section class="tarjeta" id="reservar" aria-labelledby="titulo-reserva">
    <h2 id="titulo-reserva">Reserva en la agenda online</h2>
    <p class="ayuda">Ten a mano tu RUT. Estos son los pasos:</p>

    <ol class="pasos">
        <li><span><b>Escribe tu RUT</b> y toca Continuar.</span></li>
        <li><span><b>Elige el día y la hora</b> entre las horas disponibles.</span></li>
        <li><span><b>Confirma tu reserva.</b></span></li>
    </ol>

    <a class="boton" data-clic="medilink" target="_blank" rel="noopener" href="{{ config('agenda.url') }}">Ver horas disponibles</a>
    <p class="nota">Se abre en Medilink, el sistema de agenda de {{ config('agenda.nombre') }}.</p>
</section>
