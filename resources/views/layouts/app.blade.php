<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>@yield('titulo', config('app.name'))</title>
    <meta name="description" content="Pide tu hora con la psicóloga Genesis Ortiz. Elige día y hora y envía tu solicitud por WhatsApp o correo.">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('logo/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    @yield('contenido')
    @stack('scripts')
</body>
</html>
