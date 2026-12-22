<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo')</title>
    <meta name="description" content="@yield('descripcion')">
    <meta name="theme-color" content="#070809">
    @unless (app()->isProduction())
        <meta name="robots" content="noindex">
    @endunless
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_MX">
    <meta property="og:title" content="@yield('titulo')">
    <meta property="og:description" content="@yield('descripcion')">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=JetBrains+Mono&family=Manrope:wght@400..800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/portafolio.css') }}?v={{ filemtime(public_path('css/portafolio.css')) }}">
    <script>document.documentElement.classList.add('js')</script>
    <script src="{{ asset('js/portafolio.js') }}?v={{ filemtime(public_path('js/portafolio.js')) }}" defer></script>
    @stack('cabeza')
</head>
<body>
    <a class="saltar" href="#contenido">Ir al contenido</a>
    @yield('cuerpo')
</body>
</html>
