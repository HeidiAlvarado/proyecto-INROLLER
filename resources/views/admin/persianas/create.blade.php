@extends('layouts.inroller')

@section('title', 'Agregar Persiana')

@section('content')
<div class="max-w-xl mx-auto py-12 px-4">
    <h2 class="text-2xl font-bold text-[#c8a96a] mb-6">Agregar nueva persiana</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('persianas.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <input type="text" name="nombre" placeholder="Nombre" required class="w-full border p-2 rounded">
        <select name="tipo" required class="w-full border p-2 rounded">
            <option value="">Selecciona tipo</option>
            <option value="Blackout">Blackout</option>
            <option value="Dúo">Dúo</option>
        </select>
        <textarea name="descripcion" placeholder="Descripción" required class="w-full border p-2 rounded"></textarea>
        <div class="mt-6">
    <label class="block text-sm font-medium mb-2">Colores disponibles</label>

    @for ($i = 0; $i < 3; $i++)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <input type="text" name="colores[{{ $i }}][nombre]" placeholder="Nombre del color (Ej. Beige)"
                   class="w-full border border-gray-300 p-2 rounded" />

            <input type="file" name="colores[{{ $i }}][imagen]" accept="image/*"
                   class="w-full border border-gray-300 p-2 rounded file:bg-[#c8a96a] file:text-white file:border-none file:px-4 file:py-2 file:rounded" />
        </div>
    @endfor

    <p class="text-xs text-gray-500">Puedes agregar hasta 3 colores con imagen.</p>
</div>

    
        
        <input type="number" name="precio_m2" placeholder="Precio por m²" required class="w-full border p-2 rounded">
        <input type="file" name="imagen_principal" accept="image/*" class="w-full border p-2 rounded">

        <button type="submit" class="bg-[#c8a96a] text-white px-6 py-2 rounded hover:bg-[#b88c4f] transition">
            Guardar persiana
        </button>
    </form>
</div>
@endsection
