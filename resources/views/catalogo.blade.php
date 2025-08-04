@extends('layouts.inroller')

@section('content')
<section class="h-screen flex flex-col sm:flex-row">

  {{-- Blackout --}}
  <a href="{{ route('catalogo.categoria', 'Blackout') }}" class="relative flex-1 group overflow-hidden">
    <img src="/img/persiana1.jpg" alt="Blackout" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition duration-300 flex items-center justify-center">
      <h2 class="text-4xl md:text-5xl font-bold text-white tracking-wide">
        Blackout
      </h2>
    </div>
  </a>

  {{-- Dúo --}}
  <a href="{{ route('catalogo.categoria', 'Dúo') }}" class="relative flex-1 group overflow-hidden">
    <img src="/img/cat_duo.jpg" alt="Dúo" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition duration-300 flex items-center justify-center">
      <h2 class="text-4xl md:text-5xl font-bold text-white tracking-wide">
        Dúo
      </h2>
    </div>
  </a>

</section>
@endsection
