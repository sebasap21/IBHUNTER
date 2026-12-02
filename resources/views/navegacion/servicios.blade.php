<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Servicios - IBHunters Executive Search</title>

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
            ESTILOS PERSONALIZADOS
        ========================================================= -->
    <link
        href="{{ asset('css/Nosotros/estilos.css') }}"
        rel="stylesheet"
    >

    <!-- =========================================================
         AOS - ANIMATE ON SCROLL
         ========================================================= -->
    

    <!-- =========================================================
         ESTILOS ESPECÍFICOS DE SERVICIOS
         ========================================================= -->
    

    <!-- Efectos hover automáticos en móvil/táctil -->
    

    <!-- Header y footer compartidos -->
    <link
        href="{{ asset('css/sitio-comun.css') }}"
        rel="stylesheet"
    >
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/engineering-system.css') }}" rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body id="servicios-page">

    <!-- =========================================================
         HEADER / NAVEGACIÓN INSTITUCIONAL
         ========================================================= -->
    <div class="servicios-header-wrapper" id="serviciosHeaderWrapper">
        @include('partials.header', ['active' => 'servicios'])
    </div>

    <!-- =========================================================
         MENÚ FLOTANTE — SOLO CELULAR HORIZONTAL
         ========================================================= -->
    <div class="servicios-floating-nav" id="serviciosFloatingNav">

        <button
            type="button"
            class="floating-nav-bubble"
            id="serviciosFloatingNavToggle"
            aria-label="Abrir menú de navegación"
            aria-expanded="false"
            aria-controls="serviciosFloatingNavMenu"
        >
            <span class="floating-nav-bubble-icon">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </span>
            <span class="floating-nav-bubble-pulse" aria-hidden="true"></span>
        </button>

        <div
            class="floating-nav-menu"
            id="serviciosFloatingNavMenu"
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
                    id="serviciosFloatingNavClose"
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

                <a
                    href="{{ route('servicios') }}"
                    class="active"
                    aria-current="page"
                >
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

                <a href="{{ route('contacto') }}">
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
            class="servicios-section servicios-methodology-hero"
            id="servicios"
            aria-labelledby="serviciosMethodologyTitle"
        >
            <div class="container">
                <div class="servicios-methodology-layout">
                    <div class="servicios-methodology-copy">
                        <span class="servicios-methodology-badge"><span aria-hidden="true"></span> Metodolog&iacute;a dual de adquisici&oacute;n de talento</span>
                        <h1 id="serviciosMethodologyTitle">Modelos de b&uacute;squeda dise&ntilde;ados para resolver desaf&iacute;os operacionales complejos</h1>
                        <p>Diferenciamos con rigor metodol&oacute;gico la b&uacute;squeda de perfiles t&eacute;cnicos ultraespecializados de la atracci&oacute;n confidencial de gobernanza, alta direcci&oacute;n y liderazgo de impacto.</p>
                    </div>
                    <nav class="servicios-methodology-links" aria-label="Nuestros modelos de búsqueda">
                        <a class="servicios-methodology-link servicios-methodology-link--specialized" href="{{ route('serviciodi') }}#talento-especializado">
                            <i class="fas fa-drafting-compass" aria-hidden="true"></i> Talento especializado
                        </a>
                        <a class="servicios-methodology-link servicios-methodology-link--executive" href="{{ route('serviciodi') }}#executive-search">
                            <i class="fas fa-building" aria-hidden="true"></i> Executive Search
                        </a>
                    </nav>
                </div>
            </div>
        </section>

        <section
            class="servicios-section servicios-operational-section"
            aria-labelledby="serviciosOperationalTitle"
        >
            <div class="container">
                <div class="servicios-operational-overview">
                    <div class="servicios-operational-copy">
                        <div class="servicios-operational-kicker">
                            <span>L&iacute;nea t&eacute;cnica y operativa</span>
                            <span class="servicios-operational-unit">Unidad 01 / Nicho Escaso</span>
                        </div>
                        <h2 id="serviciosOperationalTitle">Headhunting de posiciones altamente especializadas.</h2>
                        <p>Perfiles t&eacute;cnicos, cient&iacute;ficos, comerciales o regulatorios de dif&iacute;cil acceso. Activamos mapeo intensivo de mercado, escalamientos din&aacute;micos de reclutadores en paralelo y rigurosa validaci&oacute;n t&eacute;cnica por pares sectoriales.</p>
                    </div>

                    <div class="servicios-operational-metrics" aria-label="Indicadores del modelo especializado">
                        <article class="servicios-operational-metric animate-sway">
                            <div class="servicios-operational-metric-top">
                                <i class="fas fa-project-diagram" aria-hidden="true"></i>
                                <span>Despliegue</span>
                            </div>
                            <h3>10 Reclutadores</h3>
                            <p>C&eacute;lula paralela simult&aacute;nea en semana 1 de mapeo intensivo.</p>
                        </article>
                        <article class="servicios-operational-metric animate-sway">
                            <div class="servicios-operational-metric-top">
                                <i class="far fa-clock" aria-hidden="true"></i>
                                <span>Velocidad cr&iacute;tica</span>
                            </div>
                            <h3>D&iacute;a 15</h3>
                            <p>Shortlist validada de 3 a 7 candidatos calibrados.</p>
                        </article>
                    </div>
                </div>

                <div class="servicios-operational-pillars">
                    <h3 class="servicios-operational-pillars-title">Pilares operativos del modelo especializado</h3>
                    <div class="servicios-operational-grid">
                        <article class="servicios-operational-card">
                            <span class="servicios-operational-card-icon"><i class="fas fa-bullseye" aria-hidden="true"></i></span>
                            <h4>Mapeo Intensivo</h4>
                            <p>Barrido exhaustivo del ecosistema objetivo y mapeo de empresas directas.</p>
                        </article>
                        <article class="servicios-operational-card">
                            <span class="servicios-operational-card-icon"><i class="fas fa-microscope" aria-hidden="true"></i></span>
                            <h4>Nichos Escasos</h4>
                            <p>Atracci&oacute;n pasiva en perfiles con oferta de candidatos menor al 2% en el mercado.</p>
                        </article>
                        <article class="servicios-operational-card">
                            <span class="servicios-operational-card-icon"><i class="far fa-list-alt" aria-hidden="true"></i></span>
                            <h4>Filtros de Pares</h4>
                            <p>Evaluaci&oacute;n t&eacute;cnica cruzada conducida con especialistas activos en la industria.</p>
                        </article>
                        <article class="servicios-operational-card">
                            <span class="servicios-operational-card-icon"><i class="far fa-check-circle" aria-hidden="true"></i></span>
                            <h4>Validaci&oacute;n Rigurosa</h4>
                            <p>Comprobaci&oacute;n de patentes, certificaciones internacionales y track record real.</p>
                        </article>
                        <article class="servicios-operational-card">
                            <span class="servicios-operational-card-icon"><i class="fas fa-tachometer-alt" aria-hidden="true"></i></span>
                            <h4>Fuerza Escalable</h4>
                            <p>L&iacute;nea variable de analistas asignados seg&uacute;n la complejidad del perfil requerido.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section
            class="servicios-section servicios-timeline-section"
            aria-labelledby="serviciosTimelineTitle"
        >
            <div class="container">
                <div class="servicios-timeline-panel">
                    <div class="servicios-timeline-heading">
                        <div>
                            <span class="servicios-timeline-eyebrow">Cronograma operacional de alto desempe&ntilde;o</span>
                            <h2 id="serviciosTimelineTitle">Infograf&iacute;a del Proceso y Despliegue Temporal (D&iacute;a 1 al D&iacute;a 15)</h2>
                        </div>
                        <span class="servicios-timeline-status"><span aria-hidden="true"></span> Pipeline activo en tiempo real</span>
                    </div>

                    <div class="servicios-timeline-grid">
                        <article class="servicios-timeline-card">
                            <div class="servicios-timeline-card-top">
                                <span class="servicios-timeline-number">01</span>
                                <span class="servicios-timeline-phase">Semana 1</span>
                            </div>
                            <h3>Activaci&oacute;n Intensiva</h3>
                            <p>Despliegue de hasta 10 reclutadores en paralelo trabajando en el mapeo inicial simult&aacute;neo.</p>
                            <div class="servicios-timeline-card-detail"><i class="fas fa-user-tie" aria-hidden="true"></i> Barrido de 120+ contactos</div>
                        </article>

                        <article class="servicios-timeline-card">
                            <div class="servicios-timeline-card-top">
                                <span class="servicios-timeline-number">02</span>
                                <span class="servicios-timeline-phase">Hito Intermedio</span>
                            </div>
                            <h3>Corte de Resultados</h3>
                            <p>Medici&oacute;n de ratios de conversi&oacute;n, tasa de descarte y respuesta activa de candidatos pasivos.</p>
                            <div class="servicios-timeline-card-detail"><i class="fas fa-chart-line" aria-hidden="true"></i> Calibraci&oacute;n de perfil</div>
                        </article>

                        <article class="servicios-timeline-card">
                            <div class="servicios-timeline-card-top">
                                <span class="servicios-timeline-number">03</span>
                                <span class="servicios-timeline-phase">Semana 2</span>
                            </div>
                            <h3>Foco Especializado</h3>
                            <p>Filtrado t&eacute;cnico profundo y entrevistas estructuradas por competencias espec&iacute;ficas del rol.</p>
                            <div class="servicios-timeline-card-detail"><i class="fas fa-flask" aria-hidden="true"></i> Evaluaci&oacute;n por expertos</div>
                        </article>

                        <article class="servicios-timeline-card">
                            <div class="servicios-timeline-card-top">
                                <span class="servicios-timeline-number">04</span>
                                <span class="servicios-timeline-phase">Ajuste Continuo</span>
                            </div>
                            <h3>Escalamiento Din&aacute;mico</h3>
                            <p>Siguiente decisi&oacute;n t&aacute;ctica: redistribuci&oacute;n de recursos seg&uacute;n la tasa de absorci&oacute;n del mercado.</p>
                            <div class="servicios-timeline-card-detail"><i class="fas fa-sliders-h" aria-hidden="true"></i> Agilidad operativa</div>
                        </article>

                        <article class="servicios-timeline-card">
                            <div class="servicios-timeline-card-top">
                                <span class="servicios-timeline-number">05</span>
                                <span class="servicios-timeline-phase">D&iacute;a 15</span>
                            </div>
                            <h3>Shortlist Validada</h3>
                            <p>Presentaci&oacute;n formal de una terna o shortlist calibrada de 3 a 7 candidatos con inter&eacute;s confirmado.</p>
                            <div class="servicios-timeline-card-detail"><i class="fas fa-tasks" aria-hidden="true"></i> Cuadro comparativo</div>
                        </article>
                    </div>

                    <div class="servicios-timeline-commitment">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        <p><strong>Compromiso IBHUNTER:</strong> Todos los candidatos cuentan con disponibilidad real, bandas salariales alineadas y expediente curricular autenticado.</p>
                        <a href="{{ route('contacto') }}">Solicitar perfil t&eacute;cnico</a>
                    </div>
                </div>
            </div>
        </section>

        <section
            class="servicios-section servicios-executive-section"
            aria-labelledby="serviciosExecutiveTitle"
        >
            <div class="container">
                <div class="servicios-executive-overview">
                    <div class="servicios-executive-copy">
                        <div class="servicios-executive-kicker">
                            <span>Alta direcci&oacute;n &amp; gobernanza</span>
                            <span class="servicios-executive-unit">Unidad 02 / Strategic Search</span>
                        </div>
                        <h2 id="serviciosExecutiveTitle">Headhunting ejecutivo: de jefaturas a gerencias.</h2>
                        <p>B&uacute;squeda selectiva y estrictamente confidencial. Atracci&oacute;n de liderazgo estrat&eacute;gico, evaluaci&oacute;n ejecutiva multidimensional, chequeo exhaustivo de referencias 360&deg; y acompa&ntilde;amiento de onboarding directivo.</p>
                    </div>

                    <div class="servicios-executive-benefits" aria-label="Beneficios del modelo ejecutivo">
                        <article class="servicios-executive-benefit animate-pop">
                            <i class="fas fa-user-shield" aria-hidden="true"></i>
                            <div>
                                <h3>Confidencialidad Absoluta</h3>
                                <p>Protecci&oacute;n rigurosa de marca y trayectoria de reserva mutua.</p>
                            </div>
                        </article>
                        <article class="servicios-executive-benefit animate-pop">
                            <i class="fas fa-award" aria-hidden="true"></i>
                            <div>
                                <h3>Garant&iacute;a de Reemplazo</h3>
                                <p>Cobertura extendida durante el periodo de adaptaci&oacute;n y consolidaci&oacute;n.</p>
                            </div>
                        </article>
                    </div>
                </div>

                <div class="servicios-executive-structure">
                    <div class="servicios-executive-structure-heading">
                        <h3>ESTRUCTURA ORGANIZACIONAL</h3>
                        <p>Niveles de Mandato Atendidos</p>
                        <span>Mapeo segmentado por jerarqu&iacute;a y peso en la cuenta de resultados corporativa</span>
                    </div>

                    <div class="servicios-executive-grid">
                        <article class="servicios-executive-card">
                            <div class="servicios-executive-card-head">
                                <span>C-Suite &amp; gerencias</span>
                                <i class="fas fa-trophy" aria-hidden="true"></i>
                            </div>
                            <h4>Gerentes</h4>
                            <p>Liderazgo del impacto directo sobre la estrategia y gobernanza de la compa&ntilde;&iacute;a.</p>
                            <ul>
                                <li>Gerencia General &amp; Country Manager</li>
                                <li>Gerencia de Operaciones &amp; Supply</li>
                                <li>Gerencia de Finanzas (CFO) &amp; Legal</li>
                                <li>Gerencia de Planta, Minería &amp; Proyectos</li>
                            </ul>
                            <div class="servicios-executive-card-footer">
                                <span>Enfoque</span>
                                <strong>Headhunting Discreto</strong>
                            </div>
                        </article>

                        <article class="servicios-executive-card">
                            <div class="servicios-executive-card-head">
                                <span>Nivel táctico senior</span>
                                <i class="fas fa-sitemap" aria-hidden="true"></i>
                            </div>
                            <h4>Subgerentes</h4>
                            <p>Articulaci&oacute;n entre la direcci&oacute;n estrat&eacute;gica y la ejecuci&oacute;n operativa territorial.</p>
                            <ul>
                                <li>L&iacute;deres de Divisi&oacute;n &amp; Nuevos Negocios</li>
                                <li>Subdirecci&oacute;n T&eacute;cnica &amp; Regulaci&oacute;n</li>
                                <li>Subgerencia Comercial &amp; Cuentas Clave</li>
                                <li>Subgerencia Regional de Productos</li>
                            </ul>
                            <div class="servicios-executive-card-footer">
                                <span>Enfoque</span>
                                <strong>Capacidad de Escalamiento</strong>
                            </div>
                        </article>

                        <article class="servicios-executive-card">
                            <div class="servicios-executive-card-head">
                                <span>L&iacute;nea operativa cr&iacute;tica</span>
                                <i class="fas fa-user-tag" aria-hidden="true"></i>
                            </div>
                            <h4>Jefes</h4>
                            <p>Jefaturas funcionales clave donde el know-how t&eacute;cnico determina la continuidad.</p>
                            <ul>
                                <li>Jefatura de Operaciones Log&iacute;stica</li>
                                <li>Jefatura de Mantenimiento &amp; Infraestructura</li>
                                <li>Jefatura de Control de Gesti&oacute;n &amp; TI</li>
                                <li>Jefatura de Seguridad y Medio Ambiente (SSOMA)</li>
                            </ul>
                            <div class="servicios-executive-card-footer">
                                <span>Enfoque</span>
                                <strong>Alineaci&oacute;n Metodol&oacute;gica</strong>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section
            class="servicios-section servicios-process-section"
            aria-labelledby="serviciosProcessTitle"
        >
            <div class="container">
                <div class="servicios-process-heading">
                    <div>
                        <span class="servicios-process-eyebrow">Proceso riguroso</span>
                        <h2 id="serviciosProcessTitle">Las 4 Etapas del Executive Search</h2>
                        <p>Una trayectoria metodol&oacute;gica dise&ntilde;ada para resguardar la reputaci&oacute;n de nuestros clientes y asegurar el &eacute;xito a largo plazo del l&iacute;der incorporado.</p>
                    </div>
                </div>

                <div class="servicios-process-grid">
                    <article class="servicios-process-card servicios-process-card--rose">
                        <div class="servicios-process-card-top">
                            <span class="servicios-process-number">01</span>
                            <i class="fas fa-bullseye" aria-hidden="true"></i>
                        </div>
                        <h3>Alineamiento del Perfil</h3>
                        <p>Comprensi&oacute;n exhaustiva del mandato, din&aacute;mica del Directorio, cultura de la organizaci&oacute;n y m&eacute;tricas cuantitativas que determinar&aacute;n el &eacute;xito del cargo.</p>
                        <div class="servicios-process-detail">
                            <i class="far fa-eye" aria-hidden="true"></i>
                            <span>Inmersi&oacute;n con Stakeholders</span>
                        </div>
                    </article>

                    <article class="servicios-process-card servicios-process-card--blue">
                        <div class="servicios-process-card-top">
                            <span class="servicios-process-number">02</span>
                            <i class="fas fa-users-cog" aria-hidden="true"></i>
                        </div>
                        <h3>Red y Mapeo del Dirigido</h3>
                        <p>Abordaje estricto; cartera de candidatos ejecutivos confidencial a exponer su marca. Activaci&oacute;n de relaciones clave con relaciones del ecosistema Grupo IBCORP.</p>
                        <div class="servicios-process-detail">
                            <i class="fas fa-lock" aria-hidden="true"></i>
                            <span>100% Blindaje y Discreci&oacute;n</span>
                        </div>
                    </article>

                    <article class="servicios-process-card servicios-process-card--sky">
                        <div class="servicios-process-card-top">
                            <span class="servicios-process-number">03</span>
                            <i class="fas fa-user-check" aria-hidden="true"></i>
                        </div>
                        <h3>Assessment y Referencias</h3>
                        <p>Evaluaci&oacute;n psicom&eacute;trica avanzada, 7 culturales, estilos de liderazgo bajo est&aacute;ndares y chequeos exhaustivos 360&deg; no filtrados en el CV.</p>
                        <div class="servicios-process-detail">
                            <i class="far fa-clipboard" aria-hidden="true"></i>
                            <span>Evaluaci&oacute;n 360 Grados</span>
                        </div>
                    </article>

                    <article class="servicios-process-card servicios-process-card--pink">
                        <div class="servicios-process-card-top">
                            <span class="servicios-process-number">04</span>
                            <i class="fas fa-handshake" aria-hidden="true"></i>
                        </div>
                        <h3>Incorporaci&oacute;n y Onboarding</h3>
                        <p>Acompa&ntilde;amiento en el cierre de la oferta, mediaci&oacute;n de expectativas y seguimiento mensual para asegurar durante todo el periodo de garant&iacute;a.</p>
                        <div class="servicios-process-detail">
                            <i class="fas fa-check-circle" aria-hidden="true"></i>
                            <span>Soporte de Integraci&oacute;n</span>
                        </div>
                    </article>
                </div>

                <div class="servicios-process-options">
                    <div class="servicios-process-options-heading">
                        <h3>&iquest;Cu&aacute;l modelo responde mejor a su necesidad?</h3>
                        <a href="{{ route('contacto') }}">Gu&iacute;a corporativa</a>
                    </div>

                    <div class="servicios-process-options-grid">
                        <article class="servicios-process-option servicios-process-option--specialized">
                            <h4><span aria-hidden="true"></span>Elija IBHUNTERS Especializados si:</h4>
                            <ul>
                                <li>Necesita perfiles t&eacute;cnicos de dif&iacute;cil localizaci&oacute;n en el mercado local o regional.</li>
                                <li>El factor tiempo es apremiante y requiere un despliegue intensivo de 10 reclutadores.</li>
                                <li>El &eacute;xito depende de certificaciones t&eacute;cnicas estrictas y experiencia de campo del candidato.</li>
                            </ul>
                            <a href="{{ route('serviciodi') }}#talento-especializado">Iniciar requerimiento t&eacute;cnico <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        </article>

                        <article class="servicios-process-option servicios-process-option--executive">
                            <h4><span aria-hidden="true"></span>Elija Executive Search si:</h4>
                            <ul>
                                <li>Se trata de una posici&oacute;n de jefatura, subgerencia o gerencia de alto impacto.</li>
                                <li>El proceso exige confidencialidad absoluta (ejemplos: reemplazos o expansión).</li>
                                <li>El fit cultural, visi&oacute;n de negocio y referencias 360&deg; son prioritarios.</li>
                            </ul>
                            <a href="{{ route('serviciodi') }}#executive-search">Iniciar b&uacute;squeda ejecutiva <i class="fas fa-arrow-right" aria-hidden="true"></i></a>
                        </article>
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
    


    <!-- Efectos hover automáticos en móvil/táctil -->
    
    <script src="{{ asset('js/engineering-motion.js') }}"></script>
</body>
</html>

    <script>
    (function () {
        function initServiciosFloatingNav() {
            const nav = document.getElementById('serviciosFloatingNav');
            const bubble = document.getElementById('serviciosFloatingNavToggle');
            const menu = document.getElementById('serviciosFloatingNavMenu');
            const close = document.getElementById('serviciosFloatingNavClose');

            if (!nav || !bubble || !menu) {
                return;
            }

            let dragging = false;
            let moved = false;
            let startX = 0;
            let startY = 0;
            let originX = 0;
            let originY = 0;

            function isLandscapeMobile() {
                return window.matchMedia(
                    '(orientation: landscape) and (max-height: 500px) and (max-width: 900px)'
                ).matches;
            }

            function positionMenu() {
                if (!isLandscapeMobile()) {
                    return;
                }

                const rect = bubble.getBoundingClientRect();
                const menuWidth = Math.min(270, window.innerWidth - 20);
                const gap = 12;

                let left = rect.right + gap;

                if (left + menuWidth > window.innerWidth - 10) {
                    left = rect.left - menuWidth - gap;
                }

                left = Math.max(10, left);

                const menuHeight = menu.offsetHeight || 280;
                const centerY = rect.top + rect.height / 2;
                const halfHeight = menuHeight / 2;

                let top = centerY;

                if (halfHeight + 8 <= window.innerHeight - halfHeight - 8) {
                    top = Math.max(
                        halfHeight + 8,
                        Math.min(
                            window.innerHeight - halfHeight - 8,
                            centerY
                        )
                    );
                } else {
                    top = window.innerHeight / 2;
                }

                menu.style.setProperty(
                    '--servicios-menu-left',
                    left + 'px'
                );

                menu.style.setProperty(
                    '--servicios-menu-top',
                    top + 'px'
                );
            }

            function openMenu() {
                positionMenu();

                nav.classList.add('open');

                bubble.setAttribute(
                    'aria-expanded',
                    'true'
                );

                menu.setAttribute(
                    'aria-hidden',
                    'false'
                );
            }

            function closeMenu() {
                nav.classList.remove('open');

                bubble.setAttribute(
                    'aria-expanded',
                    'false'
                );

                menu.setAttribute(
                    'aria-hidden',
                    'true'
                );
            }

            bubble.addEventListener('pointerdown', function (event) {
                if (!isLandscapeMobile()) {
                    return;
                }

                dragging = true;
                moved = false;

                startX = event.clientX;
                startY = event.clientY;

                const rect = bubble.getBoundingClientRect();

                originX = rect.left;
                originY = rect.top;

                if (bubble.setPointerCapture) {
                    bubble.setPointerCapture(event.pointerId);
                }
            });

            bubble.addEventListener('pointermove', function (event) {
                if (!dragging || !isLandscapeMobile()) {
                    return;
                }

                const dx = event.clientX - startX;
                const dy = event.clientY - startY;

                if (
                    Math.abs(dx) > 5 ||
                    Math.abs(dy) > 5
                ) {
                    moved = true;
                }

                if (!moved) {
                    return;
                }

                const bubbleWidth = bubble.offsetWidth;
                const bubbleHeight = bubble.offsetHeight;

                const x = Math.max(
                    8,
                    Math.min(
                        window.innerWidth - bubbleWidth - 8,
                        originX + dx
                    )
                );

                const y = Math.max(
                    8,
                    Math.min(
                        window.innerHeight - bubbleHeight - 8,
                        originY + dy
                    )
                );

                bubble.style.left = x + 'px';
                bubble.style.top = y + 'px';
                bubble.style.transform = 'none';

                if (nav.classList.contains('open')) {
                    positionMenu();
                }
            });

            bubble.addEventListener('pointerup', function (event) {
                if (!dragging) {
                    return;
                }

                dragging = false;

                if (bubble.releasePointerCapture) {
                    try {
                        bubble.releasePointerCapture(event.pointerId);
                    } catch (error) {}
                }

                if (!moved) {
                    if (nav.classList.contains('open')) {
                        closeMenu();
                    } else {
                        openMenu();
                    }
                }
            });

            bubble.addEventListener('pointercancel', function () {
                dragging = false;
                moved = false;
            });

            if (close) {
                close.addEventListener('click', closeMenu);
            }

            document.addEventListener('pointerdown', function (event) {
                if (
                    nav.classList.contains('open') &&
                    !nav.contains(event.target)
                ) {
                    closeMenu();
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeMenu();
                }
            });

            window.addEventListener('resize', function () {
                if (!isLandscapeMobile()) {
                    closeMenu();

                    bubble.style.left = '';
                    bubble.style.top = '';
                    bubble.style.transform = '';

                    return;
                }

                if (nav.classList.contains('open')) {
                    positionMenu();
                }
            });

            window.addEventListener('orientationchange', function () {
                setTimeout(function () {
                    if (!isLandscapeMobile()) {
                        closeMenu();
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
            document.addEventListener(
                'DOMContentLoaded',
                initServiciosFloatingNav
            );
        } else {
            initServiciosFloatingNav();
        }
    })();
    </script>

