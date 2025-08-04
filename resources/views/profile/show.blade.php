@extends('layouts.inroller')

@section('title', 'Mi perfil')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-6 font-sans text-[#1a1a1a]">

    {{-- Tarjeta de perfil --}}
    <div class="bg-white rounded-xl shadow-md p-6 flex items-center gap-4 mb-8">
        <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('/img/user.png') }}"
             alt="Avatar"
             class="w-16 h-16 rounded-full object-cover border-2 border-[#c8a96a] shadow-sm">
        <div>
            <h2 class="text-xl font-bold">{{ $user->name }}</h2>
            <p class="text-sm text-gray-600">{{ $user->email }}</p>
        </div>
    </div>

    {{-- Información del perfil --}}
    <div class="bg-white rounded-xl shadow-md p-6 space-y-4 border border-[#f0ede6]">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs text-gray-500 mb-1">Teléfono</p>
                <p class="text-sm font-medium">{{ $user->phone ?? 'No registrado' }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Dirección</p>
                <p class="text-sm font-medium">{{ $user->address ?? 'No registrada' }}</p>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('profile.edit') }}"
               class="inline-flex items-center gap-2 bg-[#c8a96a] text-white px-5 py-2 rounded shadow hover:bg-[#b88c4f] transition text-sm font-medium">
                📝 Editar perfil
            </a>
        </div>
    </div>
</div>
@endsection
