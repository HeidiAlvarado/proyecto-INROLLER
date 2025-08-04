@extends('layouts.inroller')

@section('title', 'Inroller')

@section('content')
    <!-- Portada -->
    <section id="inicio" class="relative h-screen bg-cover bg-center" style="background-image: url('/img/persiana1.jpg');">
        <div class="absolute inset-0 bg-black/50 flex flex-col justify-center items-center text-center text-white px-4">
            <img src="/img/logo.png" alt="Logo Inroller" class="h-24 w-auto mb-4">
            <p class="text-lg max-w-xl font-medium text-white/90">Controla la luz, domina el estilo</p>
            <a href="/catalogo" class="mt-6 border border-white/30 text-white hover:bg-white/10 hover:border-white/60 font-medium px-6 py-3 rounded-lg transition duration-300">
                Explora nuestros catálogos
            </a>
        </div>
    </section>

    <!-- Catálogos -->
    <section id="catalogo" class="py-20 px-6 bg-[#f5f5f0]">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="grid grid-cols-2 gap-6 h-[400px]">
                @foreach (['blackout' => 'cat_black.jpg', 'duo' => 'persiana6.jpg'] as $tipo => $imagen)
                    <a href="/catalogo/{{ $tipo }}" class="group relative overflow-hidden rounded-lg shadow-lg transition transform duration-300 hover:scale-105">
                        <img src="/img/{{ $imagen }}" alt="{{ ucfirst($tipo) }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                            <span class="text-white bg-[#ee682f] hover:bg-[#45bfa9] px-6 py-3 rounded text-sm font-semibold">{{ ucfirst($tipo) }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="text-center lg:text-left flex flex-col justify-center font-['Playfair_Display']">
                <h3 class="text-4xl font-semibold text-[#ee682f] mb-4 tracking-tight">Descubre tu estilo</h3>
                <p class="text-[#4a4a4a] mb-6 leading-relaxed font-sans">
                    Descubre el equilibrio perfecto entre elegancia y funcionalidad.<br>
                    Elige <strong>Blackout</strong> para una privacidad absoluta o déjate seducir por el estilo <strong>Duo</strong>, donde la luz y la sombra se combinan para crear ambientes únicos.
                </p>
            </div>
        </div>
    </section>

    <!-- Lo más vendido -->
    <section id="mas-vendido" class="bg-[#f5f5f0] py-20 px-6">
        <h2 class="text-3xl font-semibold mb-10 text-center text-[#1a1a1a] tracking-tight">Lo más vendido</h2>
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach (['persiana1.jpg', 'cortina_blackout.jpg', 'persiana6.jpg'] as $img)
                <a href="/catalogo/blackout" class="group relative block overflow-hidden rounded-lg shadow-lg">
                    <img src="/img/{{ $img }}" alt="Persiana" class="w-full h-[240px] object-cover transition-transform duration-300 group-hover:scale-105">
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                        <span class="text-white bg-[#c8a96a] hover:bg-[#b88c4f] px-5 py-2 rounded text-sm font-medium">Ver</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Contacto -->
    <section id="contacto" class="py-20 px-6 bg-white">
        <h2 class="text-3xl font-semibold mb-6 text-center text-[#1a1a1a] tracking-tight">Contáctanos</h2>
        <div class="max-w-xl mx-auto text-center space-y-4">
            <p>📍 Tuxtla Gutiérrez, Chiapas</p>
            <p>📞 (961) 123 4567</p>
            <p>✉️ contacto@inroller.com</p>
        </div>
    </section>
@endsection
