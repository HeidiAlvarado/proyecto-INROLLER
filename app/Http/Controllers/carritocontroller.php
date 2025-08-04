<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session('carrito', []);
        return view('carrito', compact('carrito'));
    }

    public function agregar(Request $request)
    {
        $producto = $this->formatearProducto($request);

        $carrito = session('carrito', []);

        foreach ($carrito as &$item) {
            if (
                $item['id'] == $producto['id'] &&
                $item['ancho'] == $producto['ancho'] &&
                $item['alto'] == $producto['alto']
            ) {
                $item['cantidad'] += $producto['cantidad'];
                $item['total'] = $this->calcularTotal($item);
                session(['carrito' => $carrito]);
                return redirect()->route('carrito.index');
            }
        }

        $producto['total'] = $this->calcularTotal($producto);
        $carrito[] = $producto;
        session(['carrito' => $carrito]);

        return redirect()->route('carrito.index');
    }

    public function agregarAlCarrito(Request $request)
    {
        $producto = $this->formatearProducto($request);
        $producto['total'] = $this->calcularTotal($producto);

        $carrito = session('carrito', []);
        $carrito[] = $producto;
        session(['carrito' => $carrito]);

        return response()->json(['success' => true, 'message' => 'Producto agregado al carrito']);
    }

    public function eliminar($id)
    {
        $carrito = session('carrito', []);
        $carrito = array_filter($carrito, fn($item) => $item['id'] != $id);
        session(['carrito' => $carrito]);
        return redirect()->route('carrito.index');
    }

    public function actualizar(Request $request)
    {
        $carrito = session('carrito', []);
        foreach ($carrito as &$item) {
            if ($item['id'] == $request->id) {
                $item['cantidad'] = max(1, (int)$request->cantidad);
                $item['total'] = $this->calcularTotal($item);
                break;
            }
        }
        session(['carrito' => $carrito]);
        return redirect()->route('carrito.index');
    }

    public function limpiar()
    {
        session(['carrito' => []]);
        return redirect()->route('carrito.index');
    }

    public function total()
    {
        $carrito = session('carrito', []);
        $total = array_reduce($carrito, fn($carry, $item) => $carry + $item['total'], 0);
        return response()->json(['total' => $total]);
    }

    public function obtener()
    {
        return response()->json(session('carrito', []));
    }

    public function obtenerCantidad()
    {
        $carrito = session('carrito', []);
        $cantidad = array_reduce($carrito, fn($carry, $item) => $carry + $item['cantidad'], 0);
        return response()->json(['cantidad' => $cantidad]);
    }

    public function obtenerProductos()
    {
        return response()->json(session('carrito', []));
    }

    public function obtenerProductosPorId($id)
    {
        $carrito = session('carrito', []);
        $producto = array_filter($carrito, fn($item) => $item['id'] == $id);
        return response()->json(array_values($producto));
    }

    public function obtenerProductosPorIdCantidad($id, $cantidad)
    {
        $carrito = session('carrito', []);
        $producto = array_filter($carrito, fn($item) => $item['id'] == $id && $item['cantidad'] == $cantidad);
        return response()->json(array_values($producto));
    }

    public function obtenerProductosPorIdCantidadPrecio($id, $cantidad, $precio)
    {
        $carrito = session('carrito', []);
        $producto = array_filter($carrito, fn($item) => $item['id'] == $id && $item['cantidad'] == $cantidad && $item['precio'] == $precio);
        return response()->json(array_values($producto));
    }

    public function checkout()
    {
        $carrito = session('carrito', []);
        if (empty($carrito)) {
            return redirect()->route('carrito.index')->with('error', 'El carrito está vacío');
        }
        return view('checkout', compact('carrito'));
    }

    public function procesarCheckout(Request $request)
    {
        $carrito = session('carrito', []);
        if (empty($carrito)) {
            return redirect()->route('carrito.index')->with('error', 'El carrito está vacío');
        }

        session(['carrito' => []]);
        return redirect()->route('carrito.index')->with('success', 'Pedido realizado con éxito');
    }

    public function calcularCotizacion(Request $request)
    {
        $ancho = $request->input('ancho');
        $alto = $request->input('alto');
        $precioPorMetroCuadrado = 199;

        if (!$ancho || !$alto) {
            return response()->json(['error' => 'Ancho y alto son requeridos'], 400);
        }

        $area = $ancho * $alto;
        $total = $area * $precioPorMetroCuadrado;

        return response()->json(['total' => number_format($total, 2)]);
    }

    // 🧩 Helpers

    private function formatearProducto(Request $request)
    {
        return [
            'id' => $request->id,
            'nombre' => $request->nombre,
            'categoria' => $request->categoria,
            'imagen' => $request->imagen,
            'precio' => $request->precio,
            'cantidad' => $request->cantidad ?? 1,
            'ancho' => $request->ancho,
            'alto' => $request->alto,
            'accesorios' => $request->accesorios ? json_decode($request->accesorios, true) : [],
            'descuento' => $request->descuento ?? 0,
            'impuesto' => $request->impuesto ?? 0,
            'envio' => $request->envio ?? 0,
        ];
    }

    private function calcularTotal(array $producto)
    {
        $subtotal = $producto['precio'] * $producto['cantidad'];
        $descuento = $subtotal * ($producto['descuento'] / 100);
        $impuesto = $subtotal * ($producto['impuesto'] / 100);
        return $subtotal - $descuento + $impuesto + $producto['envio'];
    }
}
