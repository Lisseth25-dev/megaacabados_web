<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Sucursal;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['categoria', 'sucursal'])
            ->orderBy('nombre')
            ->get();

        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $sucursales = Sucursal::orderBy('nombre')->get();

        return view('productos.create', compact('categorias', 'sucursales'));
    }

  public function store(Request $request)
{
    $validated = $request->validate([
        'nombre'       => 'required|min:2|max:255',
        'descripcion'  => 'nullable|max:1000',
        'precio'       => 'required|numeric|min:0',
        'stock'        => 'required|integer|min:0',
        'categoria_id' => 'required|exists:categorias,id',
        'sucursal_id'  => 'required|exists:sucursales,id',
        'imagen'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ], [
        'precio.min' => 'El precio no puede ser negativo.',
        'stock.min'  => 'El stock no puede ser negativo.',

        // 
        'imagen.image' => 'El archivo debe ser una imagen.',
        'imagen.mimes' => 'La imagen debe ser JPG, JPEG, PNG o WEBP.',
        'imagen.max'   => 'La imagen no debe superar 2MB.',
    ]);

    //  Guardar imagen 
    if ($request->hasFile('imagen')) {
        $validated['imagen'] = $request->file('imagen')->store('productos', 'public');
    }

    Producto::create($validated);

    return redirect()->route('productos.index')
        ->with('success', 'Producto creado correctamente');
}

    public function edit(Producto $producto)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $sucursales = Sucursal::orderBy('nombre')->get();

        return view('productos.edit', compact('producto', 'categorias', 'sucursales'));
    }

public function update(Request $request, Producto $producto)
{
    $validated = $request->validate([
        'nombre'       => 'required|min:2|max:255',
        'descripcion'  => 'nullable|max:1000',
        'precio'       => 'required|numeric|min:0',
        'stock'        => 'required|integer|min:0',
        'categoria_id' => 'required|exists:categorias,id',
        'sucursal_id'  => 'required|exists:sucursales,id',
        'imagen'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ], [
        'precio.min' => 'El precio no puede ser negativo.',
        'stock.min'  => 'El stock no puede ser negativo.',
    ]);

    // Si se sube nueva imagen
    if ($request->hasFile('imagen')) {
        $validated['imagen'] = $request->file('imagen')->store('productos', 'public');
    }

    $producto->update($validated);

    return redirect()->route('productos.index')
        ->with('success', 'Producto actualizado correctamente');
}

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('productos.index')
            ->with('success', 'Producto eliminado correctamente');
    }
}