@extends('layouts.panel')

@section('titulo', 'Mensajes')

@section('contenido')
    <h1>Mensajes</h1>
    <p class="ayuda">Toques en los botones de la página, últimos 30 días:
        @foreach (App\Models\Clic::CANALES as $canal => $texto){{ $texto }} <b>{{ $clics[$canal] ?? 0 }}</b>{{ $loop->last ? '.' : ', ' }}@endforeach
    </p>

    <div class="filtros">
        <nav aria-label="Filtrar por estado">
            <a class="suelto" href="{{ route('panel') }}" @if (! $estado) aria-current="page" @endif>Todos ({{ $cantidad->sum() }})</a>
            @foreach (App\Models\Mensaje::ESTADOS as $clave => $texto)
                <a class="suelto" href="{{ route('panel', ['estado' => $clave]) }}" @if ($estado === $clave) aria-current="page" @endif>{{ $texto }} ({{ $cantidad[$clave] ?? 0 }})</a>
            @endforeach
        </nav>
        <form role="search">
            @if ($estado)<input type="hidden" name="estado" value="{{ $estado }}">@endif
            <input type="search" name="buscar" value="{{ $buscar }}" aria-label="Buscar por nombre, correo o teléfono" placeholder="Nombre, correo o teléfono">
            <button class="suelto">Buscar</button>
        </form>
    </div>

    <ul class="filas">
        @forelse ($mensajes as $mensaje)
            <li>
                <a href="{{ route('panel.mensaje', $mensaje) }}">
                    <b>{{ $mensaje->nombre }}</b>
                    <span class="estado {{ $mensaje->estado }}">{{ App\Models\Mensaje::ESTADOS[$mensaje->estado] }}</span>
                    <span class="resumen">{{ Str::limit($mensaje->mensaje, 110) }}</span>
                    <time datetime="{{ $mensaje->created_at->toIso8601String() }}">{{ $mensaje->created_at->translatedFormat('j M Y, H:i') }}</time>
                </a>
            </li>
        @empty
            <li class="vacio">{{ $estado || $buscar !== '' ? 'No hay mensajes con ese filtro.' : 'Todavía no hay mensajes. Aparecerán aquí cuando alguien llene el formulario.' }}</li>
        @endforelse
    </ul>
    <x-paginas :lista="$mensajes" />
@endsection
