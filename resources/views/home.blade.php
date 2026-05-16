<x-layout>
    <x-slot:title>Inicio</x-slot:title>

    <div class="container py-5 mt-5">
        <div class="py-5 px-4 text-center bg-white border border-light-subtle rounded-5 shadow-sm mb-5">
            <h1 class="display-3 fw-bold mb-3">
                <span class="text-primary">Celu</span>Store Argentina
            </h1>
            <p class="col-md-7 mx-auto fs-5 text-secondary fw-light">
                Tu próximo smartphone está acá. Descubrí nuestro catálogo con garantía oficial y envíos a todo el país.
            </p>
            <div class="d-flex justify-content-center gap-3 mt-4">
                <a class="btn btn-primary btn-lg px-5 rounded-pill shadow-sm fw-bold" href="{{ url('/celulares') }}">Ver Catálogo</a>
            </div>
        </div>
    </div>

    <div class="container mb-5 pb-5">
        <div class="row g-0 text-center align-items-stretch">
            <div class="col-md-4">
                <div class="p-4 border-0">
                    <div class="mb-3">
                        <i class="bi bi-patch-check-fill text-primary opacity-75 fs-1"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Garantía Oficial</h5>
                    <p class="text-secondary small px-lg-4">Todos nuestros equipos cuentan con 12 meses de cobertura del fabricante.</p>
                </div>
            </div>
            <div class="col-md-4 border-start border-end border-light-subtle">
                <div class="p-4 border-0">
                    <div class="mb-3">
                        <i class="bi bi-truck-flatbed text-primary opacity-75 fs-1"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Envíos Rápidos</h5>
                    <p class="text-secondary small px-lg-4">Recibí tu compra en la puerta de tu casa en menos de 48 horas.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 border-0">
                    <div class="mb-3">
                        <i class="bi bi-credit-card-2-back-fill text-primary opacity-75 fs-1"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Financiación</h5>
                    <p class="text-secondary small px-lg-4">Pagá hasta en 12 cuotas fijas con todas las tarjetas de crédito.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5"><hr class="opacity-10"></div>

 <div class="container py-5 mb-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <h2 class="display-6 fw-bold mb-4">Sobre Nosotros</h2>
            <p class="text-secondary">En <strong>CeluStore</strong> somos especialistas en tecnología móvil desde 2021.</p>
            <p class="text-secondary small mb-4">Ubicados en Buenos Aires, trabajamos para ofrecerte los lanzamientos de marcas líderes como Samsung, Apple y Motorola, asegurando siempre el mejor precio del mercado.</p>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="d-flex align-items-center gap-2 small text-secondary fw-medium">
                        <i class="bi bi-check2-circle text-primary fs-5"></i> Atención personalizada
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-center gap-2 small text-secondary fw-medium">
                        <i class="bi bi-check2-circle text-primary fs-5"></i> Servicio técnico oficial
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-center gap-2 small text-secondary fw-medium">
                        <i class="bi bi-check2-circle text-primary fs-5"></i> Puntos de retiro en CABA
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <div class="overflow-hidden rounded-5 shadow-sm border border-light-subtle">
                <img src="{{ asset('img/celustore.jpg') }}"
                     alt="Nuestra tienda CeluStore"
                     class="img-fluid w-100 h-100 object-fit-cover"
                     style="min-height: 350px;">
            </div>
        </div>
    </div>
</div>

    <div class="container pb-5 mb-5">
        <h2 class="display-6 fw-bold text-center mb-5">Opiniones de Clientes</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="p-5 bg-white border border-light-subtle rounded-4 shadow-sm h-100">
                    <div class="text-warning mb-3 small">
                        <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="fst-italic text-secondary mb-4">"Excelente atención, el envío llegó a San Bernardo en menos de lo esperado. El iPhone impecable."</p>
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary rounded-circle" style="width: 30px; height: 30px;"></div>
                        <span class="fw-bold small text-dark">— Julián Pérez</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-5 bg-white border border-light-subtle rounded-4 shadow-sm h-100">
                    <div class="text-warning mb-3 small">
                        <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i> <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="fst-italic text-secondary mb-4">"Muy confiables. Me asesoraron por WhatsApp para elegir el modelo que mejor se adaptaba a mi presupuesto."</p>
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary rounded-circle" style="width: 30px; height: 30px;"></div>
                        <span class="fw-bold small text-dark">— Mariana Victorio</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
