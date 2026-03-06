<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Sucursal;
use App\Models\Postulante;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ===== CONTADORES =====

        $totalCategorias = Categoria::count();
        $totalProductos = Producto::count();
        $totalSucursales = Sucursal::count();
        $totalPostulantes = Postulante::count();

        // ===== INVENTARIO =====

        $valorInventario = Producto::sum(DB::raw('precio * stock'));

        // ===== STOCK BAJO =====

        $productosStockBajo = Producto::where('stock', '<', 5)->count();

        $productosStockBajoLista = Producto::with(['categoria','sucursal'])
            ->where('stock', '<', 5)
            ->get();

        // ===== RANKING CATEGORIAS =====

        $rankingCategorias = Categoria::withCount('productos')
            ->orderByDesc('productos_count')
            ->get();

        // ===== TOP CATEGORIA =====

        $categoriaTop = Categoria::withCount('productos')
            ->orderByDesc('productos_count')
            ->first();

        // ===== TOP SUCURSAL =====

        $sucursalTop = Sucursal::withCount('productos')
            ->orderByDesc('productos_count')
            ->first();

        return view('dashboard', compact(
            'totalCategorias',
            'totalProductos',
            'totalSucursales',
            'totalPostulantes',
            'valorInventario',
            'productosStockBajo',
            'productosStockBajoLista',
            'rankingCategorias',
            'categoriaTop',
            'sucursalTop'
        ));
    }
}