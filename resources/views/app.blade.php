<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Plantae')</title>

    <!-- ESTILOS GLOBALES -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
   <style>/* style.css o app.css de Laravel */
.carousel-img-fixed {
    /* 1. Altura Fija (Ajusta este valor a tu gusto) */
    height: 500px; 
    
    /* 2. Ancho 100% */
    width: 100%;
    
    /* 3. ¡La sentencia clave para las características! */
    object-fit: cover;
}
/* 1. Estilos para el Contenedor Principal (Feature Card) */
.feature-card {
    /* Define un tamaño fijo para el card */
    width: 300px;
    height: 250px;
    
    /* Configura la imagen como fondo */
    background-size: cover; /* Asegura que la imagen cubra todo el card */
    background-position: center center; /* Centra la imagen */
    background-repeat: no-repeat; /* Evita que la imagen se repita */
    
    /* Importante para que el pseudo-elemento (overlay) funcione */
    position: relative; 
    overflow: hidden; /* Oculta cualquier cosa que se salga de los bordes */
    
    /* Añade padding, border-radius, etc. a tu gusto */
    padding: 20px; 
    border-radius: 10px;
}

/* 2. Crear la Capa de Superposición (Overlay) */
.feature-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    
    /* Color de Superposición: Aquí usamos un negro semi-transparente (RGBA) */
    /* El último valor (0.5) controla la opacidad: 0.0 es transparente, 1.0 es sólido. */
    background-color: rgba(0, 0, 0, 0.5); 
    
    /* Asegura que el overlay quede debajo del texto */
    z-index: 1;
}

/* 3. Asegurar que el Contenido de Texto se Lea */
.card-content-overlay {
    /* Mueve el texto por encima del overlay */
    position: relative;
    z-index: 2; 
    
    /* Dale un color que contraste (ej: blanco si el overlay es oscuro) */
    color: white; 
}

/* Asegura que el texto sea visible */
.card-content-overlay h3 {
    color: inherit; /* Hereda el blanco */
    margin-top: 0;
}
.card-content-overlay p {
    color: inherit; /* Hereda el blanco */
}

</style>
    @stack('styles')
</head>

<body>

    {{-- NAVBAR GLOBAL --}}
    <x-navbar />

    
    {{-- CONTENIDO CAMBIANTE --}}
    <main>
        @yield('content')
    </main>

    <!-- MODAL PARA PROCESAR PEDIDO -->
<div class="modal fade" id="modalPedido" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Realizar Pedido</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <form id="formPedido">

          <input type="hidden" id="pedido_id">

          <div class="mb-3">
            <label class="form-label fw-bold">Producto</label>
            <input type="text" id="pedido_nombre" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Precio Unitario</label>
            <input type="text" id="pedido_precio" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Stock Disponible</label>
            <input type="text" id="pedido_stock" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Cantidad a comprar</label>
            <input type="number" id="pedido_cantidad" min="1" class="form-control">
            <small id="mensajeStock" class="text-danger d-none">Cantidad inválida</small>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Total</label>
            <input type="text" id="pedido_total" class="form-control" readonly>
          </div>

        </form>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-success" id="btnConfirmarPedido" disabled>
          Confirmar Pedido
        </button>
      </div>

    </div>
  </div>
</div>


    {{-- FOOTER GLOBAL --}}
    @include('components.footer')






<div class="toast-container position-fixed bottom-0 end-0 p-3">
  <div id="toastSuccess" class="toast bg-success text-white" role="alert">
    <div class="toast-body">
      registro exitoso.
    </div>
  </div>
</div>



    <!-- SCRIPTS GLOBALES -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
 <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/register.js') }}"></script>
        <script src="{{ asset('js/login.js') }}"></script>
    @stack('scripts')
   
</body>
</html>
