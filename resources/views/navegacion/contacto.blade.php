<!doctype html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description"
          content="Contacta con IBHunters Executive Search">

    <meta name="author"
          content="IBHunters - Corporación IBCorp">

    <title>Contacto | IBHunters - Executive Search</title>

    <!-- =========================================================
         BOOTSTRAP
         ========================================================= -->

    <link
        rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    >

    <!-- =========================================================
         FONT AWESOME
         ========================================================= -->

    <link
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
        rel="stylesheet"
    >

    <!-- =========================================================
         ESTILOS GENERALES
         ========================================================= -->

    <link
        href="{{ asset('css/Nosotros/estilos.css') }}"
        rel="stylesheet"
    >

    <!-- =========================================================
         AOS
         ========================================================= -->

    

    <!-- =========================================================
         ESTILOS ESPECÍFICOS DE CONTACTO
         ========================================================= -->

    

    <!-- Efectos hover automáticos en móvil/táctil -->
    
    <!-- Header y footer compartidos -->
    <link href="{{ asset('css/sitio-comun.css') }}"
          rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/engineering-system.css') }}" rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body id="contacto-page">

    <!-- =========================================================
         HEADER / NAVEGACIÓN
         ========================================================= -->

    <!-- =========================================================
         HEADER NORMAL — ESCRITORIO Y CELULAR VERTICAL
         ========================================================= -->

    <div class="contacto-header-wrapper" id="contactoHeaderWrapper">
        @include('partials.header', ['active' => 'contacto'])
    </div>

    <!-- =========================================================
         MENÚ FLOTANTE — SOLO CELULAR HORIZONTAL
         =========================================================

         La burbuja es arrastrable y abre el menú de navegación.
         En escritorio y celular vertical permanece oculto.
         ========================================================= -->

    <div class="floating-nav" id="floatingNav">

        <button
            type="button"
            class="floating-nav-bubble"
            id="floatingNavToggle"
            aria-label="Abrir menú de navegación"
            aria-expanded="false"
            aria-controls="floatingNavMenu"
        >
            <span class="floating-nav-bubble-icon">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </span>

            <span
                class="floating-nav-bubble-pulse"
                aria-hidden="true"
            ></span>
        </button>

        <div
            class="floating-nav-menu"
            id="floatingNavMenu"
            aria-hidden="true"
        >

            <div class="floating-nav-menu-head">

                <div>
                    <small>NAVEGACIÓN</small>
                    <strong>IBHunters</strong>
                </div>

                <button
                    type="button"
                    class="floating-nav-close"
                    id="floatingNavClose"
                    aria-label="Cerrar menú"
                >
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>

            </div>

            <nav
                class="floating-nav-links"
                aria-label="Navegación principal"
            >

                <a href="{{ route('home') }}">
                    <i class="fas fa-home" aria-hidden="true"></i>
                    <span>Inicio</span>
                </a>

                <a href="{{ route('nosotros') }}">
                    <i class="fas fa-building" aria-hidden="true"></i>
                    <span>Nosotros</span>
                </a>

                <a href="{{ route('servicios') }}">
                    <i class="fas fa-layer-group" aria-hidden="true"></i>
                    <span>Servicios</span>
                </a>

                <a href="{{ route('metodologia') }}">
                    <i class="fas fa-route" aria-hidden="true"></i>
                    <span>Metodología</span>
                </a>

                <a href="{{ route('diferencia') }}">
                    <i class="fas fa-chart-line" aria-hidden="true"></i>
                    <span>Diferencia</span>
                </a>

                <a
                    href="{{ route('contacto') }}"
                    class="active"
                    aria-current="page"
                >
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                    <span>Contacto</span>
                </a>

            </nav>

            <div class="floating-nav-menu-footer">
                <i class="fas fa-arrows-alt" aria-hidden="true"></i>
                Puedes mover la burbuja
            </div>

        </div>
    </div>

    <!-- =========================================================
         CONTENIDO PRINCIPAL
         ========================================================= -->

    <main>

        <section
            class="contact-section"
            id="contacto"
        >

            <div class="container contact-content">

                <!-- =================================================
                     ENCABEZADO
                     ================================================= -->

                <div
                    class="text-center mb-5"
                >

                    <span class="badge-custom-tag">

                        <i class="fas fa-headset mr-1"></i>

                        ATENCIÓN EJECUTIVA Y CORPORATIVA

                    </span>

                    <h1 class="contact-title">

                        CANALES DE

                        <span>
                            CONTACTO
                        </span>

                    </h1>

                    <div class="divider-accent"></div>

                    <p class="contact-subtitle">

                        Inicia un proceso de selección especializado
                        o agenda una asesoría exclusiva con nuestro equipo.

                    </p>

                </div>

                <!-- =================================================
                     MENSAJE DE ÉXITO
                     ================================================= -->

                @if(session('alert'))

                    <div
                        class="alert alert-success alert-custom"
                        role="alert"
                    >

                        <i class="fas fa-check-circle mr-2"></i>

                        {{ session('alert') }}

                    </div>

                @endif

                @if(session('success'))

                    <div
                        class="alert alert-success alert-custom"
                        role="alert"
                    >

                        <i class="fas fa-check-circle mr-2"></i>

                        {{ session('success') }}

                    </div>

                @endif

                <!-- =================================================
                     MENSAJE DE ERROR
                     ================================================= -->

                @if(session('error'))

                    <div
                        class="alert alert-danger alert-custom"
                        role="alert"
                    >

                        <i class="fas fa-exclamation-circle mr-2"></i>

                        {{ session('error') }}

                    </div>

                @endif

                <!-- =================================================
                     ERRORES DE VALIDACIÓN
                     ================================================= -->

                @if($errors->any())

                    <div
                        class="alert alert-danger alert-custom"
                        role="alert"
                    >

                        <strong>

                            <i class="fas fa-exclamation-triangle mr-1"></i>

                            Revisa los siguientes campos:

                        </strong>

                        <ul class="mb-0 mt-2">

                            @foreach($errors->all() as $error)

                                <li>

                                    {{ $error }}

                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <!-- =================================================
                     TARJETA PRINCIPAL
                     ================================================= -->

                <div class="row justify-content-center">

                    <div class="col-lg-11">

                        <div
                            class="contact-container-card p-4 p-md-5"
                        >

                            <div class="row contact-layout">

                                <!-- =================================
                                     INFORMACIÓN INSTITUCIONAL
                                     ================================= -->

                                <div
                                    class="col-lg-4 mb-4 mb-lg-0 pr-lg-4 border-right-custom d-flex flex-column justify-content-between contact-info-panel"
                                >

                                    <div class="contact-info-intro">

                                        <span class="contact-info-kicker">ASESORÍA EJECUTIVA</span>

                                        <h2 class="info-title">

                                            Hablemos de tu próximo
                                            talento clave

                                        </h2>

                                        <div class="small-divider"></div>

                                        <p class="info-description mb-4">

                                            Brindamos soluciones de
                                            Executive Search y headhunting
                                            con un riguroso estándar de
                                            confidencialidad para
                                            organizaciones líderes.

                                        </p>

                                        <span class="corporate-badge">
                                            <i class="fas fa-building mr-1" aria-hidden="true"></i>
                                            Corporación IBCorp
                                        </span>

                                    </div>

                                    <div class="contact-info-details">

                                        <!-- CORREO -->

                                        <div class="info-box-contact">

                                            <div class="icon-square">

                                                <i class="fas fa-envelope"></i>

                                            </div>

                                            <div>

                                                <span class="info-label">

                                                    Correo Corporativo

                                                </span>

                                                <span class="info-value">

                                                    contacto@ibhunters.com

                                                </span>

                                            </div>

                                        </div>

                                        <!-- SEGURIDAD -->

                                        <div class="info-box-contact">

                                            <div class="icon-square">

                                                <i class="fas fa-shield-alt"></i>

                                            </div>

                                            <div>

                                                <span class="info-label">

                                                    Seguridad y Datos

                                                </span>

                                                <span class="info-value">

                                                    Confidencialidad Absoluta

                                                </span>

                                            </div>

                                        </div>

                                        <!-- HORARIO -->

                                        <div class="info-box-contact">

                                            <div class="icon-square">

                                                <i class="fas fa-clock"></i>

                                            </div>

                                            <div>

                                                <span class="info-label">

                                                    Horario de Atención

                                                </span>

                                                <span class="info-value">

                                                    Lun - Vie: 9:00 AM - 6:00 PM

                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                                <!-- =================================
                                     FORMULARIO
                                     ================================= -->

                                <div
                                    class="col-lg-8 pl-lg-4 contact-form-panel"
                                >

                                    <h2 class="form-title">

                                        Envíanos tu requerimiento

                                    </h2>

                                    <p class="form-description">

                                        Completa el formulario y nuestro
                                        equipo se pondrá en contacto contigo
                                        para conocer tus necesidades.

                                    </p>

                                    <!-- =================================================
                                         FORMULARIO LARAVEL
                                         ================================================= -->

                                    <form
                                        id="contact-form"
                                        action="{{ route('contact') }}"
                                        method="POST"
                                    >

                                        @csrf

                                        <div class="contact-form-section-title">
                                            <span>01</span>
                                            <h3>Datos de la empresa y contacto</h3>
                                        </div>

                                        <!-- =================================================
                                             NOMBRE + CORREO
                                             ================================================= -->

                                        <div class="form-row">

                                            <div
                                                class="form-group col-md-6 mb-3"
                                            >

                                                <label
                                                    for="nombape"
                                                    class="form-label-custom"
                                                >

                                                    <i class="fas fa-user"></i>

                                                    Nombre y apellidos

                                                    <span class="text-danger">
                                                        *
                                                    </span>

                                                </label>

                                                <input
                                                    type="text"
                                                    id="nombape"
                                                    name="nombape"
                                                    class="form-control form-control-light @error('nombape') is-invalid @enderror"
                                                    value="{{ old('nombape') }}"
                                                    placeholder="Ej. Juan Pérez"
                                                    required
                                                >

                                                @error('nombape')

                                                    <div class="invalid-feedback">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                            <div
                                                class="form-group col-md-6 mb-3"
                                            >

                                                <label
                                                    for="email"
                                                    class="form-label-custom"
                                                >

                                                    <i class="fas fa-at"></i>

                                                    Correo electrónico

                                                    <span class="text-danger">
                                                        *
                                                    </span>

                                                </label>

                                                <input
                                                    type="email"
                                                    id="email"
                                                    name="email"
                                                    class="form-control form-control-light @error('email') is-invalid @enderror"
                                                    value="{{ old('email') }}"
                                                    placeholder="correo@empresa.com"
                                                    required
                                                >

                                                @error('email')

                                                    <div class="invalid-feedback">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                        </div>

                                        <!-- =================================================
                                             EMPRESA + RUC
                                             ================================================= -->

                                        <div class="form-row">

                                            <div
                                                class="form-group col-md-6 mb-3"
                                            >

                                                <label
                                                    for="empresa"
                                                    class="form-label-custom"
                                                >

                                                    <i class="fas fa-briefcase"></i>

                                                    Empresa

                                                    <span class="text-danger">
                                                        *
                                                    </span>

                                                </label>

                                                <input
                                                    type="text"
                                                    id="empresa"
                                                    name="empresa"
                                                    class="form-control form-control-light @error('empresa') is-invalid @enderror"
                                                    value="{{ old('empresa') }}"
                                                    placeholder="Nombre de tu empresa"
                                                    required
                                                >

                                                @error('empresa')

                                                    <div class="invalid-feedback">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                            <div
                                                class="form-group col-md-6 mb-3"
                                            >

                                                <label
                                                    for="ruc"
                                                    class="form-label-custom"
                                                >

                                                    <i class="fas fa-file-invoice"></i>

                                                    RUC de la Empresa

                                                    <span class="text-danger">
                                                        *
                                                    </span>

                                                </label>

                                                <input
                                                    type="text"
                                                    id="ruc"
                                                    name="ruc"
                                                    class="form-control form-control-light @error('ruc') is-invalid @enderror"
                                                    value="{{ old('ruc') }}"
                                                    placeholder="Ej. 20123456789"
                                                    maxlength="11"
                                                    required
                                                >

                                                @error('ruc')

                                                    <div class="invalid-feedback">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                        </div>

                                        <!-- =================================================
                                             TELÉFONO FIJO + CELULAR
                                             ================================================= -->

                                        <div class="form-row">

                                            <div
                                                class="form-group col-md-6 mb-3"
                                            >

                                                <label
                                                    for="tlfFijo"
                                                    class="form-label-custom"
                                                >

                                                    <i class="fas fa-phone"></i>

                                                    Teléfono fijo

                                                    <span class="text-danger">
                                                        *
                                                    </span>

                                                </label>

                                                <input
                                                    type="tel"
                                                    id="tlfFijo"
                                                    name="tlfFijo"
                                                    class="form-control form-control-light @error('tlfFijo') is-invalid @enderror"
                                                    value="{{ old('tlfFijo') }}"
                                                    placeholder="Ej. 015551234"
                                                    inputmode="numeric"
                                                    pattern="[0-9]+"
                                                    maxlength="30"
                                                    title="Ingresa solo números."
                                                    required
                                                >

                                                @error('tlfFijo')

                                                    <div class="invalid-feedback">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                            <div
                                                class="form-group col-md-6 mb-3"
                                            >

                                                <label
                                                    for="telefono"
                                                    class="form-label-custom"
                                                >

                                                    <i class="fas fa-mobile-alt"></i>

                                                    Teléfono / Celular

                                                    <span class="text-danger">
                                                        *
                                                    </span>

                                                </label>

                                                <input
                                                    type="tel"
                                                    id="telefono"
                                                    name="telefono"
                                                    class="form-control form-control-light @error('telefono') is-invalid @enderror"
                                                    value="{{ old('telefono') }}"
                                                    placeholder="Ej. 51987654321"
                                                    inputmode="numeric"
                                                    pattern="[0-9]+"
                                                    maxlength="30"
                                                    title="Ingresa solo números."
                                                    required
                                                >

                                                @error('telefono')

                                                    <div class="invalid-feedback">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                        </div>

                                        <!-- =================================================
                                             RUBRO + CARGO
                                             ================================================= -->

                                        <div class="form-row">

                                            <div
                                                class="form-group col-md-6 mb-3"
                                            >

                                                <label
                                                    for="rubro"
                                                    class="form-label-custom"
                                                >

                                                    <i class="fas fa-industry"></i>

                                                    Rubro de la empresa

                                                    <span class="text-danger">
                                                        *
                                                    </span>

                                                </label>

                                                <input
                                                    type="text"
                                                    id="rubro"
                                                    name="rubro"
                                                    class="form-control form-control-light @error('rubro') is-invalid @enderror"
                                                    value="{{ old('rubro') }}"
                                                    placeholder="Ej. Tecnología"
                                                    required
                                                >

                                                @error('rubro')

                                                    <div class="invalid-feedback">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                            <div
                                                class="form-group col-md-6 mb-3"
                                            >

                                                <label
                                                    for="cargo"
                                                    class="form-label-custom"
                                                >

                                                    <i class="fas fa-user-tie"></i>

                                                    Cargo solicitado

                                                    <span class="text-danger">
                                                        *
                                                    </span>

                                                </label>

                                                <input
                                                    type="text"
                                                    id="cargo"
                                                    name="cargo"
                                                    class="form-control form-control-light @error('cargo') is-invalid @enderror"
                                                    value="{{ old('cargo') }}"
                                                    placeholder="Ej. Gerente de Operaciones"
                                                    required
                                                >

                                                @error('cargo')

                                                    <div class="invalid-feedback">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                        </div>

                                        <div class="contact-form-section-title contact-form-section-title-next">
                                            <span>02</span>
                                            <h3>Perfil solicitado</h3>
                                        </div>

                                        <!-- =================================================
                                             CANTIDAD + TIPO DE PUESTO
                                             ================================================= -->

                                        <div class="form-row">

                                            <div
                                                class="form-group col-md-6 mb-3"
                                            >

                                                <label
                                                    for="cntPuestos"
                                                    class="form-label-custom"
                                                >

                                                    <i class="fas fa-users"></i>

                                                    Cantidad de puestos

                                                    <span class="text-danger">
                                                        *
                                                    </span>

                                                </label>

                                                <input
                                                    type="number"
                                                    id="cntPuestos"
                                                    name="cntPuestos"
                                                    class="form-control form-control-light @error('cntPuestos') is-invalid @enderror"
                                                    value="{{ old('cntPuestos') }}"
                                                    placeholder="Ej. 2"
                                                    min="1"
                                                    required
                                                >

                                                @error('cntPuestos')

                                                    <div class="invalid-feedback">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                            <div
                                                class="form-group col-md-6 mb-3"
                                            >

                                                <label
                                                    for="tipoPuesto"
                                                    class="form-label-custom"
                                                >

                                                    <i class="fas fa-sitemap"></i>

                                                    Tipo de puesto

                                                    <span class="text-danger">
                                                        *
                                                    </span>

                                                </label>

                                                <select
                                                    id="tipoPuesto"
                                                    name="tipoPuesto"
                                                    class="form-control form-control-light @error('tipoPuesto') is-invalid @enderror"
                                                    required
                                                >

                                                    <option
                                                        value=""
                                                        disabled
                                                        {{ old('tipoPuesto') ? '' : 'selected' }}
                                                    >
                                                        Selecciona una opción
                                                    </option>

                                                    <option
                                                        value="Gerencial"
                                                        {{ old('tipoPuesto') == 'Gerencial' ? 'selected' : '' }}
                                                    >
                                                        Gerencial
                                                    </option>

                                                    <option
                                                        value="Jefatura"
                                                        {{ old('tipoPuesto') == 'Jefatura' ? 'selected' : '' }}
                                                    >
                                                        Jefatura
                                                    </option>

                                                    <option
                                                        value="Especialista"
                                                        {{ old('tipoPuesto') == 'Especialista' ? 'selected' : '' }}
                                                    >
                                                        Especialista
                                                    </option>

                                                    <option
                                                        value="Técnico"
                                                        {{ old('tipoPuesto') == 'Técnico' ? 'selected' : '' }}
                                                    >
                                                        Técnico
                                                    </option>

                                                    <option
                                                        value="Otro"
                                                        {{ old('tipoPuesto') == 'Otro' ? 'selected' : '' }}
                                                    >
                                                        Otro
                                                    </option>

                                                </select>

                                                @error('tipoPuesto')

                                                    <div class="invalid-feedback">

                                                        {{ $message }}

                                                    </div>

                                                @enderror

                                            </div>

                                        </div>

                                        <!-- =================================================
                                             MENSAJE
                                             ================================================= -->

                                        <div class="form-group mb-3">

                                            <label
                                                for="mensaje"
                                                class="form-label-custom"
                                            >

                                                <i class="fas fa-comment-alt"></i>

                                                Mensaje o requerimiento

                                                <span class="text-danger">
                                                    *
                                                </span>

                                            </label>

                                            <textarea
                                                id="mensaje"
                                                name="mensaje"
                                                class="form-control form-control-light @error('mensaje') is-invalid @enderror"
                                                rows="4"
                                                placeholder="Cuéntanos los detalles o expectativas del servicio..."
                                                required
                                            >{{ old('mensaje') }}</textarea>

                                            @error('mensaje')

                                                <div class="invalid-feedback">

                                                    {{ $message }}

                                                </div>

                                            @enderror

                                        </div>

                                        <!-- =================================================
                                             TÉRMINOS
                                             ================================================= -->

                                        <div
                                            class="form-group form-check mb-4"
                                        >

                                            <input
                                                type="checkbox"
                                                class="form-check-input"
                                                id="terminos"
                                                name="terminos"
                                                value="1"
                                                {{ old('terminos') ? 'checked' : '' }}
                                                required
                                            >

                                            <label
                                                class="form-check-label custom-check"
                                                for="terminos"
                                            >

                                                He leído y acepto la política
                                                de protección y tratamiento
                                                de datos personales de
                                                IBHunters.

                                            </label>

                                        </div>

                                        <!-- =================================================
                                             BOTÓN
                                             ================================================= -->

                                        <div class="text-center">

                                            <button
                                                type="submit"
                                                class="btn btn-submit-custom btn-lg px-5"
                                            >

                                                <i class="fas fa-paper-plane mr-2"></i>

                                                ENVIAR REQUERIMIENTO

                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

    @include('partials.chatbot') 

    <!-- =========================================================
         FOOTER
         ========================================================= -->

    @include('partials.footer')

    <!-- =========================================================
         JQUERY
         ========================================================= -->

    

    <!-- =========================================================
         JAVASCRIPT — MENÚ FLOTANTE RESPONSIVE
         ========================================================= -->

    <script>
        const contactForm = document.getElementById('contact-form');

        if (contactForm) {
            let validationAlertOpen = false;

            contactForm.addEventListener('invalid', function (event) {
                event.preventDefault();

                if (validationAlertOpen) {
                    return;
                }

                validationAlertOpen = true;

                const field = event.target;
                const label = Array.from(contactForm.querySelectorAll('label'))
                    .find(function (item) {
                        return item.htmlFor === field.id;
                    });
                const fieldName = label
                    ? label.textContent.replace(/\s+/g, ' ').trim().replace(/\s*\*\s*$/, '')
                    : 'Este campo';

                let message;

                if (field.validity.valueMissing) {
                    message = fieldName + ' es obligatorio.';
                } else if (field.validity.typeMismatch) {
                    message = 'Ingresa un correo electrónico válido.';
                } else if (field.validity.patternMismatch) {
                    message = fieldName + ' solo debe contener números.';
                } else {
                    message = field.validationMessage;
                }

                window.alert(message);
                field.focus();
                window.setTimeout(function () {
                    validationAlertOpen = false;
                }, 0);
            }, true);
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const floatingNav = document.getElementById('floatingNav');
            const floatingNavToggle = document.getElementById('floatingNavToggle');
            const floatingNavMenu = document.getElementById('floatingNavMenu');
            const floatingNavClose = document.getElementById('floatingNavClose');

            if (
                !floatingNav ||
                !floatingNavToggle ||
                !floatingNavMenu ||
                !floatingNavClose
            ) {
                return;
            }

            const landscapeQuery = window.matchMedia(
                '(orientation: landscape) and (max-height: 500px) and (max-width: 900px)'
            );

            let isDragging = false;
            let moved = false;
            let pointerId = null;
            let startX = 0;
            let startY = 0;
            let startLeft = 0;
            let startTop = 0;

            function isLandscapeMobile() {
                return landscapeQuery.matches;
            }

            function setMenuState(open) {

                if (!isLandscapeMobile()) {
                    open = false;
                }

                floatingNav.classList.toggle('is-open', open);

                floatingNavToggle.setAttribute(
                    'aria-expanded',
                    open ? 'true' : 'false'
                );

                floatingNavMenu.setAttribute(
                    'aria-hidden',
                    open ? 'false' : 'true'
                );
            }

            function clamp(value, min, max) {
                return Math.min(Math.max(value, min), max);
            }

            function positionMenu() {

                if (!isLandscapeMobile()) {
                    return;
                }

                const bubbleRect =
                    floatingNavToggle.getBoundingClientRect();

                const menuRect =
                    floatingNavMenu.getBoundingClientRect();

                const gap = 12;

                let left = bubbleRect.right + gap;
                let top = bubbleRect.top + (bubbleRect.height / 2);

                if (left + menuRect.width > window.innerWidth - 10) {
                    left = bubbleRect.left - menuRect.width - gap;
                }

                left = clamp(
                    left,
                    10,
                    Math.max(10, window.innerWidth - menuRect.width - 10)
                );

                top = clamp(
                    top,
                    (menuRect.height / 2) + 10,
                    window.innerHeight - (menuRect.height / 2) - 10
                );

                floatingNavMenu.style.left = left + 'px';
                floatingNavMenu.style.top = top + 'px';
            }

            function resetBubblePosition() {

                floatingNavToggle.style.left = '18px';
                floatingNavToggle.style.top = '50%';
                floatingNavToggle.style.right = 'auto';
                floatingNavToggle.style.bottom = 'auto';
                floatingNavToggle.style.marginTop = '0';
                floatingNavToggle.style.transform = 'translateY(-50%)';
            }

            function closeMenu() {
                setMenuState(false);
            }

            floatingNavToggle.addEventListener(
                'pointerdown',
                function (event) {

                    if (!isLandscapeMobile()) {
                        return;
                    }

                    pointerId = event.pointerId;
                    isDragging = true;
                    moved = false;

                    startX = event.clientX;
                    startY = event.clientY;

                    const rect =
                        floatingNavToggle.getBoundingClientRect();

                    startLeft = rect.left;
                    startTop = rect.top;

                    floatingNavToggle.setPointerCapture(pointerId);
                    floatingNavToggle.style.animation = 'none';

                    event.preventDefault();
                }
            );

            floatingNavToggle.addEventListener(
                'pointermove',
                function (event) {

                    if (
                        !isDragging ||
                        event.pointerId !== pointerId ||
                        !isLandscapeMobile()
                    ) {
                        return;
                    }

                    const deltaX = event.clientX - startX;
                    const deltaY = event.clientY - startY;

                    if (
                        Math.abs(deltaX) > 6 ||
                        Math.abs(deltaY) > 6
                    ) {
                        moved = true;
                    }

                    if (!moved) {
                        return;
                    }

                    const size =
                        floatingNavToggle.offsetWidth;

                    const maxLeft =
                        window.innerWidth - size - 8;

                    const maxTop =
                        window.innerHeight - size - 8;

                    const newLeft = clamp(
                        startLeft + deltaX,
                        8,
                        Math.max(8, maxLeft)
                    );

                    const newTop = clamp(
                        startTop + deltaY,
                        8,
                        Math.max(8, maxTop)
                    );

                    floatingNavToggle.style.left =
                        newLeft + 'px';

                    floatingNavToggle.style.top =
                        newTop + 'px';

                    floatingNavToggle.style.right = 'auto';
                    floatingNavToggle.style.bottom = 'auto';
                    floatingNavToggle.style.marginTop = '0';
                    floatingNavToggle.style.transform = 'none';

                    if (floatingNav.classList.contains('is-open')) {
                        positionMenu();
                    }

                    event.preventDefault();
                }
            );

            floatingNavToggle.addEventListener(
                'pointerup',
                function (event) {

                    if (event.pointerId !== pointerId) {
                        return;
                    }

                    isDragging = false;

                    try {
                        floatingNavToggle.releasePointerCapture(pointerId);
                    } catch (error) {
                        // El navegador puede haber liberado la captura.
                    }

                    if (!moved) {
                        setMenuState(
                            !floatingNav.classList.contains('is-open')
                        );

                        requestAnimationFrame(positionMenu);
                    }

                    pointerId = null;
                }
            );

            floatingNavToggle.addEventListener(
                'pointercancel',
                function () {

                    isDragging = false;
                    moved = false;
                    pointerId = null;
                }
            );

            floatingNavClose.addEventListener(
                'click',
                function () {
                    closeMenu();
                }
            );

            document.addEventListener(
                'pointerdown',
                function (event) {

                    if (!floatingNav.classList.contains('is-open')) {
                        return;
                    }

                    if (
                        floatingNavToggle.contains(event.target) ||
                        floatingNavMenu.contains(event.target)
                    ) {
                        return;
                    }

                    closeMenu();
                }
            );

            document.addEventListener(
                'keydown',
                function (event) {

                    if (event.key === 'Escape') {
                        closeMenu();
                    }
                }
            );

            floatingNavMenu
                .querySelectorAll('a')
                .forEach(function (link) {

                    link.addEventListener(
                        'click',
                        function () {
                            closeMenu();
                        }
                    );
                });

            function handleResponsiveChange() {

                if (!isLandscapeMobile()) {
                    closeMenu();
                    resetBubblePosition();
                    floatingNavMenu.style.left = '';
                    floatingNavMenu.style.top = '';
                    floatingNavToggle.style.animation = '';
                    return;
                }

                requestAnimationFrame(function () {

                    if (
                        floatingNavToggle.style.left === '' ||
                        floatingNavToggle.style.left === '18px'
                    ) {
                        resetBubblePosition();
                    }

                    if (floatingNav.classList.contains('is-open')) {
                        positionMenu();
                    }
                });
            }

            window.addEventListener(
                'resize',
                handleResponsiveChange
            );

            window.addEventListener(
                'orientationchange',
                function () {
                    setTimeout(handleResponsiveChange, 80);
                }
            );

            if (typeof landscapeQuery.addEventListener === 'function') {
                landscapeQuery.addEventListener(
                    'change',
                    handleResponsiveChange
                );
            } else if (
                typeof landscapeQuery.addListener === 'function'
            ) {
                landscapeQuery.addListener(
                    handleResponsiveChange
                );
            }

            handleResponsiveChange();
        });
    </script>

    <!-- Efectos hover automáticos en móvil/táctil -->
    
    <script src="{{ asset('js/engineering-motion.js') }}"></script>
</body>

</html>
