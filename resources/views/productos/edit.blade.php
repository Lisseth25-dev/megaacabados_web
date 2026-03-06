@extends('layouts.app')

@section('title','Editar Producto')

@section('content')

<h1>Editar Producto</h1>

@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('productos.update',$producto) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ $producto->nombre }}" required>

    <label>Descripción:</label>
    <input type="text" name="descripcion" value="{{ $producto->descripcion }}">

    <label>Precio:</label>
    <input type="number" step="0.01" name="precio" value="{{ $producto->precio }}" required>

    <label>Stock:</label>
    <input type="number" name="stock" value="{{ $producto->stock }}" required>

    <label>Categoría:</label>
    <select name="categoria_id" required>
        @foreach($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                {{ $producto->categoria_id == $categoria->id ? 'selected' : '' }}>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>

    <label>Sucursal:</label>
    <select name="sucursal_id" required>
        @foreach($sucursales as $sucursal)
            <option value="{{ $sucursal->id }}"
                {{ $producto->sucursal_id == $sucursal->id ? 'selected' : '' }}>
                {{ $sucursal->nombre }}
            </option>
        @endforeach
    </select>

    <br><br>

    <label>Imagen actual:</label><br>

    @if($producto->imagen)
        <img src="{{ asset('storage/'.$producto->imagen) }}"
             style="width:200px;height:150px;object-fit:cover;border-radius:8px;">
    @else
        <img src="{{ asset('img/productos/default.jpg') }}"
             style="width:200px;height:150px;object-fit:cover;border-radius:8px;">
    @endif

    <br><br>

    <label>Cambiar Imagen:</label>
    <input type="file" name="imagen" accept="image/*">

    <br><br>

    <button type="submit">Actualizar</button>

</form>

<br>

<a href="{{ route('productos.index') }}">← Volver</a>

@endsection