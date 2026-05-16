<x-layout>
    <div class="container py-5">
        <div class="d-flex align-items-center justify-content-between mb-5 border-bottom pb-3">
            <h1 class="fw-bold m-0">Catálogo de Celulares</h1>
            <span class="text-muted fw-light">{{ count($celulares) }} productos encontrados</span>
        </div>

        <div class="row g-4">
            @foreach($celulares as $celular)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm card-hover overflow-hidden">

                        @if($celular->stock > 0)
                            <span class="position-absolute top-0 start-0 m-3 badge rounded-pill bg-success shadow-sm" style="z-index: 10;">
                                Stock disponible
                            </span>
                        @endif

                        <div class="img-container overflow-hidden" style="height: 280px; background-color: #f8f9fa;">
                            <img src="{{ asset('img/' . $celular->imagen) }}"
                                 class="card-img-top w-100 h-100 object-fit-contain p-3 transition-transform"
                                 alt="{{ $celular->nombre }}">
                        </div>

                        <div class="card-body p-4 d-flex flex-column">
                            <div class="mb-2">
                                <small class="text-uppercase fw-bold text-primary ls-1">{{ $celular->marca }}</small>
                                <h5 class="card-title fw-bold text-dark mb-0 mt-1">{{ $celular->nombre }}</h5>
                            </div>

                            <div class="my-3">
                                <span class="text-dark fs-3 fw-black">${{ number_format($celular->precio, 2, ',', '.') }}</span>
                                <br>
                                <small class="text-muted">o 12 cuotas fijas de ${{ number_format($celular->precio / 12, 2, ',', '.') }}</small>
                            </div>

                            <p class="card-text text-muted small mb-4 flex-grow-1">
                                {{ Str::limit($celular->descripcion, 85) }}
                            </p>

                            <div class="d-grid gap-2">
                                <a href="https://wa.me/542622372506?text={{ urlencode('¡Hola! Me interesa comprar el ' . $celular->marca . ' ' . $celular->nombre . ' que vi en el catálogo por $' . number_format($celular->precio, 2, ',', '.')) }}" 
                                   target="_blank" 
                                   class="btn btn-success fw-bold rounded-pill py-2 shadow-sm">
                                    <i class="bi bi-whatsapp me-2"></i>Comprar
                                </a>
                                <a href="#" class="btn btn-link btn-sm text-decoration-none text-muted fw-semibold">
                                    Ver detalles técnicos
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layout>