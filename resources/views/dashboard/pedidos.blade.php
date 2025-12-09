@extends('dashboard')

@section('content')

<header class="page-header">
    <h2>Pedidos y Envíos</h2>
</header>

<div class="table-box">
    <h3>Pedidos Registrados</h3>

    <div class="table-scroll">
        <table class="data-table">
       <thead>
    <tr>
        <th>Pedido #</th>
        <th>Cliente</th>
        <th>Fecha</th>
        <th>Artículo</th>
          <th>Precio</th>
        <th>Cantidad</th>
        <th>Total</th>
        <th>Estado</th>
        <th>Acciones</th>
    </tr>
</thead>

<tbody>
@forelse ($clientes as $p)
   @php
        // Buscar el injerto del pedido
        // Si existe, obtener precio. Si no existe, precio = 0
        $precio = $p['precio'] ?? 0;

        // Calcular total
        $total = $precio * $p['cantidad'];
    @endphp
    <tr>
        <!-- Pedido -->
        <td>#{{ $p['idpedidos'] }}</td>

        <!-- Cliente (solo el ID, si quieres el nombre necesito la lista de clientes) -->
        <td>{{ $p['cliente'] }}</td>

        <!-- Fecha -->
        <td>{{ \Carbon\Carbon::parse($p['fecha'])->format('d/m/Y H:i') }}</td>

        <!-- Injerto / Artículo -->
        <td>
            {{ $p['injerto'] }}
        </td>
      <td>
            {{ $p['precio'] }}
        </td>
        <!-- Cantidad -->
        <td>{{ $p['cantidad'] }}</td>

        <!-- Total (si no hay precio, muestro N/A) -->
    <td>${{ number_format($total, 2) }}</td>

        <!-- Estado -->
        <td>
            <span class="status-badge 
                @if($p['estado_pedido'] == 'pendiente') warning 
                @elseif($p['estado_pedido'] == 'enviado') success
                @else secondary @endif
            ">
                {{ ucfirst($p['estado_pedido']) }}
            </span>
        </td>

        <!-- Acciones -->
        <td>
            <button class="btn-small">Ver</button>
            <button class="btn-small edit">Actualizar</button>
        </td>
    </tr>

@empty
    <tr>
        <td colspan="8" class="text-center py-3">
            No hay pedidos registrados.
        </td>
    </tr>
@endforelse
</tbody>

        </table>
    </div>
</div>

@endsection
