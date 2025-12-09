@extends('components.navbar')
@extends('app')
@section('content')

<section class="catalogo-section container py-5">

    <h1 class="text-center mb-3">Catálogo Completo de Injertos</h1>
    <p class="text-center text-muted mb-4">
        Consulta todas nuestras variedades disponibles.
    </p>

    <div class="row g-4">
        @forelse ($todos as $injerto)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="catalogo-card p-2 shadow-sm rounded">
                    <img src="{{ $injerto['urlimagen'] }}" class="catalogo-img" alt="Imagen del injerto">

                    <h5 class="mt-2">{{ $injerto['nombre'] }}</h5>
                    <p class="small text-muted">{{ $injerto['detalles'] }}</p>

                    <div class="fw-bold text-success mb-2">
                        ${{ $injerto['precio'] }} MXN
                    </div>

                    
                    <a href="#" 
               class="btn btn-gradient w-100 fw-bold py-3 rounded-3 shadow-sm contratar-btn"
               data-injerto-id="{{ $injerto['id'] }}"
               data-injerto-stock="{{ $injerto['stock'] }}"
               data-injerto-precio="{{ $injerto['precio'] }}"
               data-injerto-nombre="{{ $injerto['nombre'] }}"
         
>
                <i class="bi bi-lightning-charge me-2"></i>HACER PEDIDO

            </a>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">No se encontraron injertos disponibles.</p>
        @endforelse
    </div>

</section>

@endsection
