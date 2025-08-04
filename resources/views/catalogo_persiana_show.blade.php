@extends('layouts.inroller')

@section('title', $persiana->nombre . ' | Inroller')

@section('content')
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');
</style>
<style>
  button {
    display: inline-block !important;
    visibility: visible !important;
    opacity: 1 !important;
    color: white !important;
    background-color: #ee682f !important;
    padding: 12px 24px !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  }
</style>


<div class="bg-white text-[#1a1a1a] py-14 px-6 min-h-screen font-[Poppins]">
  <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 mb-20">

    {{-- Imagen principal --}}
    <div class="space-y-6">
      <div class="aspect-square overflow-hidden rounded-lg shadow">
        <img src="{{ asset('storage/' . $persiana->imagen_principal) }}"
             alt="{{ $persiana->nombre }}"
             class="w-full h-full object-cover">
      </div>
    </div>

    {{-- Información y cotizador --}}
    <div class="space-y-6">
      <h1 class="text-3xl font-semibold">{{ $persiana->nombre }}</h1>
      <p class="text-sm text-gray-500 uppercase">Tipo: {{ ucfirst($persiana->tipo) }}</p>

      <div class="text-lg font-bold text-orange-600">
        ${{ number_format($persiana->precio_m2) }} MXN <span class="text-sm font-normal text-gray-500">por m²</span>
      </div>

      <p class="text-sm text-gray-700 leading-relaxed">{{ $persiana->descripcion }}</p>

      {{-- Selección de color --}}
      @if ($persiana->colores && count($persiana->colores))
        <div class="space-y-2">
          <p class="text-sm font-medium">Selecciona un color:</p>
          <div class="grid grid-cols-2 gap-4">
            @foreach ($persiana->colores as $index => $color)
              <label class="flex items-center gap-3 border p-2 rounded bg-white shadow-sm cursor-pointer">
                <input type="radio" name="color" value="{{ $color['nombre'] }}"
                       class="accent-orange-500" {{ $index === 0 ? 'checked' : '' }}>
                @if (!empty($color['imagen']))
                  <img src="{{ asset('storage/' . $color['imagen']) }}"
                       class="w-8 h-8 object-cover rounded border"
                       alt="{{ $color['nombre'] }}">
                @endif
                <div class="text-sm">
                  <div class="font-medium">{{ $color['nombre'] ?? '—' }}</div>
                  <div class="text-xs text-gray-500">{{ $color['codigo'] ?? '' }}</div>
                </div>
              </label>
            @endforeach
          </div>
        </div>
      @endif

      {{-- Cotizador dinámico --}}
      <div class="space-y-4">
        <p class="text-sm font-medium">Cotiza tu medida:</p>
        <div class="grid grid-cols-2 gap-4">
          <input type="number" id="ancho" placeholder="Ancho (m)" step="0.01" min="0"
                 class="border px-3 py-2 rounded text-sm w-full">
          <input type="number" id="alto" placeholder="Alto (m)" step="0.01" min="0"
                 class="border px-3 py-2 rounded text-sm w-full">
        </div>

        {{-- Accesorios --}}
        @if ($persiana->accesorios && count($persiana->accesorios))
          <div class="space-y-2">
            <p class="text-sm font-medium">Agrega accesorios:</p>
            @foreach ($persiana->accesorios as $acc)
              <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" value="{{ $acc['precio'] }}" class="accesorio-checkbox accent-orange-500">
                {{ $acc['nombre'] }} <span class="text-gray-500">(${{
                number_format($acc['precio'], 0) }} MXN)</span>
              </label>
            @endforeach
          </div>
        @endif

        {{-- Botón calcular --}}
<div class="pt-2">
  <button onclick="calcularCotizacion()">
    🧮 Calcular precio
  </button>
</div>
        <div id="resultado" class="text-sm font-medium text-green-600 hidden mt-2">
          Total estimado: <span id="precioFinal"></span>
        </div>
      </div>

      {{-- Botón agregar al carrito --}}
<div class="pt-4">
  <button onclick="agregarAlCarrito()">
    🛒 Agregar al carrito
  </button>
</div>
        <div id="feedbackCarrito"
             class="mt-2 text-green-600 text-sm font-medium hidden opacity-0 transition-opacity duration-300">
          Producto agregado exitosamente
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function calcularCotizacion() {
    const ancho = parseFloat(document.getElementById('ancho').value);
    const alto = parseFloat(document.getElementById('alto').value);
    const precioBase = {{ $persiana->precio_m2 }};
    let total = 0;

    if (ancho > 0 && alto > 0) {
      total = ancho * alto * precioBase;
      document.querySelectorAll('.accesorio-checkbox:checked').forEach(chk => {
        total += parseFloat(chk.value);
      });
      document.getElementById('precioFinal').textContent = `$${total.toFixed(2)} MXN`;
      document.getElementById('resultado').classList.remove('hidden');
    }
  }

  function agregarAlCarrito() {
    const colorSeleccionado = document.querySelector('input[name="color"]:checked');
    const colorElegido = colorSeleccionado ? colorSeleccionado.value : 'Sin color';

    console.log('Color elegido:', colorElegido);

    const feedback = document.getElementById('feedbackCarrito');
    feedback.classList.remove('hidden');
    feedback.style.opacity = '1';

    setTimeout(() => {
      feedback.style.opacity = '0';
      setTimeout(() => {
        feedback.classList.add('hidden');
      }, 300);
    }, 3000);
  }
</script>
@endpush
