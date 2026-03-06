@extends('layouts.public')

@section('title','Sucursales')

@section('content')

<div class="card">
    <h1>Sucursales</h1>
    <p>Encuentra nuestras sucursales disponibles.</p>
</div>

<br>

<div class="grid">

@forelse($sucursales as $s)
    <div class="card">
        <h3>{{ $s->nombre }}</h3>

        @if(!empty($s->direccion))
            <p><strong>Dirección:</strong> {{ $s->direccion }}</p>
        @endif

        @if(!empty($s->telefono))
            <p><strong>Teléfono:</strong> {{ $s->telefono }}</p>
        @endif

        @if(!empty($s->ciudad))
            <p><strong>Ciudad:</strong> {{ $s->ciudad }}</p>
        @endif
    </div>
@empty
    <div class="card">
        No hay sucursales registradas.
    </div>
@endforelse

</div>

@endsection
