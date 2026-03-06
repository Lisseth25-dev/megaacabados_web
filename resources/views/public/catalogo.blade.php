@extends('layouts.public')

@section('title','Catálogo')

@section('content')

<div class="card">
    <h1 style="margin:0;">Catálogo de Productos</h1>
    <p style="margin:8px 0 0; color:#666;">
        Encuentra productos por nombre o descripción.
    </p>

    {{-- El buscador ya está en el header, pero dejamos este también dentro del catálogo --}}
    <form method="GET" action="{{ route('public.catalogo') }}" style="margin-top:14px; display:flex; gap:10px; flex-wrap:wrap;">
        <input
            type="text"
            name="q"
            placeholder="Buscar producto..."
            value="{{ request('q') }}"
            style="padding:12px 14px; width:100%; max-width:520px; border:1px solid #ddd; border-radius:12px; outline:none;"
        >
        <button class="btn btn-primary" type="submit" style="border:0;">
            <i class="fa-solid fa-magnifying-glass"></i> Buscar
        </button>

        @if(request('q'))
            <a class="btn btn-outline" href="{{ route('public.catalogo') }}">
                Limpiar
            </a>
        @endif
    </form>
</div>

<br>

<div class="grid">
    @forelse($productos as $producto)

        @php
            $img = $producto->imagen
                ? asset('storage/'.$producto->imagen)
                : asset('img/productos/default.jpg');

            $stockBajo = ($producto->stock !== null && $producto->stock < 5);
        @endphp

        <div class="product-card">

            <img class="product-img"
                 src="{{ $img }}"
                 alt="{{ $producto->nombre }}">

            <div class="product-body">

                <h3 class="product-title">
                    {{ $producto->nombre }}
                </h3>

                <p class="product-desc">
                    {{ \Illuminate\Support\Str::limit($producto->descripcion ?? 'Producto disponible en Mega Cerámicas.', 90) }}
                </p>

                <div class="price">
                    $ {{ number_format($producto->precio, 2) }}
                </div>

                <div class="badges">
                    <span class="badge {{ $stockBajo ? 'low' : 'stock' }}">
                        <i class="fa-solid {{ $stockBajo ? 'fa-triangle-exclamation' : 'fa-check' }}"></i>
                        Stock: {{ $producto->stock }}
                    </span>

                    @if(optional($producto->categoria)->nombre)
                        <span class="badge">
                            <i class="fa-solid fa-tags"></i>
                            {{ optional($producto->categoria)->nombre }}
                        </span>
                    @endif

                    @if(optional($producto->sucursal)->nombre)
                        <span class="badge">
                            <i class="fa-solid fa-location-dot"></i>
                            {{ optional($producto->sucursal)->nombre }}
                        </span>
                    @endif
                </div>

                <a class="btn btn-primary" style="width:100%;"
                   href="{{ route('public.producto.show', $producto->id) }}">
                    Ver Producto
                </a>
            </div>

        </div>

    @empty
        <div class="card">
            No hay productos registrados.
        </div>
    @endforelse
</div>

@endsection