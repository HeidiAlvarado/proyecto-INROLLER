@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">
  <h2 class="text-2xl font-semibold mb-6 text-gray-800">🛒 Tu carrito</h2>

  @if(count($carrito) > 0)
    <table class="w-full text-sm text-left text-gray-700">
      <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
        <tr>
          <th class="px-4 py-3">Producto</th>
          <th class="px-4 py-3">Dimensiones</th>
          <th class="px-4 py-3">Accesorios</th>
          <th class="px-4 py-3">Cantidad</th>
          <th class="px-4 py-3">Subtotal</th>
          <th class="px-4 py-3">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @php $total = 0; @endphp
        @foreach($carrito as $item)
          @php
            $subtotal = $item->precio * $item->cantidad;
            $total += $subtotal;
          @endphp
          <tr class="border-b">
            <td class="px-4 py-3 flex items-center gap-3">
              <img src="{{ $item->imagen }}" alt="{{ $item->nombre }}" class="w-16 h-16 object-cover rounded">
              <div>
                <div class="font-semibold">{{ $item->nombre }}</div>
                <div class="text-xs text-gray-500">{{ $item->categoria }}</div>
              </div>
            </td>
            <td class="px-4 py-3 text-sm text-gray-600">
              {{ $item->ancho ?? '?' }}m x {{ $item->alto ?? '?' }}m
            </td>
            <td class="px-4 py-3 text-sm text-gray-600">
              @if(!empty($item->accesorios) && count($item->accesorios) > 0)
                <ul class="list-disc pl-4">
                  @foreach($item->accesorios as $acc)
                    <li>{{ $acc->nombre }} (${{ $acc->precio }})</li>
                  @endforeach
                </ul>
              @else
                <span class="text-gray-400">Sin accesorios</span>
              @endif
            </td>
            <td class="px-4 py-3">
              <form action="{{ route('carrito.actualizar') }}" method="POST" class="flex items-center gap-2">
                @csrf
                <input type="hidden" name="id" value="{{ $item->id }}">
                <input type="number" name="cantidad" value="{{ $item->cantidad }}" min="1"
                  class="w-16 border-gray-300 rounded text-center">
                <button type="submit" class="text-blue-600 hover:underline text-sm">Actualizar</button>
              </form>
            </td>
            <td class="px-4 py-3 font-semibold">${{ number_format($subtotal, 2) }}</td>
            <td class="px-4 py-3">
              <form action="{{ route('carrito.eliminar', $item->id) }}" method="POST">
                @csrf
                <button type="submit" class="text-red-600 hover:underline text-sm">Eliminar</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div class="mt-6 text-right">
      <div class="text-lg font-bold text-gray-800">Total: ${{ number_format($total, 2) }}</div>
      <a href="{{ route('checkout') }}" class="inline-block mt-4 bg-[#ee682f] text-white px-6 py-2 rounded hover:bg-[#d95e2a] transition">
        Continuar al checkout
      </a>
    </div>
  @else
    <div class="text-center text-gray-500">
      Tu carrito está vacío. <a href="{{ route('catalogo') }}" class="text-blue-600 hover:underline">Explora el catálogo</a>.
    </div>
  @endif
</div>
@endsection
