@extends('layouts.app')

@section('title', 'Trabaja con Nosotros')

@section('content')
<div class="container">
    <h2>Trabaja con Nosotros</h2>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('postulantes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono">
        </div>

        <div class="mb-3">
            <label>Mensaje</label>
            <textarea name="mensaje"></textarea>
        </div>

        <div class="mb-3">
            <label>Adjuntar CV (PDF)</label>
            <input type="file" name="cv" accept="application/pdf">
        </div>

        <button type="submit">Enviar Postulación</button>
    </form>
</div>
@endsection