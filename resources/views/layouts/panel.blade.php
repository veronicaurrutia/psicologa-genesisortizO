<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo'), panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" href="{{ asset('logo/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <header class="ancho">
        <x-logo />
        @auth
            <nav aria-label="Panel">
                @can('ver-mensajes')
                    <a class="suelto" href="{{ route('panel') }}">Mensajes</a>
                    <a class="suelto" href="{{ route('panel.correos') }}">Correos</a>
                @endcan
                @can('gestionar-usuarios')
                    <a class="suelto" href="{{ route('panel.usuarios') }}">Usuarios</a>
                @endcan
                <a class="suelto" href="{{ route('panel.clave') }}">Mi clave</a>
                <form method="post" action="{{ route('salir') }}">@csrf<button class="suelto">Salir</button></form>
            </nav>
        @endauth
    </header>
    <main class="ancho gestion">
        @if (session('aviso'))
            <p class="listo" role="status">{{ session('aviso') }}</p>
        @endif
        @if (session('error'))
            <p class="falta" role="alert">{{ session('error') }}</p>
        @endif
        @yield('contenido')
    </main>
</body>
</html>
