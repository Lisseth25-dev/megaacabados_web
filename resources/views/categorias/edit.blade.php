@extends('layouts.app')

@section('title', 'Editar Categoría')

@section('content')

<h1>
    <i class="fa-solid fa-pen-to-square"></i>
    Editar Categoría
</h1>

{{-- ERRORES --}}
@if ($errors->any())
    <div class="error">
        <i class="fa-solid fa-triangle-exclamation"></i>
        <strong>Se encontraron errores:</strong>

        <ul style="margin-top:10px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('categorias.update', $categoria) }}" method="POST">
    @csrf
    @method('PUT')

    <label>
        <i class="fa-solid fa-tag"></i>
        Nombre de la categoría
    </label>

    <input type="text"
           name="nombre"
           value="{{ old('nombre', $categoria->nombre) }}"
           placeholder="Ej: Cerámicas"
           required>

    <button type="submit" class="btn btn-edit">
        <i class="fa-solid fa-rotate"></i>
        Actualizar Categoría
    </button>

    <a href="{{ route('categorias.index') }}"
       class="btn btn-delete"
       style="margin-left:10px;">
        <i class="fa-solid fa-xmark"></i>
        Cancelar
    </a>
</form>

@endsection
