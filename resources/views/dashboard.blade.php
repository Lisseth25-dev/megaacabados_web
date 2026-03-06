@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container">
    <h1>Panel Administrativo</h1>
    <p style="margin-top:-10px;color:#718093;">
        Resumen ejecutivo del sistema
    </p>
  
    {{-- ===== CARDS PRINCIPALES ===== --}}
    <div class="grid">
        <div class="card">
            <i class="fa-solid fa-layer-group"></i>
            <h2>Categorías</h2>
            <div class="number" data-target="{{ $totalCategorias }}">0</div>
            <p>Total registradas</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-box-open"></i>
            <h2>Productos</h2>
            <div class="number" data-target="{{ $totalProductos }}">0</div>
            <p>Total en catálogo</p>
        </div>

        <div class="card">
            <i class="fa-solid fa-store"></i>
            <h2>Sucursales</h2>
            <div class="number" data-target="{{ $totalSucursales }}">0</div>
            <p>Total activas</p>
        </div>

        <div class="card card-danger">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <h2>Stock Bajo</h2>
            <div class="number" data-target="{{ $productosStockBajo }}">0</div>
            <p>Productos con stock &lt; 5</p>
        </div>
    </div>

    {{-- ===== SEGUNDA FILA: INVENTARIO + POSTULANTES ===== --}}
    <div class="grid" style="margin-top:20px;">
        <div class="card" style="border-left:4px solid #44bd32;">
            <i class="fa-solid fa-dollar-sign"></i>
            <h2>Valor de Inventario</h2>
            <div style="font-size:26px;font-weight:bold;color:#44bd32;margin:10px 0;">
                $ {{ number_format($valorInventario, 2, '.', ',') }}
            </div>
            <p>Precio × Stock (suma total)</p>
        </div>

        <div class="card" style="border-left:4px solid #3498db;">
            <i class="fa-solid fa-user-tie"></i>
            <h2>Postulantes</h2>
            <div class="number" data-target="{{ $totalPostulantes }}">0</div>
            <p>Solicitudes recibidas</p>
        </div>

        <div class="card" style="border-left:4px solid #9b59b6;">
            <i class="fa-solid fa-crown"></i>
            <h2>Categoría Top</h2>
            <div style="font-size:16px;font-weight:bold;color:#2f3640;margin-top:10px;">
                {{ $categoriaTop?->nombre ?? '—' }}
            </div>
            <p style="margin-top:8px;color:#718093;">
                Productos: <b>{{ $categoriaTop?->productos_count ?? 0 }}</b>
            </p>
        </div>

        <div class="card" style="border-left:4px solid #f39c12;">
            <i class="fa-solid fa-location-dot"></i>
            <h2>Sucursal Top</h2>
            <div style="font-size:16px;font-weight:bold;color:#2f3640;margin-top:10px;">
                {{ $sucursalTop?->nombre ?? '—' }}
            </div>
            <p style="margin-top:8px;color:#718093;">
                Productos: <b>{{ $sucursalTop?->productos_count ?? 0 }}</b>
            </p>
        </div>
    </div>

    {{-- ===== GRÁFICOS (tipo Power BI) ===== --}}
    <div style="display:grid; grid-template-columns: 1.2fr 1fr; gap:20px; margin-top:25px;">
        <div class="card" style="border-left:4px solid #0b3d91;">
            <h2 style="margin-top:0;">Totales del Sistema</h2>
            <canvas
                id="resumenChart"
                data-categorias="{{ $totalCategorias }}"
                data-productos="{{ $totalProductos }}"
                data-sucursales="{{ $totalSucursales }}"
                style="max-height:340px;"
            ></canvas>
            <p style="margin-top:10px;color:#718093;">
                Comparación general por módulos.
            </p>
        </div>

        <div class="card" style="border-left:4px solid #2ecc71;">
            <h2 style="margin-top:0;">Ranking de Categorías (Top 8)</h2>
            <canvas id="rankingCategoriasChart"
                data-labels='@json($rankingCategorias->take(8)->pluck("nombre"))'
                data-values='@json($rankingCategorias->take(8)->pluck("productos_count"))'
                style="max-height:340px;"
            ></canvas>
            <p style="margin-top:10px;color:#718093;">
                Categorías ordenadas por cantidad de productos.
            </p>
        </div>
    </div>
    <div class="card" style="display:flex; align-items:center; justify-content:space-between; border-left:4px solid #0b3d91; margin-bottom:15px;">
    <div>
        <div style="font-weight:bold; color:#2f3640;">
            Bienvenido, {{ Auth::user()->name ?? Auth::user()->email }}
        </div>
        <div style="color:#718093; font-size:13px;">
            Última actualización: {{ now()->format('Y-m-d H:i') }}
        </div>
    </div>

    <div style="display:flex; gap:10px;">
        <a href="#stock-bajo" class="btn btn-edit">Ver Stock Bajo</a>
    </div>
</div>
    {{-- ===== STOCK BAJO: TABLA ===== --}}
    <div class="card" style="margin-top:25px; border-left:4px solid #c82333;">
        <h2 style="margin-top:0;">
            Productos con Stock Bajo
            <span style="font-size:14px;color:#718093;font-weight:normal;">
                (stock &lt; 5)
            </span>
        </h2>
        @if($productosStockBajoLista->count())
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Stock</th>
                        <th>Precio</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productosStockBajoLista as $p)
                        <tr>
                            <td>{{ $p->nombre }}</td>
                            <td>{{ $p->categoria->nombre ?? '—' }}</td>
                            <td><b>{{ $p->stock }}</b></td>
                            <td>$ {{ number_format($p->precio, 2, '.', ',') }}</td>
                            <td>$ {{ number_format($p->precio * $p->stock, 2, '.', ',') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color:#718093;margin:0;">
                Excelente ✅ No hay productos con stock bajo.
            </p>
        @endif
    </div>
</div>
<div id="stock-bajo" class="card" style="margin-top:25px; border-left:4px solid #c82333;">

{{-- ===== JS Ranking Categorías (Chart.js) ===== --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const c = document.getElementById('rankingCategoriasChart');
    if (!c) return;

    const labels = JSON.parse(c.dataset.labels || "[]");
    const values = JSON.parse(c.dataset.values || "[]");

    const ctx = c.getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Productos por categoría',
                data: values
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
});
</script>
@endsection