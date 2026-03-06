<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','Mega Cerámicas')</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* ====== BASE ====== */
:root{
    --ml-yellow:#ffe600;
    --ml-blue:#0b3d91;
    --bg:#f5f6f7;
    --text:#222;
    --muted:#666;
    --card:#fff;
    --border:#e6e6e6;
    --shadow:0 8px 24px rgba(0,0,0,0.08);
    --shadow-soft:0 6px 18px rgba(0,0,0,0.06);
    --radius:14px;
}

*{ box-sizing:border-box; }

body{
    font-family: Arial, sans-serif;
    margin:0;
    background: var(--bg);
    color: var(--text);
}

/* ====== TOPBAR / HEADER (MercadoLibre feel) ====== */
.header{
    background: var(--ml-yellow);
    border-bottom: 1px solid rgba(0,0,0,0.08);
}

.header-inner{
    max-width: 1200px;
    margin: 0 auto;
    padding: 12px 16px;
    display:flex;
    gap:14px;
    align-items:center;
    justify-content:space-between;
}

.brand{
    display:flex;
    align-items:center;
    gap:10px;
    font-weight:800;
    letter-spacing:0.5px;
    color:#111;
    text-decoration:none;
    white-space:nowrap;
}

.brand-badge{
    width:34px;
    height:34px;
    border-radius:10px;
    background: var(--ml-blue);
    display:grid;
    place-items:center;
    color:#fff;
    font-weight:900;
    box-shadow: 0 6px 12px rgba(11,61,145,0.2);
}

.search{
    flex: 1;
    max-width: 650px;
    display:flex;
    background:#fff;
    border:1px solid rgba(0,0,0,0.12);
    border-radius: 12px;
    overflow:hidden;
    box-shadow: 0 4px 14px rgba(0,0,0,0.06);
}

.search input{
    border:0;
    outline:none;
    padding: 12px 14px;
    width:100%;
    font-size:14px;
}

.search button{
    border:0;
    background: var(--ml-blue);
    color:#fff;
    padding: 0 16px;
    cursor:pointer;
    font-weight:700;
}

.search button:hover{
    filter: brightness(0.92);
}

.header-actions{
    display:flex;
    align-items:center;
    gap:10px;
}

.header-actions a{
    text-decoration:none;
    color:#111;
    font-weight:700;
    font-size:14px;
    padding:10px 12px;
    border-radius: 10px;
    background: rgba(255,255,255,0.55);
    border: 1px solid rgba(0,0,0,0.10);
}

.header-actions a:hover{
    background:#fff;
}

/* ====== NAV LINKS ====== */
.nav{
    background:#fff;
    border-bottom: 1px solid var(--border);
}

.nav-inner{
    max-width: 1200px;
    margin: 0 auto;
    padding: 10px 16px;
    display:flex;
    gap:16px;
    flex-wrap:wrap;
    align-items:center;
}

.nav a{
    text-decoration:none;
    color:#222;
    font-size:14px;
    font-weight:700;
    padding: 8px 10px;
    border-radius: 10px;
}

.nav a:hover{
    background: rgba(11,61,145,0.08);
    color: var(--ml-blue);
}

.nav a.active{
    background: rgba(11,61,145,0.12);
    color: var(--ml-blue);
}

/* ====== CONTAINER ====== */
.container{
    max-width: 1200px;
    margin: 22px auto;
    padding: 0 16px;
}

/* ====== CARD SYSTEM ====== */
.card{
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow-soft);
    border: 1px solid var(--border);
    padding: 18px;
}

.grid{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 16px;
}

/* ====== PRODUCT CARD (para que tus vistas públicas luzcan pro) ====== */
.product-card{
    background:#fff;
    border:1px solid var(--border);
    border-radius: 14px;
    overflow:hidden;
    box-shadow: 0 10px 22px rgba(0,0,0,0.06);
    transition: transform .18s ease, box-shadow .18s ease;
}

.product-card:hover{
    transform: translateY(-4px);
    box-shadow: 0 18px 34px rgba(0,0,0,0.10);
}

.product-img{
    width:100%;
    height: 180px;
    object-fit: cover;
    display:block;
    background:#f0f0f0;
}

.product-body{
    padding: 14px;
}

.product-title{
    margin:0 0 8px 0;
    font-size: 14px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .2px;
}

.product-desc{
    margin:0 0 10px 0;
    font-size: 12px;
    color: var(--muted);
    min-height: 32px;
}

.price{
    font-size: 18px;
    font-weight: 900;
    margin: 6px 0;
}

.badges{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    margin: 8px 0 12px;
}

.badge{
    font-size: 11px;
    padding: 6px 8px;
    border-radius: 999px;
    border:1px solid var(--border);
    background:#fafafa;
    color:#333;
    font-weight:700;
}

.badge.stock{
    background: rgba(46,204,113,0.12);
    border-color: rgba(46,204,113,0.35);
}

.badge.low{
    background: rgba(231,76,60,0.12);
    border-color: rgba(231,76,60,0.35);
}

/* ====== BUTTONS ====== */
.btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    padding: 10px 12px;
    border-radius: 10px;
    text-decoration:none;
    border: 0;
    cursor:pointer;
    font-weight:800;
    font-size: 13px;
}

.btn-primary{
    background: var(--ml-blue);
    color:#fff;
}

.btn-primary:hover{
    filter: brightness(0.92);
}

.btn-outline{
    background: #fff;
    border: 1px solid rgba(0,0,0,0.16);
    color:#111;
}

.btn-outline:hover{
    background: rgba(0,0,0,0.04);
}

/* ====== FOOTER ====== */
.footer{
    text-align:center;
    padding: 26px 16px;
    color:#777;
    margin-top: 28px;
}

/* ====== RESPONSIVE ====== */
@media (max-width: 900px){
    .header-inner{
        flex-wrap:wrap;
        justify-content:flex-start;
    }
    .search{
        order: 3;
        width: 100%;
        max-width: none;
    }
    .header-actions{
        margin-left:auto;
    }
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="header-inner">

        <a class="brand" href="{{ route('public.home') }}">
            <span class="brand-badge">M</span>
            <span>MEGA CERÁMICAS</span>
        </a>

        <!-- Buscador visual (NO rompe nada). 
             Si luego quieres que busque de verdad, lo conectamos al catálogo con ?q= -->
        <form class="search" method="GET" action="{{ route('public.catalogo') }}">
            <input type="text" name="q" placeholder="Buscar productos, cerámicas, griferías..." value="{{ request('q') }}">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>

        <div class="header-actions">
            <a href="{{ route('login') }}">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </a>
        </div>

    </div>
</div>

<!-- NAV -->
<div class="nav">
    <div class="nav-inner">

        <a href="{{ route('public.home') }}"
           class="{{ request()->routeIs('public.home') ? 'active' : '' }}">
            Inicio
        </a>

        <a href="{{ route('public.catalogo') }}"
           class="{{ request()->routeIs('public.catalogo') ? 'active' : '' }}">
            Productos
        </a>

        <a href="{{ route('public.sucursales') }}"
           class="{{ request()->routeIs('public.sucursales') ? 'active' : '' }}">
            Sucursales
        </a>

        <a href="{{ route('postulantes.create') }}"
           class="{{ request()->routeIs('postulantes.*') ? 'active' : '' }}">
            Trabaja con Nosotros
        </a>

    </div>
</div>

<!-- CONTENT -->
<div class="container">
    @yield('content')
</div>

<div class="footer">
    © {{ date('Y') }} Mega Cerámicas
</div>

</body>
</html>