@extends('layouts.public')

@section('title','Inicio')

@section('content')

<div class="card">

<h1>Bienvenido a Mega Cerámicas</h1>

<p>
Consulta nuestro catálogo de productos y disponibilidad de stock.
</p>

<br>

<a class="btn" href="{{ route('public.catalogo') }}">
Ver Catálogo
</a>

</div>


<br>


<h2>Productos Destacados</h2>

<div class="grid">

@forelse($destacados as $producto)

<div class="card">

<h3>{{ $producto->nombre }}</h3>

<p>

{{ $producto->descripcion }}

</p>


<p>

Precio:

<strong>

$ {{ number_format($producto->precio,2) }}

</strong>

</p>


<p>

Stock disponible:

<strong>

{{ $producto->stock }}

</strong>

</p>


<a class="btn"
href="{{ route('public.producto.show',$producto->id) }}">

Ver Producto

</a>

</div>


@empty

<div class="card">

No hay productos registrados.

</div>

@endforelse


</div>

@endsection

