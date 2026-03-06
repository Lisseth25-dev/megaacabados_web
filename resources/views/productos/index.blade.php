@extends('layouts.app')

@section('title', 'Productos')

@section('content')

<h1>Listado de Productos</h1>

@if(session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('productos.create') }}" class="btn btn-create">
    + Nuevo Producto
</a>

<br><br>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Categoría</th>
            <th>Sucursal</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>{{ $producto->descripcion }}</td>
                <td>{{ $producto->categoria->nombre ?? '-' }}</td>
                <td>{{ $producto->sucursal->nombre ?? '-' }}</td>
                <td>$ {{ number_format($producto->precio, 2) }}</td>
                <td>{{ $producto->stock }}</td>
                <td>
                    <div class="actions">
                        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-edit">
                            ✏ Editar
                        </a>

                        <form action="{{ route('productos.destroy', $producto) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete">
                                🗑 Eliminar
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">No hay productos registrados</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection