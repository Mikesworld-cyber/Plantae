<aside class="sidebar">
    <div class="logo">Plantae</div>

    <nav class="main-nav">
        <ul>
            <li><a href="{{ route('dashboard') }}">Resumen</a></li>
            <li><a href="{{ route('contratos.index', ['request' => 'injertos']) }}">Inventario de Injertos</a></li>
            <li><a href="{{ route('contratos.index', ['request' => 'pedidos']) }}">Pedidos</a></li>
            <li><a href="{{ route('contratos.index', ['request' => 'clientes']) }}">Clientes</a></li>
<li class="logout-item">
    <a href="#" id="btnLogout">Salir</a>
</li>

        </ul>
    </nav>
</aside>
