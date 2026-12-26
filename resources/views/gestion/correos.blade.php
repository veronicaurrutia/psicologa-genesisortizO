<p class="ayuda">Todo lo que la página envió o intentó enviar.</p>
<ul class="historial tarjeta">
    @forelse ($correos as $correo)
        <li>
            <p><a href="{{ route('inicio', ['mensaje' => $correo->mensaje_id]).'#gestion' }}">Mensaje de {{ $correo->mensaje->nombre }}</a></p>
            <x-correo-guardado :correo="$correo" />
        </li>
    @empty
        <li>Todavía no hay correos.</li>
    @endforelse
</ul>
<x-paginas :lista="$correos" />
