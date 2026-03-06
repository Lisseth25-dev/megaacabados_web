@extends('layouts.app')

@section('title', 'Sucursales')

@section('content')

<h1>Listado de Sucursales</h1>

@if(session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('sucursales.create') }}" class="btn btn-create">
    + Nueva Sucursal
</a>

<br><br>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($sucursales as $sucursal)
            <tr>
                <td>{{ $sucursal->id }}</td>
                <td>{{ $sucursal->nombre }}</td>
                <td>{{ $sucursal->direccion }}</td>
                <td>{{ $sucursal->telefono }}</td>
                <td>
                    <div class="actions">

                        <a href="{{ route('sucursales.edit', $sucursal) }}" class="btn btn-edit">
                            ✏ Editar
                        </a>

                        <form action="{{ route('sucursales.destroy', $sucursal) }}" method="POST">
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
                <td colspan="5">No hay sucursales registradas</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection