@extends('dashboard')

@section('content')
<div class="kpi-grid">

    <!-- Total Clientes -->
    <div class="kpi-card">
        <h4>Clientes Registrados</h4>
        <p class="kpi-value">{{ $clientes[0]['totalClientes'] }}</p>
        <span class="kpi-trend neutral">Usuarios activos</span>
    </div>

    <!-- Total Injertos -->
    <div class="kpi-card">
        <h4>Total de Injertos</h4>
        <p class="kpi-value">{{ $clientes[0]['totalInjertos'] }}</p>
        <span class="kpi-trend success">Inventario disponible</span>
    </div>

    <!-- Pedidos Totales -->
    <div class="kpi-card">
        <h4>Pedidos Realizados</h4>
        <p class="kpi-value">{{ $clientes[0]['totalPedidos'] }}</p>
        <span class="kpi-trend neutral">Histórico registrado</span>
    </div>

    <!-- Pendientes -->
    <div class="kpi-card">
        <h4>Pedidos Pendientes</h4>
        <p class="kpi-value">{{ $clientes[0]['pedidosPendientes'] }}</p>
        <span class="kpi-trend warning">Aún sin entregar</span>
    </div>

    <!-- Entregados -->
    <div class="kpi-card">
        <h4>Pedidos Entregados</h4>
        <p class="kpi-value">{{ $clientes[0]['pedidosEntregados'] }}</p>
        <span class="kpi-trend success">Completados</span>
    </div>

    <!-- Stock Total -->
    <div class="kpi-card">
        <h4>Stock Total</h4>
        <p class="kpi-value">{{ $clientes[0]['stockTotal'] }} ud.</p>
        <span class="kpi-trend neutral">Unidades disponibles</span>
    </div>

    <!-- Ganancia estimada del mes -->
    <div class="kpi-card">
        <h4>Ingresos del Mes</h4>
        <p class="kpi-value">${{ number_format($clientes[0]['ingresoMensual'], 2) }}</p>
        <span class="kpi-trend success">Estimado</span>
    </div>

    <!-- Último pedido -->
 

</div>
@endsection
