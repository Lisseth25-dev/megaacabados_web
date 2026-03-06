@extends('layouts.app')

@section('title', 'Editar Sucursal')

@section('content')

<h1>Editar Sucursal</h1>

@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('sucursales.update', $sucursal) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nombre:</label>
    <input type="text" name="nombre" value="{{ $sucursal->nombre }}" required>

    <label>Dirección:</label>
    <input type="text" name="direccion" value="{{ $sucursal->direccion }}" required>

    <button type="submit">Actualizar</button>
</form>

<br>

<a href="{{ route('sucursales.index') }}">← Volver</a>

@endsection