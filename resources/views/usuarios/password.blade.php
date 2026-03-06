@extends('layouts.app')

@section('content')
<div class="container">

    <h1>Restablecer contraseña</h1>

    <p>
        Usuario: <strong>{{ $user->name }}</strong> ({{ $user->email }})
    </p>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('usuarios.password.update', $user->id) }}">
        @csrf

        <label>Nueva contraseña</label>
        <input type="password" name="password" required>

        <label>Confirmar contraseña</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Guardar</button>
        <a class="btn btn-delete" href="{{ route('usuarios.index') }}">Cancelar</a>
    </form>

</div>
@endsection