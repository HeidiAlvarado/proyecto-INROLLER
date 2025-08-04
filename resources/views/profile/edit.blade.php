@extends('layouts.inroller')

@section('title', 'Editar perfil')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-6 font-sans text-[#1a1a1a]">

    {{-- Tarjeta de usuario ejecutiva --}}
    <div class="bg-white rounded-xl shadow-md p-6 mb-10 flex items-center gap-4">
        <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('/img/user.png') }}"
             alt="Avatar"
             class="w-8 h-8 rounded-full object-cover border-2 border-[#c8a96a] shadow-sm transition-all duration-300">
        <div>
            <h2 class="text-lg font-semibold">{{ $user->name }}</h2>
            <p class="text-sm text-gray-600">{{ $user->email }}</p>
        </div>
    </div>

    {{-- Mensaje de éxito --}}
    @if (session('status') === 'profile-updated')
        <div class="mb-6 bg-green-50 border border-green-300 text-green-700 px-4 py-3 rounded-md shadow-sm">
            ✅ Cambios guardados correctamente.
        </div>
    @endif

    {{-- Errores --}}
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-md shadow-sm">
            <strong>¡Ups!</strong> Hay algunos errores:
            <ul class="list-disc pl-5 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario de edición --}}
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
          class="bg-white p-8 rounded-xl shadow-md space-y-6 border border-[#f0ede6]">
        @csrf
        @method('PATCH')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Nombre --}}
            <div>
                <label for="name" class="block text-sm font-medium mb-1">Nombre completo</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-[#c8a96a]">
            </div>

            {{-- Correo --}}
            <div>
                <label for="email" class="block text-sm font-medium mb-1">Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-[#c8a96a]">
            </div>

            {{-- Teléfono --}}
            <div>
                <label for="phone" class="block text-sm font-medium mb-1">Teléfono</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                       class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-[#c8a96a]">
            </div>

            {{-- Dirección --}}
            <div>
                <label for="address" class="block text-sm font-medium mb-1">Dirección</label>
                <input type="text" name="address" value="{{ old('address', $user->address) }}"
                       class="w-full border border-gray-300 p-2 rounded focus:ring-2 focus:ring-[#c8a96a]">
            </div>

            {{-- Foto de perfil --}}
            <div class="col-span-2">
                <label for="avatar" class="block text-sm font-medium mb-1">Foto de perfil</label>
                <input type="file" name="avatar" id="avatar" accept="image/*"
                       class="w-full border border-gray-300 p-2 rounded file:bg-[#c8a96a] file:text-white file:border-none file:px-4 file:py-2 file:rounded"
                       onchange="previewImage(event)">
                <div class="mt-4 flex items-center gap-4">
                    <p class="text-sm text-gray-500">Vista previa:</p>
                    <img id="preview"
                         src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('/img/user.png') }}"
                         class="w-5 h-5 rounded-full object-cover border-2 border-[#c8a96a] shadow transition-all duration-300">
                </div>
            </div>
        </div>

        {{-- Botones --}}
        <div class="flex justify-between mt-8">
            <a href="{{ route('profile.show') }}" class="text-[#45bfa9] hover:text-[#34a08d] text-sm">← Volver</a>
            <button type="submit"
                    class="bg-[#c8a96a] text-white px-6 py-2 rounded hover:bg-[#b88c4f] transition font-medium shadow">
                Guardar cambios
            </button>
        </div>
    </form>
</div>

{{-- Script para vista previa --}}
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            document.getElementById('preview').src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
