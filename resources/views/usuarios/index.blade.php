@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Usuarios</h1>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>

        @foreach($usuarios as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td class="actions">
                    <a class="btn btn-edit" href="{{ route('usuarios.password.edit', $u->id) }}">
                        Reset Password
                    </a>
                </td>
            </tr>
        @endforeach

        </tbody>
    </table>

</div>
@endsection