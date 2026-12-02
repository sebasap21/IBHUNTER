<!doctype html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="IBHunters - Metodología Operativa de 6 Etapas para Executive Search">

    <meta name="author" content="IBHunters - Corporación IBCorp">

    <title>Metodología | IBHunters - Executive Search</title>

    <!-- =========================================================
        BOOTSTRAP 4.3.1
        ========================================================= -->

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

    <!-- =========================================================
        FONT AWESOME
        ========================================================= -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- =========================================================
        ESTILOS GENERALES
        ========================================================= -->

    <link href="{{ asset('css/Nosotros/estilos.css') }}" rel="stylesheet">

    <!-- Header y footer compartidos -->
    <link href="{{ asset('css/sitio-comun.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/engineering-system.css') }}" rel="stylesheet">
    <link href="{{ asset('css/Metodologia/metodologia-ops.css') }}" rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body id="metodologia-page">

    <!-- =========================================================
         HEADER (INTACTO)
         ========================================================= -->

    <!-- HEADER NORMAL — ESCRITORIO Y CELULAR VERTICAL -->
    <div class="metodologia-header-wrapper" id="metodologiaHeaderWrapper">
        @include('partials.header', ['active' => 'metodologia'])
    </div>

    <!-- MENÚ FLOTANTE — SOLO CELULAR HORIZONTAL -->
    <div class="floating-nav" id="floatingNav">
        <button type="button" class="floating-nav-bubble" id="floatingNavToggle" aria-label="Abrir menú de navegación"
            aria-expanded="false" aria-controls="floatingNavMenu">
            <span class="floating-nav-bubble-icon">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </span>
            <span class="floating-nav-bubble-pulse" aria-hidden="true"></span>
        </button>

        <div class="floating-nav-menu" id="floatingNavMenu" aria-hidden="true">
            <div class="floating-nav-menu-head">
                <div><small>NAVEGACIÓN</small><strong>IBHunters</strong></div>
                <button type="button" class="floating-nav-close" id="floatingNavClose" aria-label="Cerrar menú">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="floating-nav-links" aria-label="Navegación principal">
                <a href="{{ route('home') }}"><i class="fas fa-home"></i><span>Inicio</span></a>
                <a href="{{ route('nosotros') }}"><i class="fas fa-building"></i><span>Nosotros</span></a>
                <a href="{{ route('servicios') }}"><i class="fas fa-layer-group"></i><span>Servicios</span></a>
                <a href="{{ route('metodologia') }}" class="active" aria-current="page"><i
                        class="fas fa-route"></i><span>Metodología</span></a>
                <a href="{{ route('diferencia') }}"><i class="fas fa-chart-line"></i><span>Diferencia</span></a>
                <a href="{{ route('contacto') }}"><i class="fas fa-envelope"></i><span>Contacto</span></a>
            </nav>

            <div class="floating-nav-menu-footer">
                <i class="fas fa-arrows-alt"></i> Puedes mover la burbuja
            </div>
        </div>
    </div>

    <!-- =========================================================
        CONTENIDO PRINCIPAL — METODOLOGÍA OPERATIVA IBHUNTER
        ========================================================= -->

    <main>

        <!-- SECCIÓN 1: HERO OPERATIVO & SLAs CLAVE -->
        <section class="met-hero" aria-labelledby="met-hero-title">
            <img src="{{ asset('img/planta de refinados de petroleo.webp') }}"
                 alt=""
                 aria-hidden="true"
                 class="met-hero-bg-img">
            <div class="met-hero-overlay" aria-hidden="true"></div>
            <div class="met-container">
                <div class="met-hero-inner">
                    <div class="met-hero-pill">
                        <span class="met-hero-pill-dot" aria-hidden="true"></span>
                        Metodología Operativa de 6 Etapas
                    </div>

                    <h1 id="met-hero-title" class="met-hero-title">
                        La búsqueda se gestiona como una operación crítica
                    </h1>

                    <p class="met-hero-subtitle">
                        Ejecutamos cada mandato con disciplina de ingeniería, inteligencia directa de mercado y trazabilidad semanal para entregar líderes validados sin improvisación ni demoras.
                    </p>

                    <div class="met-sla-strip" aria-label="Métricas operativas y SLAs clave">
                        <article class="met-sla-item">
                            <div class="met-sla-top">
                                <span class="met-sla-tag">Velocidad</span>
                                <i class="fas fa-stopwatch" aria-hidden="true"></i>
                            </div>
                            <div class="met-sla-value">15–21 días</div>
                            <p class="met-sla-label">Tiempo a Shortlist</p>
                        </article>

                        <article class="met-sla-item">
                            <div class="met-sla-top">
                                <span class="met-sla-tag">Cobertura</span>
                                <i class="fas fa-crosshairs" aria-hidden="true"></i>
                            </div>
                            <div class="met-sla-value">100%</div>
                            <p class="met-sla-label">Target directo de mercado</p>
                        </article>

                        <article class="met-sla-item">
                            <div class="met-sla-top">
                                <span class="met-sla-tag">Comunicación</span>
                                <i class="fas fa-bolt" aria-hidden="true"></i>
                            </div>
                            <div class="met-sla-value">&lt; 24h</div>
                            <p class="met-sla-label">SLA de respuesta ejecutiva</p>
                        </article>

                        <article class="met-sla-item">
                            <div class="met-sla-top">
                                <span class="met-sla-tag">Continuidad</span>
                                <i class="fas fa-shield-alt" aria-hidden="true"></i>
                            </div>
                            <div class="met-sla-value">97.7%</div>
                            <p class="met-sla-label">Retención tras 18 meses</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 2: ARQUITECTURA SECUENCIAL DE LAS 6 ETAPAS -->
        <section class="met-section met-bg-slate" aria-labelledby="met-stages-title">
            <div class="met-container">
                <header class="met-section-head">
                    <span class="met-eyebrow">
                        <i class="fas fa-layer-group" aria-hidden="true"></i>
                        Arquitectura Secuencial
                    </span>
                    <h2 id="met-stages-title" class="met-section-title">
                        Arquitectura secuencial de las 6 etapas
                    </h2>
                    <p class="met-section-lead">
                        Cada fase opera bajo hitos verificables y produce un entregable certificado antes de avanzar a la siguiente etapa del mandato.
                    </p>
                </header>

                <!-- Barra interactiva de selección de etapa -->
                <div class="met-timeline-nav" role="tablist" aria-label="Selector de etapas de metodología">
                    <button type="button" class="met-timeline-btn is-active" data-stage-target="1" role="tab" aria-selected="true">
                        <span class="met-timeline-btn-num">01</span>
                        <span class="met-timeline-btn-text">Entender</span>
                    </button>
                    <button type="button" class="met-timeline-btn" data-stage-target="2" role="tab" aria-selected="false">
                        <span class="met-timeline-btn-num">02</span>
                        <span class="met-timeline-btn-text">Diseñar</span>
                    </button>
                    <button type="button" class="met-timeline-btn" data-stage-target="3" role="tab" aria-selected="false">
                        <span class="met-timeline-btn-num">03</span>
                        <span class="met-timeline-btn-text">Mapear</span>
                    </button>
                    <button type="button" class="met-timeline-btn" data-stage-target="4" role="tab" aria-selected="false">
                        <span class="met-timeline-btn-num">04</span>
                        <span class="met-timeline-btn-text">Contactar</span>
                    </button>
                    <button type="button" class="met-timeline-btn" data-stage-target="5" role="tab" aria-selected="false">
                        <span class="met-timeline-btn-num">05</span>
                        <span class="met-timeline-btn-text">Evaluar</span>
                    </button>
                    <button type="button" class="met-timeline-btn" data-stage-target="6" role="tab" aria-selected="false">
                        <span class="met-timeline-btn-num">06</span>
                        <span class="met-timeline-btn-text">Acompañar</span>
                    </button>
                </div>

                <div class="met-stages-grid">
                    <!-- Etapa 1 -->
                    <article class="met-stage-card is-highlighted" data-stage-card="1">
                        <div>
                            <div class="met-stage-head">
                                <span class="met-step-num">ETAPA 01</span>
                                <span class="met-stage-icon"><i class="fas fa-compass" aria-hidden="true"></i></span>
                            </div>
                            <h3 class="met-stage-title">Entender</h3>
                            <p class="met-stage-subtitle">Inmersión estratégica &amp; matriz de competencias</p>
                            <p class="met-stage-desc">
                                Levantamiento técnico con stakeholders clave para definir objetivos del rol, cultura organizacional, KPIs críticos de éxito y criterios no negociables.
                            </p>
                        </div>
                        <div class="met-deliverable-box">
                            <div class="met-deliverable-label">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                                Entregable Certificado
                            </div>
                            <div class="met-deliverable-value">Brief Estratégico &amp; Matriz de Competencias</div>
                        </div>
                    </article>

                    <!-- Etapa 2 -->
                    <article class="met-stage-card" data-stage-card="2">
                        <div>
                            <div class="met-stage-head">
                                <span class="met-step-num">ETAPA 02</span>
                                <span class="met-stage-icon"><i class="fas fa-project-diagram" aria-hidden="true"></i></span>
                            </div>
                            <h3 class="met-stage-title">Diseñar</h3>
                            <p class="met-stage-subtitle">Estrategia directa &amp; target universe map</p>
                            <p class="met-stage-desc">
                                Definición de industrias comparables, empresas objetivo, estructura de compensación referencial y plan de abordaje confidencial de alto alcance.
                            </p>
                        </div>
                        <div class="met-deliverable-box">
                            <div class="met-deliverable-label">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                                Entregable Certificado
                            </div>
                            <div class="met-deliverable-value">Target Universe Map &amp; Hoja de Ruta</div>
                        </div>
                    </article>

                    <!-- Etapa 3 -->
                    <article class="met-stage-card" data-stage-card="3">
                        <div>
                            <div class="met-stage-head">
                                <span class="met-step-num">ETAPA 03</span>
                                <span class="met-stage-icon"><i class="fas fa-search-location" aria-hidden="true"></i></span>
                            </div>
                            <h3 class="met-stage-title">Mapear</h3>
                            <p class="met-stage-subtitle">Inteligencia de campo &amp; talento pasivo</p>
                            <p class="met-stage-desc">
                                Identificación exhaustiva de ejecutivos y especialistas en ejercicio activo dentro del universo objetivo, más allá de portales públicos.
                            </p>
                        </div>
                        <div class="met-deliverable-box">
                            <div class="met-deliverable-label">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                                Entregable Certificado
                            </div>
                            <div class="met-deliverable-value">Mapa Vivo de Talento Pasivo (Longlist)</div>
                        </div>
                    </article>

                    <!-- Etapa 4 -->
                    <article class="met-stage-card" data-stage-card="4">
                        <div>
                            <div class="met-stage-head">
                                <span class="met-step-num">ETAPA 04</span>
                                <span class="met-stage-icon"><i class="fas fa-user-secret" aria-hidden="true"></i></span>
                            </div>
                            <h3 class="met-stage-title">Contactar</h3>
                            <p class="met-stage-subtitle">Interacción confidencial &amp; tasa de receptividad</p>
                            <p class="met-stage-desc">
                                Abordaje directo uno a uno por consultores senior para validar interés real, encaje salarial, disponibilidad y motivación estratégica de cambio.
                            </p>
                        </div>
                        <div class="met-deliverable-box">
                            <div class="met-deliverable-label">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                                Entregable Certificado
                            </div>
                            <div class="met-deliverable-value">Reporte de Contacto &amp; Tasa de Receptividad</div>
                        </div>
                    </article>

                    <!-- Etapa 5 -->
                    <article class="met-stage-card" data-stage-card="5">
                        <div>
                            <div class="met-stage-head">
                                <span class="met-step-num">ETAPA 05</span>
                                <span class="met-stage-icon"><i class="fas fa-clipboard-check" aria-hidden="true"></i></span>
                            </div>
                            <h3 class="met-stage-title">Evaluar</h3>
                            <p class="met-stage-subtitle">Rigor evaluativo &amp; BEI / executive dossier</p>
                            <p class="met-stage-desc">
                                Entrevistas por eventos conductuales (BEI), evaluación técnica sectorial, psicometría ejecutiva y verificación profunda de referencias.
                            </p>
                        </div>
                        <div class="met-deliverable-box">
                            <div class="met-deliverable-label">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                                Entregable Certificado
                            </div>
                            <div class="met-deliverable-value">Shortlist Depurada &amp; Executive Dossier</div>
                        </div>
                    </article>

                    <!-- Etapa 6 -->
                    <article class="met-stage-card" data-stage-card="6">
                        <div>
                            <div class="met-stage-head">
                                <span class="met-step-num">ETAPA 06</span>
                                <span class="met-stage-icon"><i class="fas fa-handshake" aria-hidden="true"></i></span>
                            </div>
                            <h3 class="met-stage-title">Acompañar</h3>
                            <p class="met-stage-subtitle">Cierre, onboarding &amp; garantía de reemplazo</p>
                            <p class="met-stage-desc">
                                Mediación de oferta económica, seguimiento de incorporación en los primeros 90 días y respaldo formal de garantía de reemplazo.
                            </p>
                        </div>
                        <div class="met-deliverable-box">
                            <div class="met-deliverable-label">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                                Entregable Certificado
                            </div>
                            <div class="met-deliverable-value">Cierre de Oferta, Onboarding &amp; Póliza 365 Días</div>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 3: CICLO DE CALIBRACIÓN SEMANAL CONTINUA -->
        <section class="met-section met-bg-ice" aria-labelledby="met-calibration-title">
            <div class="met-container">
                <header class="met-section-head">
                    <span class="met-eyebrow">
                        <i class="fas fa-sync-alt" aria-hidden="true"></i>
                        Control Dinámico
                    </span>
                    <h2 id="met-calibration-title" class="met-section-title">
                        Ciclo de calibración semanal continua
                    </h2>
                    <p class="met-section-lead">
                        Retroalimentación dinámica en tiempo real que afina el perfil objetivo cada semana sin alterar el cronograma ni comprometer la fecha de entrega.
                    </p>
                </header>

                <div class="met-calibration-shell">
                    <div class="met-calibration-top">
                        <div class="met-calibration-copy">
                            <h3>Circuito cerrado de precisión operativa</h3>
                            <p>
                                En lugar de esperar al final del proceso para validar expectativas, cada corte semanal convierte los hallazgos de mercado y las impresiones del comité en ajustes inmediatos sobre el target activo.
                            </p>
                        </div>
                        <div class="met-alignment-badge">
                            <i class="fas fa-check-circle" aria-hidden="true"></i>
                            <span>100% Alineación / Zero Blindspots</span>
                        </div>
                    </div>

                    <div class="met-loop-flow" aria-label="Flujo de circuito cerrado de calibración semanal">
                        <div class="met-loop-node animate-slide-in-left">
                            <span class="met-loop-node-step">Paso 01</span>
                            <h4>Mapeo Vivo</h4>
                            <p>Monitoreo continuo de respuesta del mercado, compensaciones reales y disponibilidad efectiva.</p>
                        </div>

                        <div class="met-loop-arrow" aria-hidden="true">
                            <i class="fas fa-arrow-right"></i>
                        </div>

                        <div class="met-loop-node animate-slide-in-left">
                            <span class="met-loop-node-step">Paso 02</span>
                            <h4>Feedback Semanal</h4>
                            <p>Sesión ejecutiva de revisión con el cliente sobre perfiles tempranos y señales de mercado.</p>
                        </div>

                        <div class="met-loop-arrow" aria-hidden="true">
                            <i class="fas fa-arrow-right"></i>
                        </div>

                        <div class="met-loop-node animate-slide-in-left">
                            <span class="met-loop-node-step">Paso 03</span>
                            <h4>Ajuste de Target</h4>
                            <p>Recalibración inmediata de industrias, seniority o competencias sin reiniciar la búsqueda.</p>
                        </div>

                        <div class="met-loop-arrow" aria-hidden="true">
                            <i class="fas fa-arrow-right"></i>
                        </div>

                        <div class="met-loop-node animate-slide-in-left">
                            <span class="met-loop-node-step">Paso 04</span>
                            <h4>Shortlist Depurada</h4>
                            <p>Entrega de terna final altamente alineada en cultura, capacidad técnica y expectativa económica.</p>
                        </div>
                    </div>

                    <div class="met-loop-return">
                        <div class="met-loop-return-text">
                            <i class="fas fa-redo-alt" aria-hidden="true"></i>
                            <span>Retroalimentación continua integrada al flujo semanal: cada iteración mantiene intacto el SLA de 15–21 días.</span>
                        </div>
                        <span class="met-loop-return-pill">Cronograma &amp; Fecha de Entrega Protegidos</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 4: GOBERNANZA DEL MANDATO Y REPORTES DE CALIDAD -->
        <section class="met-section met-bg-slate" aria-labelledby="met-gov-title">
            <div class="met-container">
                <header class="met-section-head">
                    <span class="met-eyebrow">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        Transparencia Auditable
                    </span>
                    <h2 id="met-gov-title" class="met-section-title">
                        Gobernanza del mandato y reportes de calidad
                    </h2>
                    <p class="met-section-lead">
                        Seis compromisos de transparencia auditable diseñados para Directorios, Gerencias Generales y Comités de Selección.
                    </p>
                </header>

                <div class="met-gov-grid">
                    <article class="met-gov-card">
                        <div class="met-gov-top">
                            <span class="met-gov-icon"><i class="fas fa-calendar-check" aria-hidden="true"></i></span>
                            <span class="met-gov-code">GOV-01</span>
                        </div>
                        <h3>Avance Semanal Estructurado</h3>
                        <p>Informe ejecutivo periódico con estatus de embudo, avances por segmento, bloqueos detectados y próximos hitos comprometidos.</p>
                    </article>

                    <article class="met-gov-card">
                        <div class="met-gov-top">
                            <span class="met-gov-icon"><i class="fas fa-chart-pie" aria-hidden="true"></i></span>
                            <span class="met-gov-code">GOV-02</span>
                        </div>
                        <h3>Cobertura Cuantitativa del Mercado</h3>
                        <p>Visibilidad exacta del universo de empresas mapeadas, volumen de profesionales identificados y porcentaje de abordaje alcanzado.</p>
                    </article>

                    <article class="met-gov-card">
                        <div class="met-gov-top">
                            <span class="met-gov-icon"><i class="fas fa-headset" aria-hidden="true"></i></span>
                            <span class="met-gov-code">GOV-03</span>
                        </div>
                        <h3>Registro &amp; Tasa de Receptividad</h3>
                        <p>Trazabilidad de contactos realizados, razones de declinación, bandas salariales observadas y aceptación real de la propuesta de valor.</p>
                    </article>

                    <article class="met-gov-card">
                        <div class="met-gov-top">
                            <span class="met-gov-icon"><i class="fas fa-file-medical-alt" aria-hidden="true"></i></span>
                            <span class="met-gov-code">GOV-04</span>
                        </div>
                        <h3>Validación en Profundidad</h3>
                        <p>Informes psicométricos ejecutivos, análisis de competencias BEI y referencias anónimas 360° verificadas antes de cada entrevista final.</p>
                    </article>

                    <article class="met-gov-card">
                        <div class="met-gov-top">
                            <span class="met-gov-icon"><i class="fas fa-flag-checkered" aria-hidden="true"></i></span>
                            <span class="met-gov-code">GOV-05</span>
                        </div>
                        <h3>Hitos con Fechas Comprometidas</h3>
                        <p>Planificación auditable desde el Día 1 con fechas fijas de calibración, entrega de longlist, shortlist y acompañamiento de cierre.</p>
                    </article>

                    <article class="met-gov-card">
                        <div class="met-gov-top">
                            <span class="met-gov-icon"><i class="fas fa-tasks" aria-hidden="true"></i></span>
                            <span class="met-gov-code">GOV-06</span>
                        </div>
                        <h3>Criterios y Rúbricas Visibles</h3>
                        <p>Scorecards unificados que permiten al comité comparar finalistas bajo métricas objetivas de desempeño, liderazgo y encaje cultural.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 5: DASHBOARD CUANTITATIVO DE KPIs METODOLÓGICOS -->
        <section class="met-section met-bg-ice" aria-labelledby="met-kpi-title">
            <div class="met-container">
                <header class="met-section-head met-section-head--left">
                    <span class="met-eyebrow met-eyebrow--dark">
                        <i class="fas fa-tachometer-alt" aria-hidden="true"></i>
                        Métricas de Desempeño
                    </span>
                    <h2 id="met-kpi-title" class="met-section-title">
                        Dashboard de KPIs Metodológicos
                    </h2>
                    <p class="met-section-lead">
                        Estándares operativos medidos en cada proceso para garantizar consistencia, velocidad y precisión en la toma de decisiones.
                    </p>
                </header>

                <div class="met-kpi-bento">
                    <!-- Fila 1, Tarjeta Grande (Izquierda 70%): Calidad de Shortlist & Conversión -->
                    <article class="met-kpi-card met-kpi-card--wide">
                        <div class="met-kpi-top">
                            <span class="met-kpi-top-icon" aria-hidden="true">
                                <i class="fas fa-award"></i>
                            </span>
                        </div>

                        <div class="met-kpi-center">
                            <div class="met-metric-value">3 a 7 Finalistas Presentados</div>
                            <div class="met-kpi-progress-meta">
                                <span class="met-kpi-progress-ratio">92.4% ratio de aceptación</span>
                                <span class="met-kpi-progress-benchmarks">
                                    <span>Mínimo 85%</span>
                                    <span class="met-kpi-delta">+7.4% sobre meta</span>
                                </span>
                            </div>
                            <div class="met-kpi-bar met-kpi-bar--lg" aria-label="Ratio de aceptación 92.4%">
                                <span style="width: 92.4%;"></span>
                            </div>
                        </div>

                        <div class="met-kpi-bottom">
                            <h3 class="met-kpi-title">Calidad de Shortlist &amp; Conversión</h3>
                            <p class="met-kpi-foot">
                                Candidatos validados en profundidad con alta tasa de avance hacia entrevistas finales y oferta.
                            </p>
                        </div>
                    </article>

                    <!-- Fila 1, Tarjeta Pequeña (Derecha 30%): Cobertura de Mercado -->
                    <article class="met-kpi-card met-kpi-card--narrow">
                        <div class="met-kpi-top">
                            <span class="met-kpi-top-icon" aria-hidden="true">
                                <i class="fas fa-crosshairs"></i>
                            </span>
                        </div>

                        <div class="met-kpi-center met-kpi-center--ring">
                            <div class="met-ring-wrap met-ring-wrap--lg" aria-label="100% Cobertura de Mercado">
                                <svg class="met-ring-svg" viewBox="0 0 88 88">
                                    <circle class="met-ring-track" cx="44" cy="44" r="36"></circle>
                                    <circle class="met-ring-fill" cx="44" cy="44" r="36"></circle>
                                </svg>
                                <span class="met-ring-text">100%</span>
                            </div>
                            <div class="met-metric-sub">Universo objetivo mapeado</div>
                        </div>

                        <div class="met-kpi-bottom">
                            <h3 class="met-kpi-title">Cobertura de Mercado</h3>
                            <p class="met-kpi-foot">
                                Barrido integral de competidores directos y sectores afines definidos en el Target Universe Map.
                            </p>
                        </div>
                    </article>

                    <!-- Fila 2, Tarjeta Pequeña (Izquierda 30%): SLA de Respuesta Directa -->
                    <article class="met-kpi-card met-kpi-card--narrow">
                        <div class="met-kpi-top">
                            <span class="met-kpi-top-icon" aria-hidden="true">
                                <i class="fas fa-bolt"></i>
                            </span>
                        </div>

                        <div class="met-kpi-center">
                            <div class="met-metric-value met-metric-value--xl">&lt; 24h</div>
                            <div class="met-metric-sub">Atención ejecutiva dedicada</div>
                        </div>

                        <div class="met-kpi-bottom">
                            <h3 class="met-kpi-title">SLA de Respuesta Directa</h3>
                            <p class="met-kpi-foot">
                                Canal directo con el consultor líder del mandato para resolver ajustes, consultas o coordinaciones.
                            </p>
                        </div>
                    </article>

                    <!-- Fila 2, Tarjeta Grande (Derecha 70%): Cumplimiento de Cronograma (SLA) -->
                    <article class="met-kpi-card met-kpi-card--wide">
                        <div class="met-kpi-top">
                            <span class="met-kpi-top-icon" aria-hidden="true">
                                <i class="fas fa-calendar-alt"></i>
                            </span>
                        </div>

                        <div class="met-kpi-center">
                            <div class="met-metric-value">SLA Día 1 al 21</div>
                            <div class="met-sla-steps" aria-label="4 pasos del cronograma SLA">
                                <div class="met-sla-step">
                                    <span class="met-sla-step-dot">01</span>
                                    <span class="met-sla-step-name">Inmersión</span>
                                </div>
                                <div class="met-sla-step">
                                    <span class="met-sla-step-dot">02</span>
                                    <span class="met-sla-step-name">Mapeo</span>
                                </div>
                                <div class="met-sla-step">
                                    <span class="met-sla-step-dot">03</span>
                                    <span class="met-sla-step-name">Filtro BEI</span>
                                </div>
                                <div class="met-sla-step">
                                    <span class="met-sla-step-dot">04</span>
                                    <span class="met-sla-step-name">Shortlist</span>
                                </div>
                            </div>
                        </div>

                        <div class="met-kpi-bottom">
                            <h3 class="met-kpi-title">Cumplimiento de Cronograma (SLA)</h3>
                            <p class="met-kpi-foot">
                                Ejecución disciplinada desde el levantamiento inicial hasta la presentación formal de Shortlist.
                            </p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- SECCIÓN 6: GARANTÍA DE REPOSICIÓN & CONVERSIÓN FINAL -->
        <section class="met-guarantee-cta" aria-labelledby="met-cta-title">
            <div class="met-container">
                <div class="met-guarantee-banner animate-slide-in-top">
                    <div class="met-guarantee-shield" aria-hidden="true">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div>
                        <div class="met-guarantee-kicker">Respaldo Contractual IBHUNTER</div>
                        <h3>Garantía de reposición sin costo adicional durante 12 meses (365 días)</h3>
                        <p>
                            Si el ejecutivo o especialista incorporado no cumple con la continuidad acordada dentro del primer año, activamos una nueva búsqueda prioritaria sin honorarios adicionales.
                        </p>
                    </div>
                    <div class="met-guarantee-days">
                        <strong>365</strong>
                        <span>Días de cobertura</span>
                    </div>
                </div>

                <div class="met-cta-card">
                    <h2 id="met-cta-title">Compruebe la rigurosidad de nuestro modelo</h2>
                    <p>
                        Revise la estructura de nuestros reportes semanales de gobierno o coordine una sesión metodológica con nuestros consultores senior para evaluar su próxima posición crítica.
                    </p>
                    <div class="met-cta-actions">
                        <button type="button" class="met-btn met-btn-secondary" id="metOpenReportModal">
                            <i class="fas fa-file-download" aria-hidden="true"></i>
                            Descargar Modelo de Informe de Avance
                        </button>
                        <a href="{{ route('contacto') }}" class="met-btn met-btn-primary">
                            <i class="fas fa-calendar-check" aria-hidden="true"></i>
                            Coordinar Reunión Metodológica
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- MODAL DE VISTA PREVIA Y DESCARGA DE MODELO DE INFORME -->
    <div class="met-modal-backdrop" id="metReportModal" role="dialog" aria-modal="true" aria-labelledby="metReportModalTitle" aria-hidden="true">
        <div class="met-modal-dialog">
            <div class="met-modal-head">
                <h4 id="metReportModalTitle">Modelo de Informe de Avance Semanal — IBHUNTER</h4>
                <button type="button" class="met-modal-close" id="metCloseReportModal" aria-label="Cerrar ventana">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>
            <div class="met-report-preview">
                <strong>Estructura incluida en el reporte ejecutivo semanal:</strong>
                <ul>
                    <li>Resumen de cobertura cuantitativa del mercado (% de empresas target abordadas).</li>
                    <li>Embudo operativo: mapeados, contactados, entrevistados BEI y preseleccionados.</li>
                    <li>Registro de receptividad del mercado, bandas salariales y motivos de descarte.</li>
                    <li>Scorecard unificado y matriz comparativa de competencias para comité.</li>
                    <li>Cronograma auditado (Día 1 al 21) y acuerdos de calibración semanal.</li>
                </ul>
            </div>
            <div class="met-cta-actions">
                <button type="button" class="met-btn met-btn-primary" id="metDownloadSampleBtn">
                    <i class="fas fa-download" aria-hidden="true"></i>
                    Descargar Ficha Modelo (.html)
                </button>
                <a href="{{ route('contacto') }}" class="met-btn met-btn-secondary">
                    Solicitar Informe Personalizado
                </a>
            </div>
        </div>
    </div>

    @include('partials.chatbot')

    <!-- =========================================================
        FOOTER (INTACTO)
        ========================================================= -->

    @include('partials.footer')

    <!-- =========================================================
        JAVASCRIPT — INTERACCIÓN DE ETAPAS Y MODELO DE INFORME
    ========================================================= -->
    <script>
        (function () {
            // Selector interactivo de las 6 etapas
            const stageButtons = document.querySelectorAll('[data-stage-target]');
            const stageCards = document.querySelectorAll('[data-stage-card]');

            function activateStage(stageId) {
                stageButtons.forEach(function (btn) {
                    const isMatch = btn.getAttribute('data-stage-target') === stageId;
                    btn.classList.toggle('is-active', isMatch);
                    btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
                });
                stageCards.forEach(function (card) {
                    const isMatch = card.getAttribute('data-stage-card') === stageId;
                    card.classList.toggle('is-highlighted', isMatch);
                });
            }

            stageButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const id = btn.getAttribute('data-stage-target');
                    activateStage(id);
                });
            });

            stageCards.forEach(function (card) {
                card.addEventListener('click', function () {
                    const id = card.getAttribute('data-stage-card');
                    activateStage(id);
                });
            });

            // Modal y descarga del Modelo de Informe de Avance
            const openBtn = document.getElementById('metOpenReportModal');
            const modal = document.getElementById('metReportModal');
            const closeBtn = document.getElementById('metCloseReportModal');
            const downloadBtn = document.getElementById('metDownloadSampleBtn');

            function openModal() {
                if (!modal) return;
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
            }

            function closeModal() {
                if (!modal) return;
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            }

            if (openBtn) openBtn.addEventListener('click', openModal);
            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', function (e) {
                    if (e.target === modal) closeModal();
                });
            }
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
                    closeModal();
                }
            });

            if (downloadBtn) {
                downloadBtn.addEventListener('click', function () {
                    const htmlContent = [
                        '<!doctype html><html lang="es"><head><meta charset="utf-8">',
                        '<title>Modelo de Informe de Avance Semanal - IBHUNTER</title>',
                        '<style>body{font-family:Segoe UI,Arial,sans-serif;color:#101C2C;max-width:860px;margin:40px auto;padding:0 20px;line-height:1.55}',
                        'h1{border-bottom:3px solid #D92535;padding-bottom:10px}table{width:100%;border-collapse:collapse;margin:18px 0}',
                        'th,td{border:1px solid #DCE4EE;padding:10px;text-align:left}th{background:#101C2C;color:#fff}.tag{background:#E8EEF5;padding:4px 8px;border-radius:4px;font-weight:700}</style>',
                        '</head><body>',
                        '<h1>IBHUNTER — Modelo de Informe de Avance Semanal</h1>',
                        '<p><strong>Unidad de Executive Search de Grupo IBCORP</strong> | SLA Shortlist: 15–21 días | Cobertura Target: 100%</p>',
                        '<h2>1. Resumen Ejecutivo del Mandato</h2>',
                        '<table><tr><th>Indicador</th><th>Meta SLA</th><th>Estado Actual (Ejemplo)</th></tr>',
                        '<tr><td>Cobertura de Empresas Target</td><td>100%</td><td>84% mapeado (Corte Semana 2)</td></tr>',
                        '<tr><td>Candidatos Pasivos Contactados</td><td>100% directo</td><td>38 ejecutivos abordados</td></tr>',
                        '<tr><td>Tasa de Receptividad</td><td>&gt; 65%</td><td>74% receptivos al proyecto</td></tr>',
                        '<tr><td>Preseleccionados BEI</td><td>3 a 7 finalistas</td><td>5 en evaluación final</td></tr></table>',
                        '<h2>2. Calibración Semanal &amp; Próximos Hitos</h2>',
                        '<p><span class="tag">100% Alineación / Zero Blindspots</span> Ajuste aplicado sin impacto en fecha de entrega de Shortlist (Día 18).</p>',
                        '<h2>3. Garantía Contractual</h2>',
                        '<p>Respaldo de reposición sin costo adicional durante 12 meses (365 días) desde la incorporación.</p>',
                        '</body></html>'
                    ].join('');
                    const blob = new Blob([htmlContent], { type: 'text/html;charset=utf-8' });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = 'IBHUNTER-Modelo-Informe-Avance.html';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                });
            }
        })();
    </script>

    <!-- =========================================================
        JAVASCRIPT — NAVEGACIÓN FLOTANTE (INTACTO)
    ========================================================= -->
    <script>
        (function () {
            function initFloatingNav() {
                const nav = document.getElementById('floatingNav');
                const bubble = document.getElementById('floatingNavToggle');
                const menu = document.getElementById('floatingNavMenu');
                const close = document.getElementById('floatingNavClose');
                if (!nav || !bubble || !menu) return;

                let dragging = false, moved = false;
                let startX = 0, startY = 0, originX = 0, originY = 0;

                function isLandscapeMobile() {
                    return window.matchMedia(
                        '(orientation: landscape) and (max-height: 500px) and (max-width: 900px)'
                    ).matches;
                }

                function positionMenu() {
                    if (!isLandscapeMobile()) return;

                    const r = bubble.getBoundingClientRect();
                    const w = Math.min(278, window.innerWidth - 20);
                    const gap = 12;
                    let left = r.right + gap;

                    if (left + w > window.innerWidth - 10) {
                        left = r.left - w - gap;
                    }

                    left = Math.max(10, left);

                    const h = menu.offsetHeight || 320;
                    const center = r.top + r.height / 2;
                    const half = h / 2;
                    let top = window.innerHeight / 2;

                    if (half + 8 <= window.innerHeight - half - 8) {
                        top = Math.max(
                            half + 8,
                            Math.min(window.innerHeight - half - 8, center)
                        );
                    }

                    menu.style.setProperty('--floating-menu-left', left + 'px');
                    menu.style.setProperty('--floating-menu-top', top + 'px');
                }

                function openMenu() {
                    if (!isLandscapeMobile()) return;
                    nav.classList.add('open');
                    bubble.setAttribute('aria-expanded', 'true');
                    menu.setAttribute('aria-hidden', 'false');
                    requestAnimationFrame(positionMenu);
                }

                function closeMenu() {
                    nav.classList.remove('open');
                    bubble.setAttribute('aria-expanded', 'false');
                    menu.setAttribute('aria-hidden', 'true');
                }

                bubble.addEventListener('pointerdown', function (e) {
                    if (!isLandscapeMobile()) return;
                    dragging = true;
                    moved = false;
                    startX = e.clientX;
                    startY = e.clientY;
                    const r = bubble.getBoundingClientRect();
                    originX = r.left;
                    originY = r.top;
                    if (bubble.setPointerCapture) bubble.setPointerCapture(e.pointerId);
                });

                bubble.addEventListener('pointermove', function (e) {
                    if (!dragging || !isLandscapeMobile()) return;

                    const dx = e.clientX - startX;
                    const dy = e.clientY - startY;

                    if (Math.abs(dx) > 5 || Math.abs(dy) > 5) moved = true;
                    if (!moved) return;

                    const x = Math.max(8, Math.min(
                        window.innerWidth - bubble.offsetWidth - 8,
                        originX + dx
                    ));

                    const y = Math.max(8, Math.min(
                        window.innerHeight - bubble.offsetHeight - 8,
                        originY + dy
                    ));

                    bubble.style.left = x + 'px';
                    bubble.style.top = y + 'px';
                    bubble.style.transform = 'none';

                    if (nav.classList.contains('open')) positionMenu();
                });

                bubble.addEventListener('pointerup', function (e) {
                    if (!dragging) return;
                    dragging = false;

                    if (bubble.releasePointerCapture) {
                        try { bubble.releasePointerCapture(e.pointerId); } catch (_) { }
                    }

                    if (!moved) {
                        nav.classList.contains('open') ? closeMenu() : openMenu();
                    }
                    moved = false;
                });

                bubble.addEventListener('pointercancel', function () {
                    dragging = false;
                    moved = false;
                });

                if (close) close.addEventListener('click', closeMenu);

                document.addEventListener('pointerdown', function (e) {
                    if (nav.classList.contains('open') && !nav.contains(e.target)) {
                        closeMenu();
                    }
                });

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') closeMenu();
                });

                window.addEventListener('resize', function () {
                    if (!isLandscapeMobile()) {
                        closeMenu();
                        bubble.style.left = '';
                        bubble.style.top = '';
                        bubble.style.transform = '';
                    } else if (nav.classList.contains('open')) {
                        positionMenu();
                    }
                });

                window.addEventListener('orientationchange', function () {
                    setTimeout(function () {
                        if (!isLandscapeMobile()) {
                            closeMenu();
                            bubble.style.left = '';
                            bubble.style.top = '';
                            bubble.style.transform = '';
                        } else if (nav.classList.contains('open')) {
                            positionMenu();
                        }
                    }, 120);
                });

                menu.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', closeMenu);
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initFloatingNav);
            } else {
                initFloatingNav();
            }
        })();
    </script>

    <script>
        (function () {
            var animatedElements = document.querySelectorAll(
                '#metodologia-page .met-loop-node.animate-slide-in-left, ' +
                '#metodologia-page .met-guarantee-banner.animate-slide-in-top'
            );
            if (!animatedElements.length) return;

            document.body.classList.add('met-motion-ready');

            if (
                window.matchMedia('(prefers-reduced-motion: reduce)').matches ||
                !('IntersectionObserver' in window)
            ) {
                animatedElements.forEach(function (element) {
                    element.classList.add('is-visible');
                });
                return;
            }

            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.15 });

            animatedElements.forEach(function (element) {
                observer.observe(element);
            });
        })();
    </script>

    <script src="{{ asset('js/engineering-motion.js') }}"></script>
</body>

</html>
