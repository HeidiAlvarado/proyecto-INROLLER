@extends('layouts.inroller')

@section('title', 'Catálogo de Persianas')

@section('content')
<div class="bg-[#f9f9f9] py-16 px-6 text-[#1a1a1a] font-sans">

    {{-- Encabezado --}}
    <div class="max-w-7xl mx-auto mb-10 text-center">
        <h1 class="text-3xl font-semibold mb-2">
            @isset($tipo)
                Persianas tipo {{ $tipo }}
            @else
                Persianas disponibles
            @endisset
        </h1>
        <p class="text-sm text-gray-600">Explora nuestros modelos con acabados ejecutivos</p>
    </div>

    {{-- Botones de filtro por tipo --}}
    <div class="max-w-7xl mx-auto mb-8 flex flex-wrap justify-center gap-4">
        <a href="{{ route('catalogo.persianas.tipo', 'Blackout') }}"
           class="px-4 py-2 bg-[#2b3139] text-white rounded hover:bg-[#1e2328] text-sm font-medium transition">
            Ver solo Blackout
        </a>
        <a href="{{ route('catalogo.persianas.tipo', 'Dúo') }}"
           class="px-4 py-2 bg-[#2b3139] text-white rounded hover:bg-[#1e2328] text-sm font-medium transition">
            Ver solo Dúo
        </a>
        <a href="{{ route('catalogo.persianas') }}"
           class="px-4 py-2 border border-gray-300 rounded hover:bg-gray-100 text-sm font-medium transition">
            Ver todas
        </a>
    </div>

    {{-- Grid de productos --}}
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($persianas as $p)
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                
                {{-- Imagen principal --}}
                @if ($p->imagen_principal)
                    <img src="{{ asset('storage/' . $p->imagen_principal) }}"
                         alt="{{ $p->nombre }}"
                         class="w-full h-56 object-cover">
                @else
                    <div class="w-full h-56 bg-gray-100 flex items-center justify-center text-gray-400 text-sm">
                        Sin imagen
                    </div>
                @endif

                {{-- Detalles del producto --}}
                <div class="p-6 flex flex-col flex-grow justify-between">
                    <div class="space-y-2 mb-4">
                        <h2 class="text-lg font-semibold">{{ $p->nombre }}</h2>
                        <p class="text-sm text-gray-500">{{ $p->tipo }}</p>
                        <p class="text-base font-medium text-[#2b3139]">${{ number_format($p->precio_m2, 0) }} MXN/m²</p>
                    </div>

                    {{-- Colores disponibles --}}
                    @if ($p->colores)
                        <div class="mt-3">
                            <p class="text-sm text-gray-600 mb-2">Colores disponibles:</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($p->colores as $color)
                                    <div class="flex items-center gap-1">
                                        @if (!empty($color['imagen']))
                                            <img src="{{ asset('storage/' . $color['imagen']) }}"
                                                 class="w-5 h-5 rounded-full object-cover border">
                                        @endif
                                        <span class="text-xs text-gray-700">{{ $color['nombre'] ?? '—' }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="col-span-full text-center text-sm text-gray-500">No hay persianas disponibles actualmente.</p>
        @endforelse
    </div>
</div>
@endsection
