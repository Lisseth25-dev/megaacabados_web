<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Sucursal;

class PublicController extends Controller
{
    public function home()
    {
        $destacados = Producto::orderByDesc('id')
            ->take(6)
            ->get();

        return view('public.home', compact('destacados'));
    }

public function catalogo()
{
    $q = request('q');

    $productos = Producto::with(['categoria', 'sucursal'])
        ->when($q, function ($query) use ($q) {
            $query->where('nombre', 'like', "%{$q}%")
                  ->orWhere('descripcion', 'like', "%{$q}%");
        })
        ->orderBy('nombre')
        ->get();

    return view('public.catalogo', compact('productos'));
}

    public function show(Producto $producto)
    {
        $producto->load(['categoria', 'sucursal']);

        return view('public.producto_show', compact('producto'));
    }

    public function sucursales()
    {
        $sucursales = Sucursal::orderBy('nombre')->get();

        return view('public.sucursales', compact('sucursales'));
    }
}