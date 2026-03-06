@extends('layouts.app')

@section('title', 'Nueva Categoría')

@section('content')

<h1><i class="fa-solid fa-folder-plus"></i> Nueva Categoría</h1>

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

<form action="{{ route('categorias.store') }}" method="POST">
    @csrf

    <label>
        <i class="fa-solid fa-tag"></i> Nombre de la categoría
    </label>

    <input type="text"
           name="nombre"
           placeholder="Ej: Cerámicas"
           value="{{ old('nombre') }}"
           required>

    <button type="submit" class="btn btn-create">
        <i class="fa-solid fa-floppy-disk"></i> Guardar Categoría
    </button>

    <a href="{{ route('categorias.index') }}" class="btn btn-edit" style="margin-left:10px;">
        <i class="fa-solid fa-arrow-left"></i> Cancelar
    </a>
</form>

@endsection
