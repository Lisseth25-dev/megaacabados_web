@extends('layouts.app')

@section('title', 'Nuevo Producto')

@section('content')

<h1>Nuevo Producto</h1>

@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Descripción:</label>
    <input type="text" name="descripcion">

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" min="0" required>

    <label>Stock:</label>
    <input type="number" name="stock" min="0" required>

    <label>Categoría:</label>
    <select name="categoria_id" required>
        <option value="">Seleccione</option>
        @foreach($categorias as $categoria)
            <option value="{{ $categoria->id }}">
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>

    <label>Sucursal:</label>
    <select name="sucursal_id" required>
        <option value="">Seleccione</option>
        @foreach($sucursales as $sucursal)
            <option value="{{ $sucursal->id }}">
                {{ $sucursal->nombre }}
            </option>
        @endforeach
    </select>

    <label>Imagen del Producto:</label>
    <input type="file" name="imagen" accept="image/*">

    <br><br>

    <button type="submit">Guardar</button>
</form>

<br>

<a href="{{ route('productos.index') }}">← Volver</a>

@endsection