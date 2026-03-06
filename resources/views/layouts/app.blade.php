<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Megaacabados')</title>

    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f8f9fa;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background-color: #0b3d91;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            gap: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            padding-bottom: 3px;
        }

        .navbar a:hover {
            opacity: 0.85;
        }

        .navbar a.active {
            border-bottom: 2px solid #ffffff;
        }

        /* ===== CONTAINER ===== */
        .container {
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            max-width: 1100px;
        }

        h1, h2 {
            margin-bottom: 20px;
            color: #2f3640;
        }

        /* ===== FORMULARIOS ===== */
        label {
            font-weight: bold;
            color: #2f3640;
        }

        input, textarea {
            padding: 10px;
            width: 100%;
            margin-top: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #0b3d91;
        }

        button {
            padding: 10px 15px;
            background: #0b3d91;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #082c6c;
        }

        .success {
            color: #2ecc71;
            margin-bottom: 15px;
        }

        .error {
            color: #e74c3c;
            margin-bottom: 15px;
        }

        /* ===== TABLAS ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #0b3d91;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        /* ===== BOTONES ===== */
        .btn {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }

        .btn-create { background-color: #44bd32; }
        .btn-edit { background-color: #3498db; }
        .btn-delete {
            background-color: #e84118;
            border: none;
            cursor: pointer;
        }

        .btn-create:hover { background-color: #3aa82b; }
        .btn-edit:hover { background-color: #2c80b4; }
        .btn-delete:hover { background-color: #c23616; }

        .actions {
            display: flex;
            gap: 5px;
        }

        /* ===== GRID DASHBOARD ===== */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            transition: all 0.25s ease;
            border-left: 4px solid #0b3d91;
        }

        .card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 14px 35px rgba(0,0,0,0.10);
        }

        .card h2 {
            margin-bottom: 10px;
            font-size: 18px;
            color: #2f3640;
        }

        .card p {
            font-size: 14px;
            color: #718093;
        }

        .card i {
            font-size: 26px;
            color: #0b3d91;
            margin-bottom: 10px;
        }

        .number {
            font-size: 28px;
            font-weight: bold;
            color: #0b3d91;
            margin: 10px 0;
        }

        .card-danger {
            border-left: 4px solid #c82333;
        }

        .card-danger i,
        .card-danger .number {
            color: #c82333;
        }

        canvas {
            margin-top: 30px;
        }

        select {
            padding: 10px;
            width: 100%;
            margin-top: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: white;
        }

        select:focus {
            outline: none;
            border-color: #0b3d91;
        }
    </style>
</head>

<body>

<div class="navbar" style="justify-content: space-between;">
    <div style="display:flex; align-items:center; gap:25px;">
        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Inicio
        </a>

        <a href="{{ route('categorias.index') }}"
           class="{{ request()->routeIs('categorias.*') ? 'active' : '' }}">
            Categorías
        </a>

        <a href="{{ route('productos.index') }}"
           class="{{ request()->routeIs('productos.*') ? 'active' : '' }}">
            Productos
        </a>

        <a href="{{ route('sucursales.index') }}"
           class="{{ request()->routeIs('sucursales.*') ? 'active' : '' }}">
            Sucursales
        </a>

        <a href="{{ route('postulantes.create') }}"
           class="{{ request()->routeIs('postulantes.*') ? 'active' : '' }}">
            Trabaja con Nosotros
        </a>
    </div>

    <div style="display:flex; align-items:center; gap:12px;">
        @auth
            <span style="color:#fff; font-size:14px; opacity:0.9;">
                {{ Auth::user()->name ?? Auth::user()->email }}
            </span>

            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" style="background:transparent; border:1px solid rgba(255,255,255,0.6);">
                    Salir
                </button>
            </form>
        @else
            @if (Route::has('login'))
                <a href="{{ route('login') }}"
                   class="{{ request()->routeIs('login') ? 'active' : '' }}"
                   style="border:1px solid rgba(255,255,255,0.6); padding:6px 10px; border-radius:6px;">
                    Login
                </a>
            @endif
        @endauth
    </div>
</div>

{{-- ✅ AQUÍ SE MUESTRA EL CONTENIDO DE CADA VISTA --}}
@yield('content')

<!-- ===== CONTADORES ANIMADOS (solo afecta si existen .number) ===== -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll('.number');
    if (!counters.length) return;

    counters.forEach(counter => {
        const update = () => {
            const target = +counter.getAttribute('data-target');
            const current = +counter.innerText;
            const increment = target / 30;

            if (current < target) {
                counter.innerText = Math.ceil(current + increment);
                setTimeout(update, 40);
            } else {
                counter.innerText = target;
            }
        };

        counter.innerText = 0;
        update();
    });
});
</script>

<!-- ===== GRÁFICO DASHBOARD (solo si existe #resumenChart) ===== -->
<script>
document.addEventListener("DOMContentLoaded", () => {
    const canvas = document.getElementById('resumenChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Categorías', 'Productos', 'Sucursales'],
            datasets: [{
                label: 'Resumen del Sistema',
                data: [
                    parseInt(canvas.dataset.categorias),
                    parseInt(canvas.dataset.productos),
                    parseInt(canvas.dataset.sucursales)
                ]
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

</body>
</html>