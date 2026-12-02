<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Servicios | IBHunters</title>

    <!-- Bootstrap -->
    <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- CSS generales -->
    <link rel="stylesheet" href="{{ asset('css/Nosotros/estilos.css') }}">
    
    <link rel="stylesheet" href="{{ asset('css/sitio-comun.css') }}">

    <!-- CSS de Servicios -->
    <link rel="stylesheet" href="{{ asset('css/Serviciodi/estilo.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/engineering-system.css') }}" rel="stylesheet">
    @vite('resources/css/app.css')
</head>


<body>

    <!-- HEADER -->
    @include('partials.header', ['active' => 'servicios'])

    <main class="sd-services-area">
        <div class="sd-services-container">

            <!-- =====================================================
                 INTRODUCCIÓN
            ====================================================== -->

            <section class="sd-intro">

                <span class="sd-intro-label">
                    NUESTROS SERVICIOS
                </span>

                <h1 class="sd-intro-title">
                    Una marca.
                    <span>Dos servicios diferentes.</span>
                </h1>

                <p class="sd-intro-description">
                    Cada servicio responde a una necesidad, un mercado de talento
                    y una dinámica de decisión distintos.
                </p>

            </section>

            <!-- =====================================================
            SERVICIOS
            ====================================================== -->

            <section class="sd-services-list">

                <!-- =================================================
                SERVICIO 01
                ================================================== -->

                <article class="sd-service-box sd-service-one" id="talento-especializado">

                    <!-- PARTE SUPERIOR -->
                    <div class="sd-service-top">

                        <span class="sd-service-number">
                            01
                        </span>

                        <div class="sd-service-icon">
                            <i class="fas fa-crosshairs"></i>
                        </div>

                    </div>

                    <!-- CONTENIDO -->
                    <div class="sd-service-content">

                        <!-- ETIQUETA -->
                        <span class="sd-service-tag">
                            SERVICIO 01 · IBHUNTER ESPECIALIZADOS
                        </span>

                        <!-- TÍTULO -->
                        <h2 class="sd-service-title">
                            IBHUNTER
                            <br>
                            <span>
                                ESPECIALIZADOS
                            </span>
                        </h2>

                        <!-- SUBTÍTULO -->
                        <h3 class="sd-service-subtitle">
                            Headhunting de posiciones altamente especializadas
                        </h3>

                        <!-- DESCRIPCIÓN -->
                        <p class="sd-service-description">
                            Perfiles técnicos, científicos, comerciales o
                            regulatorios de difícil acceso. Mapeo intensivo,
                            línea variable de reclutadores y validación técnica.
                        </p>

                        <!-- =============================================
                             RESUMEN
                        ============================================== -->

                        <div class="sd-service-summary">

                            <strong>
                                ¿Cómo funciona?
                            </strong>

                            <p>
                                Activamos una búsqueda intensiva, evaluamos los
                                resultados obtenidos y ajustamos el nivel de
                                reclutamiento según la respuesta real del mercado.
                            </p>

                        </div>

                        <!-- =============================================
                            PROCESO
                        ============================================== -->

                        <div class="sd-process">

                            <!-- ETAPA 01 -->
                            <div class="sd-process-item">
                                <span>
                                    01
                                </span>
                                <div>
                                    <strong>
                                        Activación intensiva
                                    </strong>
                                    <small>
                                        Mapeo y reclutamiento en paralelo.
                                    </small>
                                </div>
                            </div>

                            <!-- ETAPA 02 -->
                            <div class="sd-process-item">
                                <span>
                                    02
                                </span>
                                <div>
                                    <strong>
                                        Medición de conversión
                                    </strong>
                                    <small>
                                        Evaluación del contacto, interés y avance.
                                    </small>
                                </div>
                            </div>

                            <!-- ETAPA 03 -->
                            <div class="sd-process-item">
                                <span>
                                    03
                                </span>
                                <div>
                                    <strong>
                                        Foco especializado
                                    </strong>
                                    <small>
                                        Refuerzo de las rutas con mayor respuesta.
                                    </small>
                                </div>
                            </div>

                            <!-- ETAPA 04 -->
                            <div class="sd-process-item">
                                <span>
                                    04
                                </span>
                                <div>
                                    <strong>
                                        Escalamiento dinámico
                                    </strong>
                                    <small>
                                        Ajuste del equipo según los resultados.
                                    </small>
                                </div>
                            </div>

                        </div>

                        <!-- =============================================
                            RESULTADO
                        ============================================== -->

                        <div class="sd-service-result">

                            <i class="fas fa-check-circle"></i>

                            <div>
                                <strong>
                                    Resultado
                                </strong>
                                <span>
                                    Candidatos validados y presentación de
                                    perfiles según el avance de la búsqueda.
                                </span>
                            </div>

                        </div>

                    </div>

                    <!-- LÍNEA DECORATIVA -->
                    <div class="sd-service-line"></div>

                    <!-- NÚMERO DECORATIVO -->
                    <div class="sd-service-background-number">
                        01
                    </div>

                </article>

                <!-- =================================================
                    SERVICIO 02
                ================================================== -->

                <article class="sd-service-box sd-service-two" id="executive-search">

                    <!-- PARTE SUPERIOR -->
                    <div class="sd-service-top">

                        <span class="sd-service-number">
                            02
                        </span>

                        <div class="sd-service-icon">
                            <i class="fas fa-chess-king"></i>
                        </div>

                    </div>

                    <!-- CONTENIDO -->
                    <div class="sd-service-content">

                        <!-- ETIQUETA -->
                        <span class="sd-service-tag">
                            SERVICIO 02 · IBHUNTER EXECUTIVE SEARCH
                        </span>

                        <!-- TÍTULO -->
                        <h2 class="sd-service-title">
                            IBHUNTER
                            <br>
                            <span>
                                EXECUTIVE SEARCH
                            </span>
                        </h2>

                        <!-- SUBTÍTULO -->
                        <h3 class="sd-service-subtitle">
                            Headhunting de jefes, subgerentes y gerentes
                        </h3>

                        <!-- DESCRIPCIÓN -->
                        <p class="sd-service-description">
                            Búsqueda selectiva y confidencial. Atracción de
                            liderazgo, evaluación ejecutiva, referencias y
                            acompañamiento de incorporación.
                        </p>


                        <!-- =============================================
                            RESUMEN
                        ============================================== -->

                        <div class="sd-service-summary">

                            <strong>
                                ¿Cómo funciona?
                            </strong>

                            <p>
                                Combinamos atracción ejecutiva, mapeo dirigido,
                                evaluación de liderazgo y referencias para
                                acompañar al candidato hasta su incorporación.
                            </p>

                        </div>

                        <!-- =============================================
                            PROCESO
                        ============================================== -->

                        <div class="sd-process">

                            <!-- ETAPA 01 -->
                            <div class="sd-process-item">
                                <span>
                                    01
                                </span>
                                <div>
                                    <strong>
                                        Propuesta ejecutiva
                                    </strong>
                                    <small>
                                        Alineamiento del perfil con el mercado laboral.
                                    </small>
                                </div>
                            </div>

                            <!-- ETAPA 02 -->
                            <div class="sd-process-item">
                                <span>
                                    02
                                </span>
                                <div>
                                    <strong>
                                        Recruitment & Headhunting
                                    </strong>
                                    <small>
                                        Red de contactos y mapeo dirigido.
                                    </small>
                                </div>
                            </div>

                            <!-- ETAPA 03 -->
                            <div class="sd-process-item">
                                <span>
                                    03
                                </span>
                                <div>
                                    <strong>
                                        Evaluación ejecutiva
                                    </strong>
                                    <small>
                                        Assessment, liderazgo y referencias.
                                    </small>
                                </div>
                            </div>

                            <!-- ETAPA 04 -->
                            <div class="sd-process-item">
                                <span>
                                    04
                                </span>
                                <div>
                                    <strong>
                                        Incorporación
                                    </strong>
                                    <small>
                                        Acompañamiento y coaching de adaptación.
                                    </small>
                                </div>
                            </div>

                        </div>

                        <!-- =============================================
                            RESULTADO
                        ============================================== -->

                        <div class="sd-service-result">

                            <i class="fas fa-user-check"></i>

                            <div>
                                <strong>
                                    Resultado
                                </strong>
                                <span>
                                    Líderes evaluados y acompañados durante
                                    su incorporación a la posición.
                                </span>
                            </div>

                        </div>

                    </div>

                    <!-- LÍNEA DECORATIVA -->
                    <div class="sd-service-line"></div>

                    <!-- NÚMERO DECORATIVO -->
                    <div class="sd-service-background-number">
                        02
                    </div>

                </article>


            </section>

        </div>   

    </main>

    @include('partials.chatbot') 

    <!-- FOOTER -->
    @include('partials.footer')

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <script src="{{ asset('js/engineering-motion.js') }}"></script>
</body>

</html>
