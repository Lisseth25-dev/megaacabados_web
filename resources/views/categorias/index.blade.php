@extends('layouts.app')

@section('title', 'Categorías')

@section('content')

<h1><i class="fa-solid fa-tags"></i> Listado de Categorías</h1>

{{-- Mensaje de éxito --}}
@if(session('success'))
    <div class="success">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

{{-- Botón Nueva Categoría --}}
<a href="{{ route('categorias.create') }}" class="btn btn-create">
    <i class="fa-solid fa-plus"></i> Nueva Categoría
</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th style="width:180px;">Acciones</th>
        </tr>
    </thead>

    <tbody>
        @forelse($categorias as $categoria)
            <tr>
                <td>{{ $categoria->id }}</td>

                <td>
                    <i class="fa-solid fa-folder"></i>
                    {{ $categoria->nombre }}
                </td>

                <td>
                    <div class="actions">

                        <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-edit">
                            <i class="fa-solid fa-pen"></i>
                        </a>

                        <form action="{{ route('categorias.destroy', $categoria) }}"
                              method="POST"
                              onsubmit="return confirm('¿Eliminar esta categoría?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-delete">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>

                    </div>
                </td>
            </tr>

        @empty
            <tr>
                <td colspan="3" style="text-align:center; padding:25px;">
                    <i class="fa-regular fa-face-meh"></i>
                    No hay categorías registradas
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
