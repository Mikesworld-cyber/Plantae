@extends('app')

@section('content')
<div class="container py-5" style="max-width: 450px;">
    <h2 class="mb-4 text-center">Iniciar Sesión</h2>

    <form  method="POST" id="formLogin">
        @csrf

        <div class="mb-3">
            <label>Usuario</label>
            <input type="text" class="form-control" name="login" required>
        </div>

        <div class="mb-3">
            <label>Contraseña</label>
            <input type="password" class="form-control" name="password" required>
        </div>

        <button class="btn btn-success w-100">Entrar</button>
        <a href="{{ route('register') }}" class="secondary-button">Registrarse →</a>
    </form>
</div>
@endsection
