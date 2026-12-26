<section class="ancho gestion" id="gestion" aria-labelledby="titulo-gestion">
    <div class="marco">
        <h2 id="titulo-gestion">Tus mensajes</h2>
        <p class="ayuda">Solo tú ves esta sección. Tus pacientes no la ven.</p>
        <nav aria-label="Tus mensajes">
            <a class="suelto" href="{{ route('inicio') }}#gestion" @if ($gestion['vista'] !== 'correos') aria-current="page" @endif>Mensajes</a>
            <a class="suelto" href="{{ route('inicio', ['correos' => 1]) }}#gestion" @if ($gestion['vista'] === 'correos') aria-current="page" @endif>Correos enviados</a>
            <form method="post" action="{{ route('salir') }}">@csrf<button class="suelto">Salir</button></form>
        </nav>
        @if (session('aviso'))
            <p class="listo" role="status">{{ session('aviso') }}</p>
        @endif
        @if (session('error'))
            <p class="falta" role="alert">{{ session('error') }}</p>
        @endif
        @include('gestion.'.$gestion['vista'], $gestion)
    </div>
</section>
