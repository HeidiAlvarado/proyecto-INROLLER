@props(['persiana'])

<a href="{{ route('catalogo.persiana.show', $persiana->id) }}" class="bg-white p-4 rounded-lg shadow-md hover:shadow-lg transition group">
    <img src="{{ asset('storage/' . $persiana->imagen_principal) }}"
         class="rounded-md h-[220px] w-full object-cover mb-3 group-hover:scale-105 transition"
         alt="{{ $persiana->nombre }}">

    <h2 class="text-lg font-semibold">{{ $persiana->nombre }}</h2>
    <p class="text-sm text-[#4d4d4d] mb-1">{{ $persiana->descripcion }}</p>
    <span class="text-green-700 font-bold">${{ number_format($persiana->precio_m2) }} por m²</span>
</a>
