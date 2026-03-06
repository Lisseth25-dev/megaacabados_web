@extends('layouts.public')

@section('title','Producto')

@section('content')

<div class="card">

    <h1>{{ $producto->nombre }}</h1>

    <br>

    <img
        src="{{ $producto->imagen ? asset('storage/'.$producto->imagen) : asset('img/productos/default.jpg') }}"
        alt="{{ $producto->nombre }}"
        style="width:100%; max-width:600px; height:350px; object-fit:cover; border-radius:10px; margin-bottom:20px;"
    >

    @if(!empty($producto->descripcion))
        <p style="font-size:16px; color:#555;">
            {{ $producto->descripcion }}
        </p>
    @endif

    <p style="font-size:20px; margin-top:10px;">
        <strong>Precio:</strong>
        $ {{ number_format($producto->precio, 2) }}
    </p>

    <p>
        <strong>Stock disponible:</strong>
        {{ $producto->stock }}
    </p>

    <p>
        <strong>Categoría:</strong>
        {{ optional($producto->categoria)->nombre ?? 'No asignada' }}
    </p>

    <p>
        <strong>Sucursal:</strong>
        {{ optional($producto->sucursal)->nombre ?? 'No asignada' }}
    </p>

    <br>

    <a class="btn" href="{{ route('public.catalogo') }}">
        ← Volver al catálogo
    </a>

</div>

@endsection