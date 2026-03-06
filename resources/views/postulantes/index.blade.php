@extends('layouts.app')

@section('title', 'Postulantes')

@section('content')

<div class="container">

    <h2>Postulaciones Recibidas</h2>

    <div class="card">
        <table class="table">

            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Mensaje</th>
                    <th>CV</th>
                </tr>
            </thead>

            <tbody>

                @forelse($postulantes as $p)

                <tr>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->telefono }}</td>
                    <td>{{ $p->mensaje }}</td>

                    <td>

                        @if($p->cv)

                        <a href="{{ asset('storage/'.$p->cv) }}"
                           target="_blank"
                           class="btn btn-primary">

                           Ver CV

                        </a>

                        @else

                        Sin CV

                        @endif

                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="5">No hay postulaciones registradas.</td>
                </tr>

                @endforelse

            </tbody>

        </table>
    </div>

</div>

@endsection