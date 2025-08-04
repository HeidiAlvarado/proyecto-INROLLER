@extends('layouts.inroller')

@section('title', ucfirst($categoria) . ' | Inroller')

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

  .catalogo-font {
    font-family: 'Poppins', sans-serif;
  }
</style>

<div class="bg-white text-[#1a1a1a] py-14 px-6 catalogo-font">
  <div class="max-w-7xl mx-auto space-y-10">

    {{-- Título --}}
    <div class="text-center">
      <h1 class="text-4xl font-semibold">{{ ucfirst($categoria) }}</h1>
      <p class="text-sm text-gray-500 mt-2">Persianas con estilo, calidad y diseño premium</p>
    </div>

    {{-- Grid de productos estilo Pull&Bear --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
      @forelse ($persianas as $producto)
        <a href="{{ route('catalogo.persiana.show', $producto->id) }}"
           class="group block">
          <div class="aspect-square overflow-hidden">
            <img src="{{ asset('storage/' . $producto->imagen_principal) }}"
                 alt="{{ $producto->nombre }}"
                 class="w-full h-full object-cover transition duration-300 group-hover:scale-105">
          </div>
          <div class="mt-3 text-center space-y-1">
            <h2 class="text-sm font-medium">{{ $producto->nombre }}</h2>
            @if ($producto->descuento)
              <div class="text-xs text-gray-400 line-through">
                ${{ number_format($producto->precio_m2) }} MXN
              </div>
              <div class="text-sm font-semibold text-orange-600">
                ${{ number_format($producto->precio_m2 * (1 - $producto->descuento / 100), 2) }} MXN
              </div>
            @else
              <div class="text-sm font-semibold text-[#1a1a1a]">
                ${{ number_format($producto->precio_m2) }} MXN
              </div>
            @endif
          </div>
        </a>
      @empty
        <p class="col-span-full text-center text-sm text-gray-500">No hay persianas en esta categoría.</p>
      @endforelse
    </div>

    {{-- Regreso --}}
    <div class="pt-10 text-center">
      <a href="{{ route('catalogo') }}"
         class="inline-block text-sm text-gray-500 underline hover:text-[#2b3139] transition">
         ← Volver al catálogo general
      </a>
    </div>

  </div>
</div>
@endsection
