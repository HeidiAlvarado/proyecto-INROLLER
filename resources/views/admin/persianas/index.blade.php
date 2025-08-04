@extends('layouts.inroller')

@section('title', 'Panel Ejecutivo - Persianas')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-6 font-sans text-[#1a1a1a]">

    {{-- Encabezado --}}
    <div class="flex justify-between items-center mb-10 border-b pb-4">
        <div>
            <h1 class="text-3xl font-semibold">Panel de Administración</h1>
            <p class="text-sm text-gray-600">Gestión de catálogo de persianas</p>
        </div>
        <a href="{{ route('persianas.create') }}"
           class="text-sm px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-100 transition font-medium text-[#1a1a1a]">
            + Nueva persiana
        </a>
    </div>

    {{-- Resumen ejecutivo --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white border border-gray-200 p-4 rounded shadow-sm">
            <h3 class="text-sm text-gray-500">Total de productos</h3>
            <p class="text-2xl font-bold">{{ $persianas->count() }}</p>
        </div>
        <div class="bg-white border border-gray-200 p-4 rounded shadow-sm">
            <h3 class="text-sm text-gray-500">Precio promedio</h3>
            <p class="text-2xl font-bold">${{ number_format($persianas->avg('precio_m2'), 0) }} MXN/m²</p>
        </div>
        <div class="bg-white border border-gray-200 p-4 rounded shadow-sm">
            <h3 class="text-sm text-gray-500">Tipos disponibles</h3>
            <p class="text-lg font-medium text-gray-700">{{ $persianas->pluck('tipo')->unique()->implode(', ') }}</p>
        </div>
    </div>

    {{-- Mensaje de éxito --}}
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded mb-6 text-sm shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Buscador --}}
    <div class="mb-6">
        <input type="text" id="buscador" placeholder="Buscar por nombre..."
               class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-[#2b3139] shadow-sm text-sm">
    </div>

    {{-- Tabla de persianas --}}
    <div class="overflow-x-auto bg-white rounded shadow-sm border border-gray-200">
        <table class="min-w-full table-auto text-sm text-gray-800">
            <thead class="bg-[#f4f4f4] text-left text-gray-500 uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-6 py-4">Nombre</th>
                    <th class="px-6 py-4">Tipo</th>
                    <th class="px-6 py-4">Precio</th>
                    <th class="px-6 py-4">Imagen</th>
                    <th class="px-6 py-4">Colores</th>
                    <th class="px-6 py-4 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($persianas as $p)
                <tr class="border-t border-gray-200 hover:bg-[#fdfdfd] transition">
                    <td class="px-6 py-4 font-medium">{{ $p->nombre }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $p->tipo }}</td>
                    <td class="px-6 py-4">${{ number_format($p->precio_m2, 0) }} MXN/m²</td>
                    <td class="px-6 py-4">
                        @if ($p->imagen_principal)
                            <img src="{{ asset('storage/' . $p->imagen_principal) }}"
                                 class="w-14 h-14 object-cover rounded border shadow-sm"
                                 alt="{{ $p->nombre }}">
                        @else
                            <span class="text-gray-400 text-xs">Sin imagen</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if ($p->colores)
                            <div class="flex flex-wrap gap-2">
                                @foreach ($p->colores as $color)
                                    <div class="flex items-center gap-1">
                                        @if (!empty($color['imagen']))
                                            <img src="{{ asset('storage/' . $color['imagen']) }}"
                                                 class="w-5 h-5 rounded-full object-cover border shadow-sm"
                                                 alt="{{ $color['nombre'] }}">
                                        @endif
                                        <span class="text-xs text-gray-700">{{ $color['nombre'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <span class="text-gray-400 text-xs italic">Sin colores</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="inline-flex gap-2">
                            <a href="{{ route('persianas.edit', $p->id) }}"
                               class="text-sm px-3 py-1 border border-gray-300 rounded-md hover:bg-gray-100 transition font-medium text-[#1a1a1a]">
                                Editar
                            </a>
                            <form method="POST" action="{{ route('persianas.destroy', $p->id) }}">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('¿Eliminar esta persiana?')"
                                        class="text-sm px-3 py-1 border border-red-500 text-red-600 rounded-md hover:bg-red-50 transition font-medium">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500 text-sm">
                        No hay persianas registradas actualmente.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Buscador en tiempo real --}}
<script>
document.getElementById('buscador').addEventListener('input', function () {
    const filtro = this.value.toLowerCase();
    const filas = document.querySelectorAll('tbody tr');
    filas.forEach(fila => {
        const nombre = fila.querySelector('td').textContent.toLowerCase();
        fila.style.display = nombre.includes(filtro) ? '' : 'none';
    });
});
</script>
@endsection
