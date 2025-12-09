@extends('dashboard')

@section('content')

<header class="page-header">
    <h2>Inventario de Injertos</h2>
    <button class="btn-primary">+ Registrar Injerto</button>
</header>

<div class="table-box">
    <h3>Listado de Injertos</h3>

    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Tipo</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>Aguacate Hass</td>
                    <td>Exótico</td>
                    <td>$150</td>
                    <td>120</td>
                    <td><span class="status-badge success">Disponible</span></td>
                    <td>
                        <button class="btn-small edit">Editar</button>
                        <button class="btn-small danger">Eliminar</button>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Limón Persa</td>
                    <td>Cítrico</td>
                    <td>$80</td>
                    <td>45</td>
                    <td><span class="status-badge warning">Stock Bajo</span></td>
                    <td>
                        <button class="btn-small edit">Editar</button>
                        <button class="btn-small danger">Eliminar</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
