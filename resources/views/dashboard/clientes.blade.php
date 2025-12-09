@extends('dashboard')

@section('content')

<header class="page-header">
    <h2>Clientes</h2>
</header>

<div class="table-box">
    <h3>Lista de Clientes Registrados</h3>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre Completo</th>
                    <th>Correo</th>
                    <th>Usuario</th>
                    <th>Teléfono</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($clientes as $cliente)
                    <tr>
                        <td>{{ $cliente['id'] }}</td>

                        <td>{{ $cliente['nombrecompleto'] }}</td>

                        <td>{{ $cliente['correo'] }}</td>

                        <td>{{ $cliente['username'] }}</td>

                        <td>{{ $cliente['telefono'] }}</td>

                        <td>
                            @if ($cliente['rol'] === 'admin')
                                <span class="status-badge success">Admin</span>
                            @else
                                <span class="status-badge neutral">Cliente</span>
                            @endif
                        </td>

                        <td>
                            <button class="btn-small edit">Editar</button>
                            <button class="btn-small danger">Eliminar</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding: 20px;">
                            No hay clientes registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
