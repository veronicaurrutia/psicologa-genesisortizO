@props(['correo'])

<p><b>{{ App\Models\Correo::TIPOS[$correo->tipo] }}</b> <span class="estado {{ $correo->estado }}">{{ App\Models\Correo::ESTADOS[$correo->estado] }}</span></p>
<p class="ayuda">Para {{ $correo->para }}, {{ ($correo->enviado_en ?? $correo->created_at)->translatedFormat('j M Y, H:i') }}</p>
<p class="cuerpo">{{ $correo->cuerpo }}</p>
@if ($correo->estado !== 'enviado')
    <form method="post" action="{{ route('panel.reintentar', $correo) }}">@csrf<button class="suelto">Reintentar envío</button></form>
@endif
