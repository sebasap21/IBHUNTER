<!doctype html>

<html lang="es">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Nosotros - IBHunters Executive Search</title>
    <!-- =========================================================
        BOOTSTRAP
    ========================================================= -->

    <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- =========================================================
    FONT AWESOME
        ========================================================= -->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
          rel="stylesheet">

    <!-- =========================================================
         ESTILOS PERSONALIZADOS
         ========================================================= -->

    <link href="{{ asset('css/Nosotros/estilos.css') }}" rel="stylesheet">

    <!-- =========================================================
         AOS
         ========================================================= -->

    

    <!-- =========================================================
         ESTILOS DE LA PÁGINA
         ========================================================= -->

    

    <!-- Efectos hover automáticos en móvil/táctil -->
    
    <!-- Header y footer compartidos -->
    <link href="{{ asset('css/sitio-comun.css') }}"
          rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/engineering-system.css') }}" rel="stylesheet">
    <link href="{{ asset('css/nosotros-secciones/estilos.css') }}" rel="stylesheet">
    <link href="{{ asset('css/nosotros-directiva.css') }}" rel="stylesheet">
    <link href="{{ asset('css/Nosotros/nosotros-hero.css') }}" rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body id="nosotros-page">

    <!-- =========================================================
         HEADER / NAVEGACIÓN
         ========================================================= -->

    <div class="nosotros-header-wrapper" id="nosotrosHeaderWrapper">
        @include('partials.header', ['active' => 'nosotros'])
    </div>

    <!-- =========================================================
         MENÚ FLOTANTE — SOLO CELULAR HORIZONTAL
         ========================================================= -->
    <div class="nosotros-floating-nav" id="nosotrosFloatingNav">
        <button type="button"
                class="floating-nav-bubble"
                id="nosotrosFloatingNavToggle"
                aria-label="Abrir menú de navegación"
                aria-expanded="false"
                aria-controls="nosotrosFloatingNavMenu">
            <span class="floating-nav-bubble-icon">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </span>
            <span class="floating-nav-bubble-pulse" aria-hidden="true"></span>
        </button>

        <div class="floating-nav-menu"
                id="nosotrosFloatingNavMenu"
                aria-hidden="true">
            <div class="floating-nav-menu-head">
                <div>
                    <small>NAVEGACIÓN</small>
                    <strong>IBHunters</strong>
                </div>
                <button type="button"
                        class="floating-nav-close"
                        id="nosotrosFloatingNavClose"
                        aria-label="Cerrar menú">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <nav class="floating-nav-links" aria-label="Navegación principal">
                <a href="{{ route('home') }}">
                    <i class="fas fa-home" aria-hidden="true"></i><span>Inicio</span>
                </a>
                <a href="{{ route('nosotros') }}"
                    class="active"
                    aria-current="page">
                    <i class="fas fa-building" aria-hidden="true"></i><span>Nosotros</span>
                </a>
                <a href="{{ route('servicios') }}">
                    <i class="fas fa-layer-group" aria-hidden="true"></i><span>Servicios</span>
                </a>
                <a href="{{ route('metodologia') }}">
                    <i class="fas fa-route" aria-hidden="true"></i><span>Metodología</span>
                </a>
                <a href="{{ route('diferencia') }}">
                    <i class="fas fa-chart-line" aria-hidden="true"></i><span>Diferencia</span>
                </a>
                <a href="{{ route('contacto') }}">
                    <i class="fas fa-envelope" aria-hidden="true"></i><span>Contacto</span>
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

        <!-- =========================================================
            SECCIÓN 1: HERO INSTITUCIONAL SPLIT
            ========================================================= -->
        <section
            id="nosotros"
            class="nos-hero"
            aria-labelledby="nosotros-institucional-title"
        >
            <svg class="nos-hero-svg-defs" aria-hidden="true" focusable="false">
                <defs>
                    <clipPath id="nosHeroCurve" clipPathUnits="objectBoundingBox">
                        <path d="M0,0 L0.98,0 C0.84,0.28 0.84,0.72 0.98,1 L0,1 Z" />
                    </clipPath>
                </defs>
            </svg>

            <!-- Lado Derecho: Imagen paso6.webp -->
            <div class="nos-hero-media">
                <img src="{{ asset('img/paso6.webp') }}" alt="IBHunters - Executive Search y Specialized Search">
                <div class="nos-hero-media-overlay" aria-hidden="true"></div>
            </div>

            <!-- Lado Izquierdo: Contenido con desvanecido blanco a rojo -->
            <div class="nos-hero-panel-wrap">
                <div class="nos-hero-panel-bg" aria-hidden="true"></div>

                <div class="nos-hero-content">
                    <span class="nos-hero-eyebrow">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        INSTITUCIONAL
                    </span>

                    <h1 id="nosotros-institucional-title" class="nos-hero-title">
                        Expertos en <span>Executive Search</span> y <span>Specialized Search</span>
                    </h1>

                    <p class="nos-hero-text">
                        IBhunters es una unidad de negocio de
                        IBCorp que cuenta con más de 10 años de
                        experiencia gestionando procesos de
                        <span class="palabra-animada">
                            Reclutamiento Especializado
                        </span>
                        y
                        <span class="palabra-animada">
                            Headhunting Ejecutivo
                        </span>.
                    </p>

                    <p class="nos-hero-text">
                        Nuestra experiencia nos permite realizar
                        con éxito búsquedas de Ejecutivos de
                        diversos niveles directivos,
                        Profesionales Sénior, Posiciones de
                        diversas especialidades de la Ingeniería
                        y posiciones altamente calificadas.

                        Contamos con dos servicios: IBHunter Especializados,
                        enfocado en perfiles técnicos, científicos, comerciales y
                        regulatorios de difícil acceso; e IBHunter Executive Search,
                        orientado a la búsqueda de jefes, subgerentes y gerentes.
                    </p>

                    <div class="nos-hero-actions">
                        <a href="{{ route('contacto') }}" class="nos-hero-btn nos-hero-btn--primary">Conversemos</a>
                        <a href="{{ route('serviciodi') }}" class="nos-hero-btn nos-hero-btn--secondary">
                            Conoce nuestros servicios <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
            SECCI&#xD3;N 2: INTELIGENCIA DIRECTIVA
            ========================================================= -->
        <section
            id="nosotros-esencia"
            class="nosotros-directiva-section"
            aria-labelledby="nosotros-esencia-title"
        >
            <div class="nosotros-directiva-layout">
                <div class="nosotros-directiva-copy">
                    <p class="nosotros-directiva-kicker"><span aria-hidden="true"></span> Inteligencia directiva</p>
                    <h2 id="nosotros-esencia-title">No procesamos curr&#xED;culums. Desactivamos riesgos operacionales.</h2>
                    <p class="nosotros-directiva-description">IBHUNTER no utiliza procedimientos gen&#xE9;ricos ni filtros masivos de portales de empleo. Entendemos el lenguaje del negocio, las matrices de parada operacional y el impacto que causa una vacante desatendida en proyectos de infraestructura, faenas mineras, complejos industriales o directorios corporativos.</p>
                    <aside class="nosotros-directiva-callout">
                        <h3><i class="fas fa-bullseye" aria-hidden="true"></i> Mapeo Confidencial de Talento Pasivo</h3>
                        <p>El 91% de los perfiles que colocamos no est&#xE1;n buscando activamente trabajo. Son l&#xED;deres con contratos vigentes y desempe&#xF1;o comprobado, alcanzados &#xFA;nicamente mediante redes corporativas cerradas e inteligencia estrat&#xE9;gica.</p>
                    </aside>
                </div>

                <div class="nosotros-directiva-grid" aria-label="Ventajas de nuestra inteligencia directiva">
                    <article class="nosotros-directiva-card animate-pop">
                        <span class="nosotros-directiva-icon nosotros-directiva-icon--dark" aria-hidden="true"><i class="fas fa-chart-bar"></i></span>
                        <h3>Cero Desconexi&#xF3;n T&#xE9;cnica</h3>
                        <p>Nuestros consultores han gestionado balances, auditor&#xED;as y cronogramas de obra, hablando de t&#xFA; a t&#xFA; con directores de operaciones.</p>
                    </article>
                    <article class="nosotros-directiva-card animate-pop">
                        <span class="nosotros-directiva-icon nosotros-directiva-icon--red" aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
                        <h3>Mitigaci&#xF3;n de Paradas</h3>
                        <p>Una semana de vacancia en un rol cr&#xED;tico cuesta m&#xE1;s que todo el proceso de headhunting. Actuamos con velocidad de comando.</p>
                    </article>
                    <article class="nosotros-directiva-card animate-pop">
                        <span class="nosotros-directiva-icon nosotros-directiva-icon--blue" aria-hidden="true"><i class="fas fa-lock"></i></span>
                        <h3>Blindaje &amp; Discreci&#xF3;n</h3>
                        <p>Procesos herm&#xE9;ticos de confidencialidad para transiciones sensibles, sucesiones de gerencia general y desvinculaciones programadas.</p>
                    </article>
                    <article class="nosotros-directiva-card animate-pop">
                        <span class="nosotros-directiva-icon nosotros-directiva-icon--gray" aria-hidden="true"><i class="fas fa-user-shield"></i></span>
                        <h3>Validaci&#xF3;n de Car&#xE1;cter</h3>
                        <p>Auditamos la templanza, la resiliencia ante contingencias y la compatibilidad &#xE9;tica con el consejo directivo y los accionistas.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- =========================================================
            SECCIÓN 3: RESPALDO Y VENTAJA COMPETITIVA
            ========================================================= -->
        <section
            id="nosotros-respaldo"
            class="nosotros-respaldo-section"
            aria-labelledby="nosotros-respaldo-title"
        >
            <div class="nosotros-respaldo-layout">
                <figure class="nosotros-respaldo-media animate-pop">
                    <img src="{{ asset('img/torre40piso.webp') }}" alt="Torre corporativa de Grupo IBCORP" loading="lazy" width="1200" height="900">
                </figure>

                <div class="nosotros-respaldo-copy">
                    <p class="nosotros-respaldo-kicker"><i class="fas fa-landmark" aria-hidden="true"></i> Ecosistema empresarial</p>
                    <h2 id="nosotros-respaldo-title">El respaldo estratégico y la solvencia de Grupo IBCORP.</h2>
                    <p class="nosotros-respaldo-description">IBHUNTER no opera de forma aislada. Como división especializada de Grupo IBCORP, combinamos la agilidad táctica de una boutique de executive search con el peso institucional y las redes de contacto consolidadas durante casi dos décadas de liderazgo multisectorial.</p>

                    <div class="nosotros-respaldo-grid">
                        <article class="nosotros-respaldo-card animate-pop">
                            <span class="nosotros-respaldo-icon" aria-hidden="true"><i class="fas fa-trophy"></i></span>
                            <div>
                                <h3>Gobernanza &amp; Cumplimiento</h3>
                                <p>Políticas estrictas de compliance, anticorrupción y confidencialidad avaladas por el corporate.</p>
                            </div>
                        </article>
                        <article class="nosotros-respaldo-card animate-pop">
                            <span class="nosotros-respaldo-icon" aria-hidden="true"><i class="fas fa-globe-americas"></i></span>
                            <div>
                                <h3>Red Panregional</h3>
                                <p>Capacidad de ejecución transfronteriza y vinculación directa con mercados clave en América Latina.</p>
                            </div>
                        </article>
                        <article class="nosotros-respaldo-card animate-pop">
                            <span class="nosotros-respaldo-icon" aria-hidden="true"><i class="fas fa-coins"></i></span>
                            <div>
                                <h3>Estabilidad Financiera</h3>
                                <p>Sostenibilidad operacional garantizada con contratos continuos consolidados y longevidad del negocio.</p>
                            </div>
                        </article>
                        <article class="nosotros-respaldo-card animate-pop">
                            <span class="nosotros-respaldo-icon" aria-hidden="true"><i class="fas fa-snowflake"></i></span>
                            <div>
                                <h3>Sinergia Multisectorial</h3>
                                <p>Acceso a conocimiento sectorial acumulado en infraestructura, minería, finanzas y servicios.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
            SECCIÓN 4: ESPECIALIZACIÓN SECTORIAL
            ========================================================= -->
        <section
            id="nosotros-sectores"
            class="nosotros-content-section nosotros-expertise-section"
            aria-labelledby="nosotrosExpertiseTitle"
        >
            <div class="container">
                <header class="nosotros-expertise-heading">
                    <div class="nosotros-expertise-intro">
                        <p class="nosotros-expertise-kicker"><i class="fas fa-layer-group" aria-hidden="true"></i> Especializaci&oacute;n vertical</p>
                        <h2 id="nosotrosExpertiseTitle">Conocimiento sectorial profundo.</h2>
                        <p class="nosotros-expertise-description">Cada industria tiene su propio vocabulario, sus cuellos de botella y su perfil de liderazgo indispensable. Nuestros consultores dominan sus din&aacute;micas particulares.</p>
                    </div>
                    <p class="nosotros-expertise-count"><span aria-hidden="true"></span> 7 cl&uacute;steres de pr&aacute;ctica especializada</p>
                </header>

                <div class="nosotros-expertise-grid">
                    <article class="nosotros-expertise-card">
                        <div class="nosotros-expertise-card-top"><span class="nosotros-expertise-icon"><i class="fas fa-hard-hat" aria-hidden="true"></i></span><span class="nosotros-expertise-tag">EPC &amp; Civiles</span></div>
                        <h3>Construcci&oacute;n e Ingenier&iacute;a</h3>
                        <p>Grandes obras civiles, contratos EPC y NEC, infraestructura vial, portuaria y aeroportuaria. Reclutamiento de gerentes de proyecto, directores contractuales y jefes de obras mayores.</p>
                        <div class="nosotros-expertise-pills"><span>Contratos FIDIC</span><span>Megaproyectos</span><span>PMO</span></div>
                    </article>

                    <article class="nosotros-expertise-card">
                        <div class="nosotros-expertise-card-top"><span class="nosotros-expertise-icon"><i class="fas fa-mountain" aria-hidden="true"></i></span><span class="nosotros-expertise-tag">Tajo &amp; Subterr&aacute;nea</span></div>
                        <h3>Miner&iacute;a y Procesamiento</h3>
                        <p>Operaciones a tajo abierto y subterr&aacute;nea, plantas concentradoras, hidrometalurgia, geolog&iacute;a de exploraci&oacute;n y relaves. Perfiles de alta altitud y gesti&oacute;n de comunidades.</p>
                        <div class="nosotros-expertise-pills"><span>Plantas concentradoras</span><span>Metalurgia</span><span>HSE</span></div>
                    </article>

                    <article class="nosotros-expertise-card">
                        <div class="nosotros-expertise-card-top"><span class="nosotros-expertise-icon"><i class="fas fa-bolt" aria-hidden="true"></i></span><span class="nosotros-expertise-tag">Generaci&oacute;n &amp; Redes</span></div>
                        <h3>Energ&iacute;a &amp; Renovables</h3>
                        <p>Generaci&oacute;n hidroel&eacute;ctrica, t&eacute;rmica, solar fotovoltaica y e&oacute;lica; l&iacute;neas de alta tensi&oacute;n y distribuci&oacute;n. Talento adaptado a la transici&oacute;n energ&eacute;tica y regulaci&oacute;n OSINERGMIN.</p>
                        <div class="nosotros-expertise-pills"><span>Alta tensi&oacute;n</span><span>Solar / E&oacute;lica</span><span>Despacho COES</span></div>
                    </article>

                    <article class="nosotros-expertise-card">
                        <div class="nosotros-expertise-card-top"><span class="nosotros-expertise-icon"><i class="fas fa-oil-can" aria-hidden="true"></i></span><span class="nosotros-expertise-tag">Up &amp; Downstream</span></div>
                        <h3>Hidrocarburos</h3>
                        <p>Exploraci&oacute;n, perforaci&oacute;n, ingenier&iacute;a de reservorios, ductos de transporte de gas natural y l&iacute;quidos, refiner&iacute;as y plantas criog&eacute;nicas.</p>
                        <div class="nosotros-expertise-pills"><span>Gas natural</span><span>Ductos</span><span>Refinaci&oacute;n</span></div>
                    </article>

                    <article class="nosotros-expertise-card">
                        <div class="nosotros-expertise-card-top"><span class="nosotros-expertise-icon"><i class="fas fa-industry" aria-hidden="true"></i></span><span class="nosotros-expertise-tag">Supply &amp; Tech</span></div>
                        <h3>Industria y Manufactura</h3>
                        <p>Plantas de procesamiento continuo, automatizaci&oacute;n industrial, lean manufacturing, control de calidad y direcci&oacute;n de supply chain internacional.</p>
                        <div class="nosotros-expertise-pills"><span>Automatizaci&oacute;n</span><span>SCM</span><span>Lean Six Sigma</span></div>
                    </article>

                    <article class="nosotros-expertise-card">
                        <div class="nosotros-expertise-card-top"><span class="nosotros-expertise-icon"><i class="fas fa-university" aria-hidden="true"></i></span><span class="nosotros-expertise-tag">C-Suite &amp; Banca</span></div>
                        <h3>Servicios Corporativos</h3>
                        <p>Direcci&oacute;n financiera (CFO), &aacute;reas legales corporativas, tecnolog&iacute;a y ciberseguridad (CIO/CISO), banca m&uacute;ltiple, fondos de inversi&oacute;n y seguros regulados.</p>
                        <div class="nosotros-expertise-pills"><span>C-Level</span><span>Fintech</span><span>Compliance SBS</span></div>
                    </article>
                </div>

                <aside class="nosotros-expertise-regulatory">
                    <div class="nosotros-expertise-regulatory-copy">
                        <p class="nosotros-expertise-regulatory-kicker"><i class="fas fa-gavel" aria-hidden="true"></i> Especialidad regulatoria</p>
                        <h3>Sector P&uacute;blico, Licitaciones &amp; Proyectos Especiales</h3>
                        <p>B&uacute;squedas de personal clave para consorcios bajo la Ley de Contrataciones del Estado, acuerdos G2G (Gobierno a Gobierno) y Asociaciones P&uacute;blico-Privadas (APP). Verificaci&oacute;n exhaustiva de acreditaciones y antecedentes.</p>
                    </div>
                    <div class="nosotros-expertise-regulatory-tags" aria-label="Marcos regulatorios">
                        <span><strong>OSCE &amp; RNP</strong><small>Alineamiento TDR</small></span>
                        <span><strong>G2G / PEIP</strong><small>Est&aacute;ndares NEC</small></span>
                    </div>
                </aside>
            </div>
        </section>

        <!-- =========================================================
            SECCIÓN 5: SOCIOS CONSULTORES
            ========================================================= -->
        <section
            id="nosotros-socios"
            class="nosotros-partners-section"
            aria-labelledby="nosotrosPartnersTitle"
        >
            <div class="container">
                <header class="nosotros-partners-heading">
                    <p class="nosotros-partners-kicker"><i class="fas fa-user-tie" aria-hidden="true"></i> Consejo &amp; pr&aacute;ctica</p>
                    <h2 id="nosotrosPartnersTitle">Socios consultores con experiencia<br class="nosotros-partners-title-break"> de mando.</h2>
                    <p>En IBHUNTER las b&uacute;squedas no son delegadas a analistas junior. Cada proceso es conducido personalmente por socios directores que han liderado operaciones reales en sectores estrat&eacute;gicos.</p>
                </header>

                <div class="nosotros-partners-grid">
                    <article class="nosotros-partner-card">
                        <figure class="nosotros-partner-image">
                            <img src="{{ asset('img/servicio-executive.webp') }}" alt="Liderazgo operativo en una faena minera" loading="lazy" decoding="async" width="825" height="1080">
                            <span>Pr&aacute;ctica miner&iacute;a &amp; energ&iacute;a</span>
                        </figure>
                        <div class="nosotros-partner-copy">
                            <h3>Direcci&oacute;n de Pr&aacute;ctica Industrial</h3>
                            <p>Exgerentes de operaciones mineras con amplia trayectoria liderando equipos directivos en proyectos brownfield y de expansi&oacute;n en los Andes.</p>
                            <p class="nosotros-partner-proof"><i class="far fa-check-circle" aria-hidden="true"></i> Liderazgo en selecci&oacute;n de ejecutivos C-Suite</p>
                        </div>
                    </article>

                    <article class="nosotros-partner-card">
                        <figure class="nosotros-partner-image">
                            <img src="{{ asset('img/sector-publico.webp') }}" alt="Equipo directivo en una reuni&oacute;n de trabajo" loading="lazy" decoding="async" width="800" height="533">
                            <span>Infraestructura &amp; APP</span>
                        </figure>
                        <div class="nosotros-partner-copy">
                            <h3>Direcci&oacute;n de Infraestructura P&uacute;blica</h3>
                            <p>Especialistas en contrataciones p&uacute;blicas y gesti&oacute;n de adjudicaciones para consorcios internacionales en concesiones viales, portuarias y ferroviarias.</p>
                            <p class="nosotros-partner-proof"><i class="far fa-check-circle" aria-hidden="true"></i> Asesor&iacute;a en estructuraci&oacute;n de consorcios G2G</p>
                        </div>
                    </article>

                    <article class="nosotros-partner-card">
                        <figure class="nosotros-partner-image">
                            <img src="{{ asset('img/dif5.webp') }}" alt="Equipo de profesionales ejecutivos" loading="lazy" decoding="async" width="501" height="334">
                            <span>Corporativo &amp; banca</span>
                        </figure>
                        <div class="nosotros-partner-copy">
                            <h3>Direcci&oacute;n Corporativa &amp; Finanzas</h3>
                            <p>Ejecutivos con trayectoria en transformaci&oacute;n y crecimiento de capital privado en la regi&oacute;n andina. Experiencia en gobierno corporativo y sucesi&oacute;n.</p>
                            <p class="nosotros-partner-proof"><i class="far fa-check-circle" aria-hidden="true"></i> Especialistas en directorios y sucesi&oacute;n de CEO</p>
                        </div>
                    </article>
                </div>

                <aside class="nosotros-partners-cta">
                    <div class="nosotros-partners-cta-copy">
                        <p class="nosotros-partners-kicker"><i class="fas fa-comments" aria-hidden="true"></i> Di&aacute;logo confidencial directo</p>
                        <h3>Proteja la continuidad y rentabilidad de su organizaci&oacute;n.</h3>
                        <p>Inicie una conversaci&oacute;n exploratoria bajo estricto acuerdo de confidencialidad con un socio de pr&aacute;ctica de IBHUNTER.</p>
                    </div>
                    <div class="nosotros-partners-cta-action">
                        <a href="{{ route('contacto') }}" class="nosotros-partners-cta-button">
                            Agendar reuni&oacute;n con socio <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                        <span><i class="fas fa-lock" aria-hidden="true"></i> Respuesta en menos de 24 horas h&aacute;biles</span>
                    </div>
                </aside>
            </div>
        </section>

    </main>

    @include('partials.chatbot') 

    @include('partials.footer')

    <!-- =========================================================
         JQUERY
         ========================================================= -->

    

    <!-- Efectos hover automáticos en móvil/táctil -->
    
    <script>
    (function () {
        function initNosotrosFloatingNav() {
            const nav = document.getElementById('nosotrosFloatingNav');
            const bubble = document.getElementById('nosotrosFloatingNavToggle');
            const menu = document.getElementById('nosotrosFloatingNavMenu');
            const close = document.getElementById('nosotrosFloatingNavClose');

            if (!nav || !bubble || !menu) return;

            let dragging = false;
            let moved = false;
            let startX = 0, startY = 0, originX = 0, originY = 0;

            function isLandscapeMobile() {
                return window.matchMedia(
                    '(orientation: landscape) and (max-height: 500px) and (max-width: 900px)'
                ).matches;
            }

            function positionMenu() {
                if (!isLandscapeMobile()) return;

                const r = bubble.getBoundingClientRect();
                const width = Math.min(270, window.innerWidth - 20);
                const gap = 12;
                let left = r.right + gap;

                if (left + width > window.innerWidth - 10) {
                    left = r.left - width - gap;
                }
                left = Math.max(10, left);

                const height = menu.offsetHeight || 280;
                const center = r.top + r.height / 2;
                const half = height / 2;
                let top = center;

                if (half + 8 <= window.innerHeight - half - 8) {
                    top = Math.max(
                        half + 8,
                        Math.min(window.innerHeight - half - 8, center)
                    );
                } else {
                    top = window.innerHeight / 2;
                }

                menu.style.setProperty('--nosotros-menu-left', left + 'px');
                menu.style.setProperty('--nosotros-menu-top', top + 'px');
            }

            function openMenu() {
                positionMenu();
                nav.classList.add('open');
                bubble.setAttribute('aria-expanded', 'true');
                menu.setAttribute('aria-hidden', 'false');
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

                if (bubble.setPointerCapture) {
                    bubble.setPointerCapture(e.pointerId);
                }
            });

            bubble.addEventListener('pointermove', function (e) {
                if (!dragging || !isLandscapeMobile()) return;

                const dx = e.clientX - startX;
                const dy = e.clientY - startY;

                if (Math.abs(dx) > 5 || Math.abs(dy) > 5) moved = true;
                if (!moved) return;

                const w = bubble.offsetWidth;
                const h = bubble.offsetHeight;

                const x = Math.max(
                    8,
                    Math.min(window.innerWidth - w - 8, originX + dx)
                );
                const y = Math.max(
                    8,
                    Math.min(window.innerHeight - h - 8, originY + dy)
                );

                bubble.style.left = x + 'px';
                bubble.style.top = y + 'px';
                bubble.style.transform = 'none';

                if (nav.classList.contains('open')) positionMenu();
            });

            bubble.addEventListener('pointerup', function (e) {
                if (!dragging) return;
                dragging = false;

                if (bubble.releasePointerCapture) {
                    try { bubble.releasePointerCapture(e.pointerId); } catch (_) {}
                }

                if (!moved) {
                    nav.classList.contains('open') ? closeMenu() : openMenu();
                }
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
                    if (!isLandscapeMobile()) closeMenu();
                    else if (nav.classList.contains('open')) positionMenu();
                }, 120);
            });

            menu.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', closeMenu);
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initNosotrosFloatingNav);
        } else {
            initNosotrosFloatingNav();
        }
    })();
    </script>

    <script src="{{ asset('js/engineering-motion.js') }}"></script>
    <script src="{{ asset('js/ib-esencia.js') }}"></script>
</body>

</html>
