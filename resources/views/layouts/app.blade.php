<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Tienda Boutique') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-800">

    <div class="min-h-screen">
        {{-- Navegación superior --}}
        <nav class="bg-white border-b border-gray-200 px-4 py-3 flex justify-between items-center">
            <div class="text-lg font-semibold">
                <a href="{{ route('home') }}">Tienda Boutique</a>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('catalogo') }}" class="text-sm hover:underline">Catálogo</a>
                <a href="{{ route('carrito.index') }}" class="text-sm hover:underline">🛒 Carrito</a>

                @auth
                    <div class="text-sm text-gray-600">
                        Bienvenida, <span class="font-medium">{{ Auth::user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-sm text-red-600 hover:underline">Cerrar sesión</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">Iniciar sesión</a>
                @endauth
            </div>
        </nav>

        {{-- Encabezado opcional --}}
        @isset($header)
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- Contenido principal --}}
        <main class="py-6 px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="text-center text-xs text-gray-500 py-4 border-t border-gray-100">
            &copy; {{ date('Y') }} Tienda Boutique. Todos los derechos reservados.
        </footer>
    </div>
</body>
</html>
