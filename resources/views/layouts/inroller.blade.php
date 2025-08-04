<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="/img/favicon.ico" type="image/x-icon">
  <title>@yield('title', 'Inroller')</title>
  <meta name="description" content="Inroller – Persianas blackout y duo para controlar la luz y el estilo en Tuxtla, Chiapas.">

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <style>
    body { font-family: 'Inter', sans-serif; }
    h1, h2, h3, h4 { font-family: 'Playfair Display', serif; }
    @media (min-width: 768px) {
      #menu-toggle { display: none !important; }
    }
    #main-menu, #user-menu { display: none; }
    #user-toggle:hover + #user-menu,
    #user-menu:hover { display: block; }
  </style>
</head>
<body class="bg-[#f5f5f0] text-[#4a4a4a] scroll-smooth">

  {{-- Barra superior --}}
  <div class="bg-[#f0ede6] text-sm text-[#ee682f] py-2 px-6 flex justify-between items-center">
    <div class="space-x-4">
      <span><i class="fas fa-envelope mr-1 text-[#45bfa9]"></i> contacto@inroller.com</span>
      <span><i class="fas fa-phone mr-1 text-[#45bfa9]"></i> (961) 123 4567</span>
    </div>
    <div class="space-x-3 text-[#ee682f] text-lg">
      <a href="#"><i class="fab fa-facebook-f hover:text-[#b88c4f]"></i></a>
      <a href="#"><i class="fab fa-instagram hover:text-[#b88c4f]"></i></a>
      <a href="#"><i class="fab fa-youtube hover:text-[#b88c4f]"></i></a>
      <a href="#"><i class="fab fa-pinterest-p hover:text-[#b88c4f]"></i></a>
    </div>
  </div>

  {{-- Encabezado --}}
  <header class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-6 py-2 flex items-center justify-between">
      <a href="/" class="flex items-center space-x-2">
        <img src="/img/logo.png" alt="Logo Inroller" class="h-16 w-auto">
      </a>

      {{-- Menú escritorio --}}
      <nav class="hidden md:flex flex-1 justify-center space-x-6 text-sm font-medium text-[#4a4a4a]">
        <a href="/" class="hover:text-[#45bfa9]">Inicio</a>
        <a href="/catalogo" class="hover:text-[#45bfa9]">Catálogo</a>
        <a href="#cotizador" class="hover:text-[#45bfa9]">Cotiza</a>
        <a href="/carrito" class="relative hover:text-[#45bfa9]">
          <i class="fas fa-shopping-cart text-xl"></i>
          <span id="contadorCarrito" class="absolute -top-2 -right-3 bg-[#ee682f] text-white text-xs font-bold px-2 py-0.5 rounded-full">0</span>
        </a>
      </nav>

      {{-- Usuario escritorio --}}
      <div class="hidden md:flex items-center space-x-4 relative">
        @auth
          <div class="flex items-center space-x-2">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=45bfa9&color=fff"
                 alt="Avatar" class="w-8 h-8 rounded-full border-2 border-[#c8a96a]">
            <span class="text-sm text-[#4a4a4a] font-medium">{{ Auth::user()->name }}</span>
            <button id="user-toggle" class="hover:text-[#b88c4f] focus:outline-none">
              <i class="fas fa-user-circle text-2xl"></i>
            </button>
          </div>
          <div id="user-menu"
               class="absolute top-full right-0 mt-2 w-64 bg-white shadow-lg rounded-lg p-4 text-sm text-[#4a4a4a] hidden z-50 transition-all duration-200">
            <p class="font-semibold mb-2">{{ Auth::user()->name }}</p>
            <p class="text-xs text-[#888] mb-4">{{ Auth::user()->email }}</p>
            <ul class="space-y-3">
              <li><a href="#" class="flex justify-between hover:text-[#45bfa9]"><span><i class="fas fa-box mr-2"></i> Mis compras</span> <i class="fas fa-chevron-right text-xs"></i></a></li>
              <li><a href="{{ route('profile.show') }}" class="flex justify-between hover:text-[#45bfa9]"><span><i class="fas fa-user-edit mr-2"></i> Datos personales</span> <i class="fas fa-chevron-right text-xs"></i></a></li>
              <li><a href="#" class="flex justify-between hover:text-[#45bfa9]"><span><i class="fas fa-credit-card mr-2"></i> Métodos de pago</span> <i class="fas fa-chevron-right text-xs"></i></a></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="w-full text-left flex justify-between hover:text-[#ee682f]">
                    <span><i class="fas fa-sign-out-alt mr-2"></i> Cerrar sesión</span> <i class="fas fa-chevron-right text-xs"></i>
                  </button>
                </form>
              </li>
            </ul>
          </div>
        @else
          <a href="{{ route('login') }}" class="hover:text-[#b88c4f]">
            <i class="fas fa-sign-in-alt text-xl"></i> Iniciar sesión
          </a>
        @endauth
      </div>

      {{-- Botón menú móvil --}}
      <button id="menu-toggle" class="md:hidden text-[#45bfa9] text-2xl focus:outline-none">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </header>

  {{-- Menú móvil --}}
  <div id="main-menu" class="md:hidden hidden bg-white shadow-md px-6 py-4 transition-all duration-300 ease-in-out">
    <nav class="flex flex-col space-y-3 text-sm font-medium text-[#4a4a4a]">
      <a href="/" class="hover:text-[#45bfa9]">Inicio</a>
      <a href="/catalogo" class="hover:text-[#45bfa9]">Catálogo</a>
      <a href="#cotizador" class="hover:text-[#45bfa9]">Cotiza</a>
      <a href="/carrito" class="hover:text-[#b88c4f] flex items-center gap-2 text-[#45bfa9] relative">
        <i class="fas fa-shopping-cart text-xl"></i> <span>Carrito</span>
        <span id="contadorCarritoMovil" class="absolute -top-2 -right-3 bg-[#ee682f] text-white text-xs font-bold px-2 py-0.5 rounded-full">0</span>
      </a>
    </nav>
    <div class="flex flex-col items-start space-y-2 mt-4 text-[#45bfa9] text-base">
      @auth
        <span class="flex items-center space-x-2">
          <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=45bfa9&color=fff"
               class="w-8 h-8 rounded-full">
          <span class="text-[#4a4a4a]">{{ Auth::user()->name }}</span>
        </span>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="flex items-center space-x-2 hover:text-[#b88c4f]">
            <i class="fas fa-sign
                        <i class="fas fa-sign-out-alt"></i> <span>Cerrar sesión</span>
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="flex items-center space-x-2 hover:text-[#b88c4f]">
          <i class="fas fa-sign-in-alt"></i> <span>Iniciar sesión</span>
        </a>
      @endauth
    </div>
  </div>

  {{-- Contenido dinámico --}}
  <main class="min-h-screen">
    @yield('content')
  </main>

  {{-- Footer --}}
  <footer class="bg-[#f0ede6] text-[#4a4a4a] text-sm py-6 px-6 mt-12">
    <div class="container mx-auto flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
      <p>&copy; {{ date('Y') }} Inroller. Todos los derechos reservados.</p>
      <div class="space-x-4">
        <a href="#" class="hover:text-[#45bfa9]">Aviso de privacidad</a>
        <a href="#" class="hover:text-[#45bfa9]">Términos y condiciones</a>
      </div>
    </div>
  </footer>

  {{-- Script para menú móvil y contador --}}
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const menuToggle = document.getElementById('menu-toggle');
      const mainMenu = document.getElementById('main-menu');

      menuToggle.addEventListener('click', () => {
        mainMenu.classList.toggle('hidden');
      });

      // Simulación de contador de carrito
      const contador = 3; // Ejemplo: 3 productos en carrito
      const contadorCarrito = document.getElementById('contadorCarrito');
      const contadorCarritoMovil = document.getElementById('contadorCarritoMovil');

      if (contadorCarrito) contadorCarrito.textContent = contador;
      if (contadorCarritoMovil) contadorCarritoMovil.textContent = contador;
    });
  </script>

</body>
</html>
        