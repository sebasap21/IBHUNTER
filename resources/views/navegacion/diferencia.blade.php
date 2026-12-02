<!doctype html>
<html lang="es">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="description" content="IBHunters - Nuestra Diferencia">

    <meta name="author" content="IBHunters - Corporación IBCorp">

    <title>Nuestra Diferencia | IBHunters - Executive Search</title>

    <!-- =========================================================
         BOOTSTRAP
         ========================================================= -->

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- =========================================================
         FONT AWESOME
         ========================================================= -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- =========================================================
         ESTILOS GENERALES
         ========================================================= -->

    <link href="{{ asset('css/Nosotros/estilos.css') }}" rel="stylesheet">

    <!-- =========================================================
         AOS
         ========================================================= -->

    

    <!-- =========================================================
         ESTILOS ESPECÍFICOS - DIFERENCIA
         ========================================================= -->

    

    <!-- Efectos hover automáticos en móvil/táctil -->
    

    <!-- Header y footer compartidos -->
    <link href="{{ asset('css/sitio-comun.css') }}" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/engineering-system.css') }}" rel="stylesheet">
    <link href="{{ asset('css/Diferencia/diferencia-hero.css') }}" rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body id="diferencia-page">

    <!-- =========================================================
         HEADER NORMAL — ESCRITORIO Y CELULAR VERTICAL
         ========================================================= -->

    <div class="diferencia-header-wrapper" id="diferenciaHeaderWrapper">
        @include('partials.header', ['active' => 'diferencia'])
    </div>

    <!-- =========================================================
     MENÚ FLOTANTE — SOLO CELULAR HORIZONTAL
     =========================================================

     La burbuja es arrastrable y abre el menú de navegación.
     En escritorio y celular vertical permanece oculto.

     En celular horizontal:
     - Se oculta el header normal.
     - Aparece la burbuja flotante.
     - La burbuja puede arrastrarse.
     - Al hacer clic se abre el menú de navegación.
     ========================================================= -->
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
                <div>
                    <small>NAVEGACIÓN</small>
                    <strong>IBHunters</strong>
                </div>
                <button type="button" class="floating-nav-close" id="floatingNavClose" aria-label="Cerrar menú">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="floating-nav-links" aria-label="Navegación principal">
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

                <a href="{{ route('diferencia') }}" class="active" aria-current="page">
                    <i class="fas fa-chart-line" aria-hidden="true"></i>
                    <span>Diferencia</span>
                </a>

                <a href="{{ route('contacto') }}">
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                    <span>Contacto</span>
                </a>
            </nav>

            <div class="floating-nav-menu-footer">
                <i class="fas fa-hand-pointer" aria-hidden="true"></i>
                <span>Arrastra la burbuja para moverla</span>
            </div>
        </div>

    </div>

    <!-- =========================================================
        CONTENIDO PRINCIPAL
        ========================================================= -->

    <main>

        <!-- =========================================================
            SECCIÓN 1: HERO DIFERENCIACIÓN OPERATIVA
            ========================================================= -->
        <section class="dif-hero" id="diferencia" aria-labelledby="dif-hero-title">
            <img src="{{ asset('img/Construccion intercambio vial carretera.webp') }}"
                alt=""
                aria-hidden="true"
                class="dif-hero-bg-img">
            <div class="dif-hero-overlay" aria-hidden="true"></div>

            <div class="dif-container">
                <div class="dif-hero-top">
                    <div class="dif-hero-copy">
                        <div class="dif-hero-pill">
                            <span class="dif-hero-pill-dot" aria-hidden="true"></span>
                            Diferenciación Operativa Comprobada
                        </div>

                        <h1 id="dif-hero-title" class="dif-hero-title">
                            No entregamos listas;<br>
                            entregamos <span class="dif-hero-title-accent">candidatos validados</span>.
                        </h1>

                        <p class="dif-hero-subtitle">
                            La tecnología amplía el alcance; el criterio humano protege la decisión. Convertimos la prospección ejecutiva en un filtro de precisión quirúrgica con rigor metodológico y ética de nivel C-Suite.
                        </p>
                    </div>

                    <div class="dif-hero-actions">
                        <a href="{{ route('contacto') }}" class="dif-btn-primary">
                            <span>Iniciar Búsqueda Ejecutiva</span>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="#organizaciones" class="dif-btn-secondary">
                            <i class="far fa-id-card" aria-hidden="true"></i>
                            <span>Ver Casos de Éxito</span>
                        </a>
                    </div>
                </div>

                <div class="dif-kpi-grid" aria-label="Indicadores clave de diferenciación">
                    <article class="dif-kpi-card">
                        <div class="dif-kpi-value">100%</div>
                        <div class="dif-kpi-label">Entrevistas en profundidad</div>
                    </article>

                    <article class="dif-kpi-card">
                        <div class="dif-kpi-value dif-kpi-value--accent">0%</div>
                        <div class="dif-kpi-label">Perfiles sintéticos o bots</div>
                    </article>

                    <article class="dif-kpi-card">
                        <div class="dif-kpi-value">98.4%</div>
                        <div class="dif-kpi-label">Tasa de aprobación en terna</div>
                    </article>

                    <article class="dif-kpi-card">
                        <div class="dif-kpi-value">3 a 1</div>
                        <div class="dif-kpi-label">Ratio de retención a 24 meses</div>
                    </article>
                </div>
            </div>
        </section>

        <!-- =========================================================
            SECCIÓN 2: CONTRASTE DE CALIDAD OPERATIVA
            ========================================================= -->
        <section class="dif-contrast-section" id="contraste-operativo" aria-labelledby="dif-contrast-title">
            <div class="dif-container">
                <header class="dif-contrast-head">
                    <span class="dif-contrast-eyebrow">Contraste de calidad operativa</span>
                    <h2 id="dif-contrast-title" class="dif-contrast-title">
                        La diferencia entre saturación de datos y selección estratégica.
                    </h2>
                    <p class="dif-contrast-lead">
                        El mercado está inundado de plataformas que descargan currículums en serie. IBHUNTER opera en el cuadrante de inteligencia crítica: filtramos la incertidumbre para proteger el capital y el tiempo de su comité de selección.
                    </p>
                </header>

                <div class="dif-contrast-grid">
                    <!-- Columna Izquierda: Prácticas Masivas Tradicionales -->
                    <article class="dif-contrast-card dif-contrast-card--light animate-pulsing">
                        <div class="dif-contrast-card-head">
                            <div class="dif-contrast-card-brand">
                                <span class="dif-contrast-badge-icon dif-contrast-badge-icon--light" aria-hidden="true">
                                    <i class="fas fa-times"></i>
                                </span>
                                <div>
                                    <h3 class="dif-contrast-card-title">Prácticas Masivas Tradicionales</h3>
                                    <p class="dif-contrast-card-subtitle">Lo que destruye el tiempo de su directiva</p>
                                </div>
                            </div>
                            <span class="dif-contrast-tag dif-contrast-tag--danger">Inaceptable</span>
                        </div>

                        <ul class="dif-contrast-list">
                            <li class="dif-contrast-item">
                                <span class="dif-contrast-item-icon dif-contrast-item-icon--minus" aria-hidden="true">
                                    <i class="fas fa-minus"></i>
                                </span>
                                <div>
                                    <h4 class="dif-contrast-item-title">Descarga masiva de perfiles sin filtrar</h4>
                                    <p class="dif-contrast-item-desc">Exportación indiscriminada de palabras clave en LinkedIn sin verificación de trayectoria real ni relevancia técnica.</p>
                                </div>
                            </li>

                            <li class="dif-contrast-item">
                                <span class="dif-contrast-item-icon dif-contrast-item-icon--minus" aria-hidden="true">
                                    <i class="fas fa-minus"></i>
                                </span>
                                <div>
                                    <h4 class="dif-contrast-item-title">Nombres sin contacto ni validación previa</h4>
                                    <p class="dif-contrast-item-desc">Listados con datos de ejecutivos que ni siquiera saben que su perfil está circulando o que están cerrados a nuevas oportunidades.</p>
                                </div>
                            </li>

                            <li class="dif-contrast-item">
                                <span class="dif-contrast-item-icon dif-contrast-item-icon--minus" aria-hidden="true">
                                    <i class="fas fa-minus"></i>
                                </span>
                                <div>
                                    <h4 class="dif-contrast-item-title">Disponibilidad supuesta o desconocida</h4>
                                    <p class="dif-contrast-item-desc">Falta total de certeza sobre tiempos de salida, cláusulas de no competencia vigentes o penalidades corporativas.</p>
                                </div>
                            </li>

                            <li class="dif-contrast-item">
                                <span class="dif-contrast-item-icon dif-contrast-item-icon--minus" aria-hidden="true">
                                    <i class="fas fa-minus"></i>
                                </span>
                                <div>
                                    <h4 class="dif-contrast-item-title">Interés asumido sin confirmación de expectativas</h4>
                                    <p class="dif-contrast-item-desc">Candidatos presentados sin alineamiento económico previo, generando caídas abruptas en la fase final de negociación salarial.</p>
                                </div>
                            </li>

                            <li class="dif-contrast-item">
                                <span class="dif-contrast-item-icon dif-contrast-item-icon--minus" aria-hidden="true">
                                    <i class="fas fa-minus"></i>
                                </span>
                                <div>
                                    <h4 class="dif-contrast-item-title">Currículums desactualizados o incompletos</h4>
                                    <p class="dif-contrast-item-desc">Hojas de vida obsoletas sin contrastar logros, responsabilidades reales de P&amp;L ni reportes directos.</p>
                                </div>
                            </li>
                        </ul>

                        <div class="dif-contrast-footer dif-contrast-footer--light">
                            <i class="fas fa-info-circle" aria-hidden="true"></i>
                            <p>Resultado tradicional: Meses perdidos, fatiga en entrevistas y contrataciones fallidas que comprometen objetivos anuales.</p>
                        </div>
                    </article>

                    <!-- Columna Derecha: Estándar Ejecutivo IBHUNTER -->
                    <article class="dif-contrast-card dif-contrast-card--dark animate-pulsing">
                        <div class="dif-contrast-card-head">
                            <div class="dif-contrast-card-brand">
                                <span class="dif-contrast-badge-icon dif-contrast-badge-icon--dark" aria-hidden="true">
                                    <i class="fas fa-certificate"></i>
                                </span>
                                <div>
                                    <h3 class="dif-contrast-card-title">Estándar Ejecutivo IBHUNTER</h3>
                                    <p class="dif-contrast-card-subtitle">Certeza operativa y evaluación exhaustiva</p>
                                </div>
                            </div>
                            <span class="dif-contrast-tag dif-contrast-tag--verified">Garantizado</span>
                        </div>

                        <ul class="dif-contrast-list">
                            <li class="dif-contrast-item">
                                <span class="dif-contrast-item-icon dif-contrast-item-icon--check" aria-hidden="true">
                                    <i class="fas fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="dif-contrast-item-title">Interés explícitamente confirmado</h4>
                                    <p class="dif-contrast-item-desc">Candidatos que conocen a cabalidad el reto, la visión del Directorio y han aceptado formalmente someterse a evaluación para el rol específico.</p>
                                </div>
                            </li>

                            <li class="dif-contrast-item">
                                <span class="dif-contrast-item-icon dif-contrast-item-icon--check" aria-hidden="true">
                                    <i class="fas fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="dif-contrast-item-title">Disponibilidad real y fechas verificadas</h4>
                                    <p class="dif-contrast-item-desc">Cronograma de desvinculación pactado con anticipación, validando períodos de preaviso y convenios de confidencialidad vigentes.</p>
                                </div>
                            </li>

                            <li class="dif-contrast-item">
                                <span class="dif-contrast-item-icon dif-contrast-item-icon--check" aria-hidden="true">
                                    <i class="fas fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="dif-contrast-item-title">Alineamiento técnico contra desafíos reales</h4>
                                    <p class="dif-contrast-item-desc">Evaluación exhaustiva por competencias críticas y escenarios reales del negocio (reestructuración, escalamiento, Capex, etc.).</p>
                                </div>
                            </li>

                            <li class="dif-contrast-item">
                                <span class="dif-contrast-item-icon dif-contrast-item-icon--check" aria-hidden="true">
                                    <i class="fas fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="dif-contrast-item-title">Contexto integral, pretensión y motivaciones</h4>
                                    <p class="dif-contrast-item-desc">Ecuación de compensación total previamente acordada (fijo, variable, LTI) evitando sorpresas de último minuto.</p>
                                </div>
                            </li>

                            <li class="dif-contrast-item">
                                <span class="dif-contrast-item-icon dif-contrast-item-icon--check" aria-hidden="true">
                                    <i class="fas fa-check"></i>
                                </span>
                                <div>
                                    <h4 class="dif-contrast-item-title">Evidencia objetiva y referencias verificadas</h4>
                                    <p class="dif-contrast-item-desc">Dossier confidencial con auditoría de referencias cruzadas 360° (exjefes, pares y subordinados) que sustentan la decisión.</p>
                                </div>
                            </li>
                        </ul>

                        <div class="dif-contrast-footer dif-contrast-footer--dark">
                            <i class="fas fa-thumbtack" aria-hidden="true"></i>
                            <p><strong>Ventaja IBHUNTER:</strong> Procesos concluidos con líderes que generan tracción y resultados operativos desde su primer trimestre.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- =========================================================
            SECCIÓN 3: ESTRUCTURA MODULAR & FLEXIBLE
            ========================================================= -->
        <section class="dif-modular-section" id="estructura-modular" aria-labelledby="dif-modular-title">
            <div class="dif-container">
                <div class="dif-modular-top">
                    <!-- Columna Izquierda: Copy + Callout On-Demand -->
                    <div class="dif-modular-intro">
                        <span class="dif-modular-eyebrow">Estructura modular &amp; flexible</span>
                        <h2 id="dif-modular-title" class="dif-modular-title">
                            La capacidad se ajusta a la exigencia.
                        </h2>
                        <p class="dif-modular-lead">
                            El equipo se expande con la complejidad del encargo y vuelve a dimensionarse cuando el ritmo del proceso lo amerita, garantizando agilidad operativa sin transferir sobrecostos fijos de infraestructura a su presupuesto corporativo.
                        </p>

                        <div class="dif-modular-callout">
                            <div class="dif-modular-callout-head">
                                <i class="fas fa-sliders-h" aria-hidden="true"></i>
                                <strong>Arquitectura Operativa On-Demand</strong>
                            </div>
                            <p>
                                Activamos células de headhunting especializadas por sector en menos de 48 horas tras la aprobación del mandato estratégico.
                            </p>
                        </div>
                    </div>

                    <!-- Columna Derecha: 3 Tarjetas con Imagen y Texto Centrado -->
                    <div class="dif-modular-cards">
                        <!-- Tarjeta 1 -->
                        <article class="dif-modular-card dif-modular-card--light">
                            <div class="dif-modular-card-media">
                                <img src="{{ asset('img/executivesearch.webp') }}"
                                    alt="Célula Base Dedicada en reunión ejecutiva"
                                    loading="lazy">
                                <div class="dif-modular-card-media-overlay" aria-hidden="true"></div>
                                <span class="dif-modular-pill dif-modular-pill--light">Célula Base Dedicada</span>
                            </div>
                            <div class="dif-modular-card-body">
                                <span class="dif-modular-card-eyebrow">Operación central</span>
                                <p class="dif-modular-card-desc">
                                    Capacidad base permanentemente activa en monitoreo de mercado y relación continua con altos ejecutivos.
                                </p>
                            </div>
                        </article>

                        <!-- Tarjeta 2 -->
                        <article class="dif-modular-card dif-modular-card--light">
                            <div class="dif-modular-card-media">
                                <img src="{{ asset('img/estrategia-competitiva.webp') }}"
                                     alt="Despliegue Dinámico de equipo estratégico"
                                     loading="lazy">
                                <div class="dif-modular-card-media-overlay" aria-hidden="true"></div>
                                <span class="dif-modular-pill dif-modular-pill--light">Despliegue Dinámico</span>
                            </div>
                            <div class="dif-modular-card-body">
                                <span class="dif-modular-card-eyebrow">Picos críticos</span>
                                <p class="dif-modular-card-desc">
                                    Capacidad de despliegue dinámico de la línea de reclutamiento según urgencia, volumen o simultaneidad.
                                </p>
                            </div>
                        </article>

                        <!-- Tarjeta 3 -->
                        <article class="dif-modular-card dif-modular-card--light">
                            <div class="dif-modular-card-media">
                                <img src="{{ asset('img/HEADHUTINGEJECUTIVO.webp') }}"
                                     alt="Headhunters de Nicho especializados"
                                     loading="lazy">
                                <div class="dif-modular-card-media-overlay" aria-hidden="true"></div>
                                <span class="dif-modular-pill dif-modular-pill--light">Headhunters de Nicho</span>
                            </div>
                            <div class="dif-modular-card-body">
                                <span class="dif-modular-card-eyebrow">Fuerza especializada</span>
                                <p class="dif-modular-card-desc">
                                    Profesionales movilizables en células de búsqueda rápida para cubrir múltiples posiciones de alta complejidad.
                                </p>
                            </div>
                        </article>
                    </div>
                </div>

                <!-- Barra Inferior de Flujo Operativo -->
                <div class="dif-modular-bar">
                    <div class="dif-modular-bar-info">
                        <span class="dif-modular-bar-icon" aria-hidden="true">
                            <i class="fas fa-tachometer-alt"></i>
                        </span>
                        <div>
                            <h3 class="dif-modular-bar-title">Agilidad sin comprometer el estándar</h3>
                            <p class="dif-modular-bar-sub">Tiempos de entrega de ternas evaluadas: 15 a 21 días hábiles en roles críticos.</p>
                        </div>
                    </div>

                    <div class="dif-modular-flow" aria-label="Flujo de entrega">
                        <span class="dif-modular-step">Sprint Diagnóstico (48h)</span>
                        <i class="fas fa-arrow-right dif-modular-arrow" aria-hidden="true"></i>
                        <span class="dif-modular-step">Headhunting Directo</span>
                        <i class="fas fa-arrow-right dif-modular-arrow" aria-hidden="true"></i>
                        <span class="dif-modular-step dif-modular-step--dark">Terna Homologada</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
            SECCIÓN 4: COMPROMISO INSTITUCIONAL - LOS CUATRO PILARES
            ========================================================= -->
        <section class="dif-pillars-section" id="cuatro-pilares" aria-labelledby="dif-pillars-title">
            <div class="dif-container">
                <header class="dif-pillars-head">
                    <span class="dif-pillars-eyebrow">Marco de responsabilidad corporativa</span>
                    <h2 id="dif-pillars-title" class="dif-pillars-title">
                        Compromiso Institucional: Los Cuatro Pilares
                    </h2>
                    <p class="dif-pillars-lead">
                        Cada proceso con IBHUNTER está resguardado por estándares contractuales innegociables para blindar la reputación y continuidad operativa del cliente.
                    </p>
                </header>

                <div class="dif-pillars-grid">
                    <!-- Pilar 1 -->
                    <article class="dif-pillar-card">
                        <div class="dif-pillar-media">
                            <img src="{{ asset('img/Consultoria.webp') }}"
                                alt="Protocolos de confidencialidad y acuerdos de sigilo"
                                loading="lazy">
                        </div>

                        <div class="dif-pillar-icon" aria-hidden="true">
                            <i class="fas fa-lock"></i>
                        </div>

                        <h3 class="dif-pillar-title">Confidencialidad</h3>
                        <p class="dif-pillar-desc">
                            Protocolos de seguridad absoluta y acuerdos de sigilo (NDA) para búsquedas sensibles de reemplazo directivo o expansión en modo stealth.
                        </p>

                        <div class="dif-pillar-footer">Protección reputacional</div>
                    </article>

                    <!-- Pilar 2 -->
                    <article class="dif-pillar-card">
                        <div class="dif-pillar-media">
                            <img src="{{ asset('img/impacto-estrategico.webp') }}"
                                 alt="Trazabilidad e informes de avance en tiempo real"
                                 loading="lazy">
                        </div>

                        <div class="dif-pillar-icon" aria-hidden="true">
                            <i class="far fa-eye"></i>
                        </div>

                        <h3 class="dif-pillar-title">Trazabilidad</h3>
                        <p class="dif-pillar-desc">
                            Información compartida y tableros de avance en tiempo real durante cada etapa: mapeo inicial, filtrado, entrevistas y referencias.
                        </p>

                        <div class="dif-pillar-footer">Informes de pipeline 24/7</div>
                    </article>

                    <!-- Pilar 3 -->
                    <article class="dif-pillar-card">
                        <div class="dif-pillar-media">
                            <img src="{{ asset('img/servicio-executive.webp') }}"
                                 alt="Acompañamiento ejecutivo C-Suite"
                                 loading="lazy">
                        </div>

                        <div class="dif-pillar-icon" aria-hidden="true">
                            <i class="far fa-handshake"></i>
                        </div>

                        <h3 class="dif-pillar-title">Acompañamiento</h3>
                        <p class="dif-pillar-desc">
                            Presencia activa del Socio Consultor a cargo hasta el cierre de la oferta y soporte durante el proceso de inducción inicial y los primeros 90 días.
                        </p>

                        <div class="dif-pillar-footer">Involucramiento C-Suite</div>
                    </article>

                    <!-- Pilar 4 -->
                    <article class="dif-pillar-card">
                        <div class="dif-pillar-media">
                            <img src="{{ asset('img/procesoExitoso.webp') }}"
                                 alt="Garantía y respaldo contractual IBHUNTER"
                                 loading="lazy">
                        </div>

                        <div class="dif-pillar-icon" aria-hidden="true">
                            <i class="fas fa-shield-alt"></i>
                        </div>

                        <h3 class="dif-pillar-title">Garantía</h3>
                        <p class="dif-pillar-desc">
                            Compromiso formal por contrato de reposición sin costo alguno si el perfil contratado no supera con éxito el período acordado.
                        </p>

                        <div class="dif-pillar-footer">Respaldo contractual</div>
                    </article>
                </div>
            </div>
        </section>

        <!-- =========================================================
             SECCIÓN FINAL: ORGANIZACIONES ATENDIDAS - CARRUSEL DE LOGOS
             ========================================================= -->
        <section class="diferencia-clientes-section" id="organizaciones" aria-labelledby="clientes-title">
            <div class="clientes-block">

                <div class="text-center mb-4">
                    <span class="badge-custom-tag clientes-badge">
                        <i class="fas fa-handshake" aria-hidden="true"></i>
                        TRAYECTORIA CORPORATIVA
                    </span>

                    <h2 id="clientes-title" class="clientes-title">
                        Algunas <span>Organizaciones</span> atendidas
                    </h2>

                    <div class="section-divider"></div>

                    <p class="diferencia-subtitle">
                        Empresas líderes de banca, minería, industria, consumo y
                        servicios que confiaron en nosotros sus búsquedas más críticas.
                    </p>
                </div>

                <div class="clientes-carousel">
                    <div class="clientes-track" id="clientesTrack">

                        <div class="clientes-group">
                            <div class="cliente-logo"><img src="{{ asset('img/pacasmayo.webp') }}"
                                    alt="Cementos Pacasmayo" loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/bcp.webp') }}" alt="BCP"
                                    loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/jjc.webp') }}"
                                    alt="JJC Contratistas Generales" loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/ferreyros.webp') }}" alt="Ferreyros"
                                    loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/oltursa.webp') }}" alt="oltursa"
                                    loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/hermes.webp') }}"
                                    alt="hermes" loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/inkafarma.webp') }}" alt="inkafarma"
                                    loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/tasa.webp') }}"
                                    alt="tasa" loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/buenaventura.webp') }}" alt="buenaventura"
                                    loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/protisa.webp') }}"
                                    alt="protisa" loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/silvestre.webp') }}" alt="silvestre"
                                    loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/herbalife.webp') }}" alt="herbalife"
                                    loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/capon.webp') }}"
                                    alt="capon" loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/cencosud.webp') }}" alt="cencosud"
                                    loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/otto.webp') }}" alt="otto"
                                    loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/milpo.webp') }}" alt="milpo"
                                    loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/western.webp') }}"
                                    alt="western" loading="lazy"></div>
                            <div class="cliente-logo"><img src="{{ asset('img/mpm.webp') }}" alt="mpm"
                                    loading="lazy"></div>
                        </div>

                    </div>
                </div>

                <p class="clientes-note text-center">
                    <i class="fas fa-plus-circle" aria-hidden="true"></i> y muchas otras organizaciones
                </p>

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
         NAVEGACIÓN FLOTANTE — INTERACCIÓN Y ARRASTRE
         ========================================================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const floatingNav = document.getElementById('floatingNav');
            const toggle = document.getElementById('floatingNavToggle');
            const close = document.getElementById('floatingNavClose');
            const menu = document.getElementById('floatingNavMenu');

            if (!floatingNav || !toggle || !menu) {
                return;
            }

            const landscapeQuery =
                window.matchMedia(
                    '(orientation: landscape) and (max-height: 500px) and (max-width: 900px)'
                );

            let dragging = false;
            let moved = false;
            let pointerId = null;
            let startX = 0;
            let startY = 0;
            let startRight = 0;
            let startBottom = 0;
            let suppressClick = false;

            function isLandscapeMobile() {
                return landscapeQuery.matches;
            }

            function clamp(value, min, max) {
                return Math.min(Math.max(value, min), max);
            }

            function closeMenu() {
                floatingNav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                menu.setAttribute('aria-hidden', 'true');
            }

            function openMenu() {
                if (!isLandscapeMobile()) {
                    return;
                }

                floatingNav.classList.add('is-open');
                toggle.setAttribute('aria-expanded', 'true');
                menu.setAttribute('aria-hidden', 'false');
            }

            function resetFloatingPosition() {
                floatingNav.style.right = '';
                floatingNav.style.bottom = '';
                floatingNav.classList.remove('dragging');
                closeMenu();
            }

            function syncNavigationMode() {
                if (!isLandscapeMobile()) {
                    resetFloatingPosition();
                }
            }

            function toggleMenu(event) {

                if (suppressClick) {
                    suppressClick = false;
                    return;
                }

                if (!isLandscapeMobile()) {
                    return;
                }

                if (event) {
                    event.preventDefault();
                }

                if (floatingNav.classList.contains('is-open')) {
                    closeMenu();
                } else {
                    openMenu();
                }
            }

            toggle.addEventListener('click', toggleMenu);

            if (close) {
                close.addEventListener('click', function (event) {
                    event.preventDefault();
                    closeMenu();
                });
            }

            document.addEventListener('click', function (event) {

                if (!isLandscapeMobile()) {
                    return;
                }

                if (!floatingNav.contains(event.target)) {
                    closeMenu();
                }
            });

            /* -----------------------------------------------------
               Arrastre de la burbuja con mouse y pantalla táctil.
               ----------------------------------------------------- */

            toggle.addEventListener('pointerdown', function (event) {

                if (!isLandscapeMobile()) {
                    return;
                }

                pointerId = event.pointerId;
                dragging = true;
                moved = false;
                suppressClick = false;

                startX = event.clientX;
                startY = event.clientY;

                const rect = floatingNav.getBoundingClientRect();

                startRight =
                    window.innerWidth - rect.right;

                startBottom =
                    window.innerHeight - rect.bottom;

                if (toggle.setPointerCapture) {
                    toggle.setPointerCapture(pointerId);
                }

                floatingNav.classList.add('dragging');

                event.preventDefault();
            });

            toggle.addEventListener('pointermove', function (event) {

                if (
                    !dragging ||
                    event.pointerId !== pointerId ||
                    !isLandscapeMobile()
                ) {
                    return;
                }

                const deltaX =
                    event.clientX - startX;

                const deltaY =
                    event.clientY - startY;

                if (
                    Math.abs(deltaX) > 5 ||
                    Math.abs(deltaY) > 5
                ) {
                    moved = true;
                }

                if (!moved) {
                    return;
                }

                const width =
                    floatingNav.offsetWidth;

                const height =
                    floatingNav.offsetHeight;

                const nextRight = clamp(
                    startRight - deltaX,
                    8,
                    Math.max(
                        8,
                        window.innerWidth - width - 8
                    )
                );

                const nextBottom = clamp(
                    startBottom - deltaY,
                    8,
                    Math.max(
                        8,
                        window.innerHeight - height - 8
                    )
                );

                floatingNav.style.right =
                    nextRight + 'px';

                floatingNav.style.bottom =
                    nextBottom + 'px';

                event.preventDefault();
            });

            function finishDrag(event) {

                if (
                    !dragging ||
                    (
                        event &&
                        event.pointerId !== pointerId
                    )
                ) {
                    return;
                }

                dragging = false;

                floatingNav.classList.remove('dragging');

                if (moved) {
                    suppressClick = true;
                    closeMenu();
                }

                if (
                    event &&
                    toggle.hasPointerCapture &&
                    toggle.hasPointerCapture(event.pointerId)
                ) {
                    toggle.releasePointerCapture(event.pointerId);
                }

                pointerId = null;
            }

            toggle.addEventListener(
                'pointerup',
                finishDrag
            );

            toggle.addEventListener(
                'pointercancel',
                finishDrag
            );

            window.addEventListener('resize', function () {

                if (!isLandscapeMobile()) {
                    resetFloatingPosition();
                    return;
                }

                const rect =
                    floatingNav.getBoundingClientRect();

                const width =
                    floatingNav.offsetWidth;

                const height =
                    floatingNav.offsetHeight;

                if (rect.right > window.innerWidth - 8) {
                    floatingNav.style.right = '8px';
                }

                if (rect.bottom > window.innerHeight - 8) {
                    floatingNav.style.bottom = '8px';
                }

                if (rect.left < 8) {
                    floatingNav.style.right =
                        Math.max(
                            8,
                            window.innerWidth - width - 8
                        ) + 'px';
                }

                if (rect.top < 8) {
                    floatingNav.style.bottom =
                        Math.max(
                            8,
                            window.innerHeight - height - 8
                        ) + 'px';
                }
            });

            window.addEventListener(
                'orientationchange',
                function () {
                    setTimeout(
                        syncNavigationMode,
                        80
                    );
                }
            );

            if (landscapeQuery.addEventListener) {
                landscapeQuery.addEventListener(
                    'change',
                    syncNavigationMode
                );
            } else if (landscapeQuery.addListener) {
                landscapeQuery.addListener(
                    syncNavigationMode
                );
            }

            document.addEventListener(
                'keydown',
                function (event) {
                    if (event.key === 'Escape') {
                        closeMenu();
                    }
                }
            );

            menu.querySelectorAll('a').forEach(
                function (link) {
                    link.addEventListener(
                        'click',
                        function () {
                            closeMenu();
                        }
                    );
                }
            );

            syncNavigationMode();

        });

            document.addEventListener('DOMContentLoaded', function () {
        var track = document.getElementById('clientesTrack');
            if (!track) return;

            var group = track.querySelector('.clientes-group');
            if (!group) return;

            var clone = group.cloneNode(true);
            clone.setAttribute('aria-hidden', 'true');
            clone.querySelectorAll('img').forEach(function (img) {
                img.alt = '';
        });

            track.appendChild(clone);
    });

    </script>

    <!-- Efectos hover automáticos en móvil/táctil -->
    

    <script src="{{ asset('js/engineering-motion.js') }}"></script>
</body>

</html>
