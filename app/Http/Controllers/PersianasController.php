<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persiana;

class PersianasController extends Controller
{
    /**
     * Mostrar el formulario para crear una nueva persiana.
     */
    public function create()
    {
        return view('admin.persianas.create');
    }

    /**
     * Guardar una nueva persiana en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|in:Blackout,Dúo',
            'descripcion' => 'required|string',
            'precio_m2' => 'required|integer',
            'imagen_principal' => 'nullable|image|max:2048',
            'colores' => 'nullable|array',
            'colores.*.nombre' => 'nullable|string|max:50',
            'colores.*.imagen' => 'nullable|image|max:2048',
        ]);

        // Imagen principal
        $imagen = null;
        if ($request->hasFile('imagen_principal')) {
            $imagen = $request->file('imagen_principal')->store('persianas', 'public');
        }

        // Procesar colores con imagen
        $colores = [];
        if ($request->has('colores')) {
            foreach ($request->input('colores') as $index => $colorData) {
                if (!empty($colorData['nombre'])) {
                    $imagenColor = null;
                    if ($request->hasFile("colores.$index.imagen")) {
                        $imagenColor = $request->file("colores.$index.imagen")->store('colores', 'public');
                    }
                    $colores[] = [
                        'nombre' => $colorData['nombre'],
                        'imagen' => $imagenColor,
                    ];
                }
            }
        }

        // Crear persiana
        Persiana::create([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'precio_m2' => $request->precio_m2,
            'imagen_principal' => $imagen,
            'colores' => $colores,
        ]);

        return redirect()->route('persianas.index')->with('success', 'Persiana agregada exitosamente.');
    }

    /**
     * Mostrar el formulario de edición.
     */
    public function edit($id)
    {
        $persiana = Persiana::findOrFail($id);
        return view('admin.persianas.edit', compact('persiana'));
    }

    /**
     * Actualizar una persiana existente.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo' => 'required|in:Blackout,Dúo',
            'descripcion' => 'required|string',
            'precio_m2' => 'required|integer',
            'imagen_principal' => 'nullable|image|max:2048',
            'colores' => 'nullable|array',
            'colores.*.nombre' => 'nullable|string|max:50',
            'colores.*.imagen' => 'nullable|image|max:2048',
        ]);

        $persiana = Persiana::findOrFail($id);

        // Imagen principal
        if ($request->hasFile('imagen_principal')) {
            $imagen = $request->file('imagen_principal')->store('persianas', 'public');
            $persiana->imagen_principal = $imagen;
        }

        // Actualizar campos básicos
        $persiana->update([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'precio_m2' => $request->precio_m2,
        ]);

        // Procesar colores con imagen
        $colores = [];
        if ($request->has('colores')) {
            foreach ($request->input('colores') as $index => $colorData) {
                if (!empty($colorData['nombre'])) {
                    $imagenColor = $persiana->colores[$index]['imagen'] ?? null;
                    if ($request->hasFile("colores.$index.imagen")) {
                        $imagenColor = $request->file("colores.$index.imagen")->store('colores', 'public');
                    }
                    $colores[] = [
                        'nombre' => $colorData['nombre'],
                        'imagen' => $imagenColor,
                    ];
                }
            }
        }

        $persiana->colores = $colores;
        $persiana->save();

        return redirect()->route('persianas.index')->with('success', 'Persiana actualizada correctamente.');
    }

    /**
     * Eliminar una persiana.
     */
    public function destroy($id)
    {
        $persiana = Persiana::findOrFail($id);
        $persiana->delete();

        return redirect()->route('persianas.index')->with('success', 'Persiana eliminada correctamente.');
    }
    /**
 * Mostrar el listado de persianas.
 */
public function index()
{
    $persianas = Persiana::all();
    return view('admin.persianas.index', compact('persianas'));
}
    
}
