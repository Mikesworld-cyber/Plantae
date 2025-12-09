@extends('app')

@section('content')
<div class="container py-5" style="max-width: 500px;">
    <h2 class="mb-4 text-center">Crear Cuenta</h2>

    <form  method="POST" id="formRegistro">
        @csrf

        <!-- Usuario -->
        <div class="mb-3">
            <label for="username">Usuario</label>
            <input type="text" class="form-control" id="username" name="username" required>
        </div>

        <!-- Nombre Completo -->
        <div class="mb-3">
            <label for="nombrecompleto">Nombre Completo</label>
            <input type="text" class="form-control" id="nombrecompleto" name="nombrecompleto" required>
        </div>

        <!-- Correo -->
        <div class="mb-3">
            <label for="correo">Correo Electrónico</label>
            <input type="email" class="form-control" id="correo" name="correo">
        </div>

        <!-- Teléfono -->
        <div class="mb-3">
            <label for="telefono">Teléfono</label>
            <input type="text" class="form-control" id="telefono" name="telefono">
        </div>

        <!-- Contraseña -->
        <div class="mb-3">
            <label for="password">Contraseña</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>

        <!-- Botón -->
        <button class="btn btn-success w-100">Registrarme</button>
    </form>
</div>
@endsection
