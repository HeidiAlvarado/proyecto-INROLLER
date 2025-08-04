@extends('layouts.inroller')

@section('title', 'Editar Persiana')

@section('content')
<div class="bg-[#f9f9f9] min-h-screen py-16 px-6 text-[#1a1a1a] font-sans">

    {{-- Encabezado --}}
    <div class="max-w-6xl mx-auto mb-12">
        <h1 class="text-3xl font-semibold tracking-tight mb-2">Editar persiana</h1>
        <p class="text-sm text-gray-600">Actualiza los atributos visuales y técnicos del producto.</p>
    </div>

    <form method="POST" action="{{ route('persianas.update', $persiana->id) }}" enctype="multipart/form-data"
          class="max-w-6xl mx-auto space-y-14">
        @csrf
        @method('PATCH')

        {{-- Imagen principal --}}
        <section class="bg-white border border-gray-200 rounded-xl shadow-sm p-8 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
            <div>
                <h2 class="text-lg font-medium mb-4 text-gray-800">Imagen principal</h2>
                <input type="file" name="imagen_principal" accept="image/*"
                       class="w-full text-sm file:bg-[#2b3139] file:text-white file:px-4 file:py-2 file:rounded file:border-none">
            </div>
            <div class="flex justify-center">
                @if ($persiana->imagen_principal)
                    <img src="{{ asset('storage/' . $persiana->imagen_principal) }}"
                         class="w-44 h-44 object-cover rounded-xl border shadow" alt="Imagen principal">
                @else
                    <div class="w-44 h-44 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-sm">
                        Sin imagen
                    </div>
                @endif
            </div>
        </section>

        {{-- Datos generales --}}
        <section class="bg-white border border-gray-200 rounded-xl shadow-sm p-8 space-y-8">
            <h2 class="text-lg font-medium text-gray-800">Información general</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-700">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre', $persiana->nombre) }}" required
                           class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#2b3139] text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-700">Tipo</label>
                    <select name="tipo" required
                            class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#2b3139] text-sm">
                        <option value="Blackout" {{ $persiana->tipo == 'Blackout' ? 'selected' : '' }}>Blackout</option>
                        <option value="Dúo" {{ $persiana->tipo == 'Dúo' ? 'selected' : '' }}>Dúo</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2 text-gray-700">Precio por m²</label>
                    <input type="number" name="precio_m2" value="{{ old('precio_m2', $persiana->precio_m2) }}" required
                           class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#2b3139] text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2 text-gray-700">Descripción</label>
                <textarea name="descripcion" rows="4"
                          class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-[#2b3139] text-sm">{{ old('descripcion', $persiana->descripcion) }}</textarea>
            </div>
        </section>

        {{-- Colores de tela --}}
        <section class="bg-white border border-gray-200 rounded-xl shadow-sm p-8 space-y-6">
            <h2 class="text-lg font-medium text-gray-800">Colores de tela</h2>
            <div x-data="colorManager()" class="space-y-6">
                <template x-for="(color, index) in colores" :key="index">
                    <div class="p-5 border border-gray-200 rounded-lg shadow-sm bg-[#fefefe] relative space-y-3">
                        <input type="text"
                               :name="'colores[' + index + '][nombre]'"
                               x-model="color.nombre"
                               placeholder="Nombre del color"
                               class="w-full p-2 border border-gray-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#2b3139]">

                        <input type="file"
                               :name="'colores[' + index + '][imagen]'"
                               @change="previewImagen($event, index)"
                               accept="image/*"
                               class="w-full text-sm file:bg-[#2b3139] file:text-white file:px-3 file:py-2 file:rounded file:border-none">

                        <template x-if="color.preview">
                            <img :src="color.preview"
                                 class="w-8 h-8 rounded-full object-cover border shadow-sm"
                                 alt="Preview" />
                        </template>

                        <button type="button" @click="removeColor(index)"
                                class="absolute top-2 right-2 text-gray-400 hover:text-red-600 text-xs font-medium">
                            Eliminar
                        </button>
                    </div>
                </template>

                <button type="button" @click="addColor()"
                        class="bg-[#1fb1b6] text-black px-4 py-2 rounded hover:bg-[#000000] transition text-sm">
                    Agregar color
                </button>
            </div>
        </section>

        {{-- Botones --}}
        <div class="max-w-6xl mx-auto flex justify-between items-center pt-8">
            <a href="{{ route('persianas.index') }}"
               class="text-sm text-gray-500 hover:text-gray-700 transition">Volver al panel</a>

            <button type="submit"
                    class="bg-[#2b3139] text-black px-6 py-3 rounded hover:bg-[#1e2328] transition font-medium shadow-sm">
                Guardar cambios
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
function colorManager() {
    return {
        colores: [
            @foreach ($persiana->colores ?? [] as $c)
            {
                nombre: @js($c['nombre']),
                preview: '{{ asset('storage/' . $c['imagen']) }}',
            },
            @endforeach
        ],
        addColor() {
            this.colores.push({ nombre: '', preview: null });
        },
        removeColor(index) {
            this.colores.splice(index, 1);
        },
        previewImagen(event, index) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => this.colores[index].preview = e.target.result;
                reader.readAsDataURL(file);
            }
        }
    };
}
</script>
@endsection
