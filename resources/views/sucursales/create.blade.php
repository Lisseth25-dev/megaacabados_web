@extends('layouts.app')

@section('title', 'Nueva Sucursal')

@section('content')

<h1>Nueva Sucursal</h1>

@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('sucursales.store') }}" method="POST">
    @csrf

    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Dirección:</label>
    <input type="text" name="direccion" required>

    <button type="submit">Guardar</button>
</form>

<br>

<a href="{{ route('sucursales.index') }}">← Volver</a>

@endsection