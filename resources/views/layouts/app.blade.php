<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo', config('app.name'))</title>
    <meta name="description" content="Atención psicológica online para adultos. Reserva tu hora con la psicóloga Genesis Ortiz en su agenda online.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('logo/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    @stack('cabeza')
</head>
<body>
    @yield('contenido')
    @stack('scripts')
</body>
</html>
