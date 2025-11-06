<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'El Aureum - Museo de Arte')</title>

    {{-- Esto carga Vite (Tailwind y JS) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-stone-50 text-stone-900 font-sans"> {{-- Puse 'font-sans' como default --}}

    {{-- Incluimos el Navbar --}}
    @include('partials.navbar')

    {{-- Aquí se inyectará el contenido de cada página --}}
    <main>
        @yield('content')
    </main>

    {{-- Incluimos el Footer --}}
    @include('partials.footer')

</body>
</html>