<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Expertos en Tecnología' }} :: CeluStore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow py-3"> <!-- Aumentamos py-3 para más altura -->
    <div class="container">
        <a class="navbar-brand fw-bold fs-2" href="{{ url('/') }}">
            <i class="bi bi-phone-vibrate text-primary"></i>
            <span class="text-primary">Celu</span>Store
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link fs-5 px-3 {{ request()->is('/') ? 'active fw-bold' : '' }}" href="{{ url('/') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fs-5 px-3 {{ request()->is('celulares*') ? 'active fw-bold' : '' }}" href="{{ url('/celulares') }}">Catálogo</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    <main class="flex-grow-1 container py-5">
        {{ $slot }}
    </main>

    <footer class="bg-dark text-white pt-5 pb-3 mt-auto">
        <div class="container">
            <div class="row text-center text-md-start">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold text-primary">CeluStore Argentina</h5>
                    <p class="text-white-50">Líderes en venta de smartphones y accesorios con envío a todo el país.</p>
                </div>
                <div class="col-md-4 mb-4 text-center">
                    <h5 class="fw-bold">Enlaces Rápidos</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ url('/') }}" class="text-white-50 text-decoration-none">Inicio</a></li>
                        <li><a href="{{ url('/celulares') }}" class="text-white-50 text-decoration-none">Celulares</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4 text-center text-md-end">
                    <h5 class="fw-bold">Seguinos</h5>
                    <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" class="text-white me-3 fs-4"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" class="text-white me-3 fs-4"><i class="bi bi-instagram"></i></a>
                    <a href="https://web.whatsapp.com/" target="_blank" rel="noopener noreferrer" class="text-white fs-4"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <hr class="bg-secondary">
            <p class="text-center text-white-50 mb-0 small">
                &copy; {{ date('Y') }} CeluStore - Todos los derechos reservados. Diseñado por Zuniga Victorio Jordy Fabian .
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
