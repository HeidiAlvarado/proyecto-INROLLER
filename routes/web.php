<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PersianasController;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use App\Models\Persiana;
use Laravel\Socialite\Facades\Socialite;

// 🏠 Página principal
Route::get('/', fn() => view('inicio'));

// 🛍️ Catálogo general
Route::view('/catalogo', 'catalogo')->name('catalogo');

// 📂 Catálogo por categoría (Blackout / Dúo)
Route::get('/catalogo/{categoria}', function ($categoria) {
    $categoria = strtolower($categoria);

    if (!in_array($categoria, ['blackout', 'dúo'])) {
        abort(404, 'Categoría no válida');
    }

    $persianas = Persiana::whereRaw('LOWER(tipo) = ?', [$categoria])->get();
    return view('catalogo_categoria', compact('persianas', 'categoria'));
})->name('catalogo.categoria');

// 🔐 Autenticación con Google
Route::get('/auth/google', fn() => Socialite::driver('google')->redirect())->name('google.login');

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->stateless()->user();

    $user = User::updateOrCreate([
        'email' => $googleUser->getEmail(),
    ], [
        'name' => $googleUser->getName(),
        'password' => bcrypt('inroller_google_' . rand()),
        'google_id' => $googleUser->getId(),
        'avatar' => $googleUser->getAvatar(),
    ]);

    Auth::login($user);
    return redirect(RouteServiceProvider::HOME)->with('success', '¡Has iniciado sesión con Google exitosamente!');
});

// 👤 Perfil del usuario autenticado
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🔐 Rutas estándar de autenticación
require __DIR__.'/auth.php';

// 🛍️ Catálogo de persianas completo
Route::get('/catalogo/persianas', function () {
    $persianas = Persiana::all();
    return view('catalogo_persianas', compact('persianas'));
})->name('catalogo.persianas');

// 🧾 Vista individual de persiana
Route::get('/catalogo/persianas/{id}', function ($id) {
    $persiana = Persiana::findOrFail($id);
    return view('catalogo_persiana_show', compact('persiana'));
})->name('catalogo.persiana.show');

// 🛠️ Panel admin protegido por correo autorizado
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/persianas', function () {
        if (Str::lower(Auth::user()->email) !== 'admin@inroller.com') {
            abort(403, 'Acceso restringido al administrador');
        }
        return app(PersianasController::class)->index();
    })->name('persianas.index');

    Route::get('/persianas/crear', function () {
        if (Str::lower(Auth::user()->email) !== 'admin@inroller.com') {
            abort(403);
        }
        return app(PersianasController::class)->create();
    })->name('persianas.create');

    Route::post('/persianas', function (Request $request) {
        if (Str::lower(Auth::user()->email) !== 'admin@inroller.com') {
            abort(403);
        }
        return app(PersianasController::class)->store($request);
    })->name('persianas.store');

    Route::get('/persianas/{id}/editar', function ($id) {
        if (Str::lower(Auth::user()->email) !== 'admin@inroller.com') {
            abort(403);
        }
        return app(PersianasController::class)->edit($id);
    })->name('persianas.edit');

    Route::patch('/persianas/{id}', function (Request $request, $id) {
        if (Str::lower(Auth::user()->email) !== 'admin@inroller.com') {
            abort(403);
        }
        return app(PersianasController::class)->update($request, $id);
    })->name('persianas.update');

    Route::delete('/persianas/{id}', function ($id) {
        if (Str::lower(Auth::user()->email) !== 'admin@inroller.com') {
            abort(403);
        }
        return app(PersianasController::class)->destroy($id);
    })->name('persianas.destroy');
});
use App\Http\Controllers\CarritoController;

Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');

Route::delete('/carrito/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');

Route::get('/checkout', [CarritoController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [CarritoController::class, 'procesarCheckout'])->name('checkout.procesar');
Route::get('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::get('/carrito/actualizar/{id}/{cantidad}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
Route::get('/carrito/limpiar', [CarritoController::class, 'limpiar'])->name('carrito.limpiar');
Route::get('/carrito/total', [CarritoController::class, 'total'])->name('carrito.total');
Route::get('/carrito/obtener', [CarritoController::class, 'obtener'])->name('carrito.obtener');
Route::get('/carrito/obtener-cantidad', [CarritoController::class, 'obtenerCantidad'])->name('carrito.obtener-cantidad');
Route::get('/carrito/obtener-productos', [CarritoController::class, 'obtenerProductos'])->name('carrito.obtener-productos');
Route::get('/carrito/obtener-productos/{id}', [CarritoController::class, 'obtenerProductosPorId'])->name('carrito.obtener-productos.id');
Route::get('/carrito/obtener-productos/{id}/{cantidad}', [CarritoController::class, 'obtenerProductosPorIdCantidad'])->name('carrito.obtener-productos.id.cantidad');
Route::get('/carrito/obtener-productos/{id}/{cantidad}/{precio}', [CarritoController::class, 'obtenerProductosPorIdCantidadPrecio'])->name('carrito.obtener-productos.id.cantidad.precio');
Route::get('/carrito/obtener-productos/{id}/{cantidad}/{precio}/{descuento}', [CarritoController::class, 'obtenerProductosPorIdCantidadPrecioDescuento'])->name('carrito.obtener-productos.id.cantidad.precio.descuento');
Route::get('/carrito/obtener-productos/{id}/{cantidad}/{precio}/{descuento}/{total}', [CarritoController::class, 'obtenerProductosPorIdCantidadPrecioDescuentoTotal'])->name('carrito.obtener-productos.id.cantidad.precio.descuento.total');
Route::get('/carrito/obtener-productos/{id}/{cantidad}/{precio}/{descuento}/{total}/{impuesto}', [CarritoController::class, 'obtenerProductosPorIdCantidadPrecioDescuentoTotalImpuesto'])->name('carrito.obtener-productos.id.cantidad.precio.descuento.total.impuesto');
Route::get('/carrito/obtener-productos/{id}/{cantidad}/{precio}/{descuento}/{total}/{impuesto}/{envio}', [CarritoController::class, 'obtenerProductosPorIdCantidadPrecioDescuentoTotalImpuestoEnvio'])->name('carrito.obtener-productos.id.cantidad.precio.descuento.total.impuesto.envio');    
Route::get('/tablero', function () {
    return view('tablero');
})->name('tablero');
Route::get('/tablero/pedidos', function () {
    return view('tablero_pedidos');
})->name('tablero.pedidos');
Route::get('/tablero/pedidos/{id}', function ($id) {
    return view('tablero_pedido_show', ['id' => $id]);
})->name('tablero.pedido.show');
Route::get('/tablero/pedidos/{id}/editar', function ($id) {
    return view('tablero_pedido_edit', ['id' => $id]);
})->name('tablero.pedido.edit');
Route::post('/tablero/pedidos/{id}/actualizar', function (Request $request, $id) {
    return redirect()->route('tablero.pedido.show', ['id' => $id])->with('success', 'Pedido actualizado correctamente');
})->name('tablero.pedido.actualizar');
Route::get('/tablero/pedidos/{id}/eliminar', function ($id) {
    return redirect()->route('tablero.pedidos')->with('success', 'Pedido eliminado correctamente');
})->name('tablero.pedido.eliminar');
Route::get('/tablero/pedidos/{id}/detalles', function ($id) {
    return view('tablero_pedido_detalles', ['id' => $id]);
})->name('tablero.pedido.detalles');
Route::get('/tablero/pedidos/{id}/detalles/editar', function ($id) {
    return view('tablero_pedido_detalles_edit', ['id' => $id]);
})->name('tablero.pedido.detalles.edit');
Route::post('/tablero/pedidos/{id}/detalles/actualizar', function (Request $request, $id) {
    return redirect()->route('tablero.pedido.detalles', ['id' => $id])->with('success', 'Detalles del pedido actualizados correctamente');
})->name('tablero.pedido.detalles.actualizar');
Route::get('/tablero/pedidos/{id}/detalles/eliminar', function ($id) {
    return redirect()->route('tablero.pedido.detalles', ['id' => $id])->with('success', 'Detalles del pedido eliminados correctamente');
})->name('tablero.pedido.detalles.eliminar');