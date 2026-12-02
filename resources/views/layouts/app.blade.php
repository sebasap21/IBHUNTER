<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IBHunter - Corporación IBCorp</title>
    
    <!-- Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-59801623-1"></script>
    <script>
      window.dataLayer = window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'UA-59801623-1');
    </script>

    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.1/css/all.min.css">
    <!-- AOS (Animate on Scroll) -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <!-- Tus hojas de estilo en public/css/ -->
    <link rel="stylesheet" href="{{ asset('css/ibcorpstyle.css') }}">
    <style>
        /* Logo del navbar: grande pero sin agrandar el header */
        header.sticky-top .navbar { padding-top: .35rem; padding-bottom: .35rem; }
        .navbar-brand.logo-brand { padding: 0; margin-right: 1.5rem; }
        .navbar-brand.logo-brand img {
            height: 62px;
            width: auto;
            display: block;
        }
        @media (max-width: 991.98px) {
            .navbar-brand.logo-brand img { height: 46px; }
        }
    </style>
</head>
<body>

    <!-- ==================== HEADER / NAV ==================== -->
    <header class="sticky-top bg-white shadow-sm">
        <nav class="navbar navbar-expand-lg navbar-light container">
            <a class="navbar-brand logo-brand" href="{{ route('home') }}">
                <img src="{{ asset('img/executivesearch.webp') }}" alt="IBHunter Executive & Specialised Search">
            </a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active font-weight-bold text-primary' : '' }}" href="{{ route('home') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nosotros') ? 'active font-weight-bold text-primary' : '' }}" href="{{ route('nosotros') }}">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('servicios') ? 'active font-weight-bold text-primary' : '' }}" href="{{ route('servicios') }}">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('metodologia') ? 'active font-weight-bold text-primary' : '' }}" href="{{ route('metodologia') }}">Metodología</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('diferencia') ? 'active font-weight-bold text-primary' : '' }}" href="{{ route('diferencia') }}">Diferencia</a>
                    </li>
                    <li class="nav-item ml-lg-2">
                        <a class="btn btn-primary text-uppercase" href="{{ route('contacto') }}">Contacto</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- ==================== CONTENIDO DINÁMICO ==================== -->
    <main>
        @yield('content')
    </main>

    <!-- ==================== MODAL DE INFOGRAFÍA (Global) ==================== -->
    <div class="modal fade" id="modalProcesoExitoso" tabindex="-1" role="dialog" aria-labelledby="modalProcesoExitosoLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold" id="modalProcesoExitosoLabel">Infografía del Proceso - IBHunters</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-content text-center p-3">
                    <img src="{{ asset('img/infografia.jpg') }}" alt="Infografía del proceso" class="img-fluid">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== FOOTER ==================== -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-1 font-weight-bold">IBHunters - Executive Search | Corporación IBCorp</p>
            <small class="text-muted">&copy; {{ date('Y') }} Todos los derechos reservados.</small>
        </div>
    </footer>

    <!-- Bootstrap & jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      AOS.init();
    </script>
    <!-- Script de validación de números para el formulario -->
    <script>
        function SoloNumeros(evt) {
            var charCode = (evt.which) ? evt.which : event.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;
            return true;
        }
    </script>
</body>
</html>