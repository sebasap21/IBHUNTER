<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="IBHunters conecta a las organizaciones con talento especializado y líderes ejecutivos.">
    <meta name="author" content="IBHunters - IBCorp">
    <title>IBHunters | Executive Search</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/Nosotros/estilos.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sitio-comun.css') }}">
    <link rel="stylesheet" href="{{ asset('css/engineering-system.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ib-flip.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home-sections.css') }}">
    @vite('resources/css/app.css')
</head>
<body id="home-page">
    @include('partials.header', ['active' => 'home'])

    <main>
        <!-- =========================================================
            SECCIÓN 1: HERO PRINCIPAL
            ========================================================= -->
        <section class="hero-section-modern" id="hero" aria-labelledby="home-title">
            <div id="carouselPortada" class="carousel slide hero-carousel" data-ride="carousel" data-interval="5000" aria-label="Imágenes de IBHunters">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="{{ asset('img/plantahidraulica.webp') }}" alt="Equipo profesional revisando información para una búsqueda especializada">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('img/Mineria-a-cielo-abierto.webp') }}" alt="Liderazgo y selección ejecutiva">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('img/molinosenergiawebp.webp') }}" alt="Talento especializado para sectores de alta exigencia">
                    </div>
                </div>
                <a class="carousel-control-prev" href="#carouselPortada" role="button" data-slide="prev" aria-label="Imagen anterior">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </a>
                <a class="carousel-control-next" href="#carouselPortada" role="button" data-slide="next" aria-label="Imagen siguiente">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </a>
            </div>
            <div class="hero-overlay-modern" aria-hidden="true"></div>
            <div class="hero-grid-mark" aria-hidden="true"><span>IBH / 01</span><i></i></div>

            <div class="hero-container-modern">
                <div class="hero-content-modern">
                    
                    <h1 id="home-title" class="typewriter-target">Inteligencia operativa para encontrar <span class="hero-highlight">talento extraordinario.</span></h1>
                    <p>Dos servicios diferenciados: búsqueda de posiciones altamente especializadas y headhunting ejecutivo de jefes, subgerentes y gerentes.</p>
                    <div class="hero-buttons-modern">
                        <a class="btn-modern-primary btn-danger-soft" href="{{ route('serviciodi') }}">Conocer servicios <i class="fas fa-arrow-right ml-2" aria-hidden="true"></i></a>
                        <a class="btn-modern-secondary btn-reactive-glow" href="https://wa.me/51956747365" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp mr-2" aria-hidden="true"></i>Conversar sobre un proyecto</a>
                    </div>
                    <div class="hero-kpis-modern" aria-label="Indicadores de experiencia">
                        <div class="kpi-item"><strong>+224</strong><span>Meses de experiencia</span></div>
                        <div class="kpi-item"><strong>~40</strong><span>Posiciones al mes</span></div>
                        <div class="kpi-item"><strong>10–16</strong><span>Búsquedas complejas</span></div>
                        <div class="kpi-item"><strong>≈8,960</strong><span>Posiciones acumuladas</span></div>
                    </div>
                </div>
            </div>
            <div class="hero-scroll-cue" aria-hidden="true"><span></span>Desplaza para explorar</div>
        </section>

        <!-- =========================================================
            SECCIÓN 2: NUESTRA ESENCIA OPERATIVA
            ========================================================= -->
        <section id="esencia-operativa" class="home-operating-principles tw-bg-[#C0C0C0] tw-py-14 sm:tw-py-20" aria-labelledby="home-operating-title">
            <div class="home-esencia-grid tw-mx-auto tw-grid tw-w-full tw-max-w-[1280px] tw-grid-cols-1 tw-items-center tw-gap-10 tw-px-4 lg:tw-grid-cols-2 lg:tw-gap-12">
                <div>
                    <p class="tw-mb-4 tw-flex tw-items-center tw-gap-3 tw-text-[11px] tw-font-bold tw-uppercase tw-tracking-[.16em] tw-text-[#e9546a]">
                        <span class="tw-h-px tw-w-5 tw-bg-[#e9546a]" aria-hidden="true"></span>
                        Nuestra esencia operativa
                    </p>
                    <h2 id="home-operating-title" class="tw-mb-5 tw-max-w-2xl tw-text-3xl tw-font-semibold tw-leading-tight tw-tracking-[-.04em] tw-text-[#142235] sm:tw-text-4xl lg:tw-text-[42px]">
                        Criterio humano, inteligencia de mercado y disciplina operativa.
                    </h2>
                    <p class="home-esencia-lead tw-mb-4 tw-max-w-2xl tw-text-[15px] tw-leading-7 tw-text-slate-600">
                        No somos una bolsa de empleo ni una agencia masiva. Abordamos cada requerimiento como una misión quirúrgica y de alta precisión para proteger la continuidad de negocio, el clima técnico y la competitividad de su firma.
                    </p>
                    <p class="home-esencia-sub tw-mb-7 tw-max-w-2xl tw-text-sm tw-leading-6 tw-text-slate-500">
                        En entornos de alta complejidad técnica y directiva, el costo de un mal fichaje es estratégico y reputacional. Diseñamos células de evaluación que penetran redes de talento pasivo donde el 85% de los candidatos clave no están activamente postulando.
                    </p>
                    <div class="tw-grid tw-grid-cols-1 tw-gap-3 sm:tw-grid-cols-2">
                        <div class="home-esencia-feature animate-pop tw-flex tw-gap-3 tw-rounded-xl tw-border tw-border-slate-200 tw-bg-slate-100 tw-p-4">
                            <i class="fas fa-user-shield tw-mt-1 tw-text-sm tw-text-[#e9546a]" aria-hidden="true"></i>
                            <div>
                                <h3 class="tw-mb-1 tw-text-sm tw-font-semibold tw-text-slate-800">Mapeo confidencial</h3>
                                <p class="tw-mb-0 tw-text-xs tw-leading-5 tw-text-slate-500">Acceso irrestricto a talento no listado ni visible en bolsas comunes.</p>
                            </div>
                        </div>
                        <div class="home-esencia-feature animate-pop tw-flex tw-gap-3 tw-rounded-xl tw-border tw-border-slate-200 tw-bg-slate-100 tw-p-4">
                            <i class="fas fa-chart-line tw-mt-1 tw-text-sm tw-text-[#e9546a]" aria-hidden="true"></i>
                            <div>
                                <h3 class="tw-mb-1 tw-text-sm tw-font-semibold tw-text-slate-800">Rigor técnico evaluativo</h3>
                                <p class="tw-mb-0 tw-text-xs tw-leading-5 tw-text-slate-500">Validación por especialistas sectoriales con más de 15 años en cancha.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="tw-rounded-2xl tw-border tw-border-slate-700/70 tw-bg-[#111d2c] tw-p-5 tw-text-white tw-shadow-2xl sm:tw-p-8" aria-labelledby="home-search-model-title">
                    <p class="home-esencia-kicker tw-mb-2 tw-text-[10px] tw-font-bold tw-uppercase tw-tracking-[.16em] tw-text-rose-400">Arquitectura de búsqueda</p>
                    <h3 id="home-search-model-title" class="tw-mb-5 tw-text-xl tw-font-semibold tw-leading-snug tw-text-white sm:tw-text-2xl">
                        La fórmula IBHUNTER vs. modelos tradicionales
                    </h3>
                    <div class="tw-space-y-3">
                        <div class="home-esencia-row tw-grid tw-grid-cols-[minmax(0,1fr)_auto] tw-items-center tw-gap-4 tw-rounded-xl tw-bg-slate-800/90 tw-p-4 sm:tw-grid-cols-[minmax(0,1fr)_auto_auto]">
                            <div>
                                <p class="home-esencia-muted tw-mb-1 tw-text-[11px] tw-font-semibold tw-text-slate-300">Efectividad en perfiles críticos</p>
                                <p class="home-esencia-val--white tw-mb-0 tw-text-2xl tw-font-bold tw-leading-none tw-text-white">96.8%</p>
                            </div>
                            <div class="home-esencia-bars tw-flex tw-h-9 tw-items-end tw-gap-1.5" aria-hidden="true">
                                <span class="tw-h-3 tw-w-2.5 tw-rounded-sm tw-bg-rose-400/60"></span>
                                <span class="tw-h-5 tw-w-2.5 tw-rounded-sm tw-bg-rose-400/70"></span>
                                <span class="tw-h-6 tw-w-2.5 tw-rounded-sm tw-bg-rose-400/80"></span>
                                <span class="tw-h-8 tw-w-2.5 tw-rounded-sm tw-bg-rose-400"></span>
                            </div>
                            <div class="tw-col-span-2 tw-text-right sm:tw-col-span-1">
                                <p class="home-esencia-subtle tw-mb-1 tw-text-[10px] tw-font-semibold tw-text-slate-400">Promedio sectorial</p>
                                <p class="home-esencia-muted tw-mb-0 tw-text-sm tw-font-semibold tw-text-slate-300">62.0%</p>
                            </div>
                        </div>
                        <div class="home-esencia-row tw-grid tw-grid-cols-[minmax(0,1fr)_auto] tw-items-center tw-gap-4 tw-rounded-xl tw-bg-slate-800/90 tw-p-4 sm:tw-grid-cols-[minmax(0,1fr)_auto_auto]">
                            <div>
                                <p class="home-esencia-muted tw-mb-1 tw-text-[11px] tw-font-semibold tw-text-slate-300">Acceso directo a talento pasivo</p>
                                <p class="home-esencia-val--rose tw-mb-0 tw-text-lg tw-font-semibold tw-leading-tight tw-text-rose-400">Directo y confidencial</p>
                            </div>
                            <div class="home-esencia-bars tw-flex tw-h-9 tw-items-end tw-gap-1.5" aria-hidden="true">
                                <span class="tw-h-5 tw-w-2.5 tw-rounded-sm tw-bg-rose-400/50"></span>
                                <span class="tw-h-7 tw-w-2.5 tw-rounded-sm tw-bg-rose-400/65"></span>
                                <span class="tw-h-4 tw-w-2.5 tw-rounded-sm tw-bg-rose-400/75"></span>
                                <span class="tw-h-8 tw-w-2.5 tw-rounded-sm tw-bg-rose-400"></span>
                            </div>
                            <div class="tw-col-span-2 tw-text-right sm:tw-col-span-1">
                                <p class="home-esencia-subtle tw-mb-1 tw-text-[10px] tw-font-semibold tw-text-slate-400">Modelo común</p>
                                <p class="home-esencia-muted tw-mb-0 tw-text-sm tw-text-slate-300">Avisos reactivos</p>
                            </div>
                        </div>
                        <div class="home-esencia-row tw-grid tw-grid-cols-[minmax(0,1fr)_auto] tw-items-center tw-gap-4 tw-rounded-xl tw-bg-slate-800/90 tw-p-4 sm:tw-grid-cols-[minmax(0,1fr)_auto_auto]">
                            <div>
                                <p class="home-esencia-muted tw-mb-1 tw-text-[11px] tw-font-semibold tw-text-slate-300">Tiempo promedio de terna calificada</p>
                                <p class="home-esencia-val--white tw-mb-0 tw-text-2xl tw-font-bold tw-leading-none tw-text-white">18–24 días</p>
                            </div>
                            <div class="home-esencia-bars tw-flex tw-h-9 tw-items-end tw-gap-1.5" aria-hidden="true">
                                <span class="tw-h-4 tw-w-2.5 tw-rounded-sm tw-bg-rose-400/50"></span>
                                <span class="tw-h-6 tw-w-2.5 tw-rounded-sm tw-bg-rose-400/65"></span>
                                <span class="tw-h-8 tw-w-2.5 tw-rounded-sm tw-bg-rose-400/80"></span>
                                <span class="tw-h-5 tw-w-2.5 tw-rounded-sm tw-bg-rose-400"></span>
                            </div>
                            <div class="tw-col-span-2 tw-text-right sm:tw-col-span-1">
                                <p class="home-esencia-subtle tw-mb-1 tw-text-[10px] tw-font-semibold tw-text-slate-400">Células de respuesta</p>
                                <p class="home-esencia-rose-sm tw-mb-0 tw-text-sm tw-font-medium tw-text-rose-300">Hasta 10 consultores</p>
                            </div>
                        </div>
                    </div>
                    <div class="tw-mt-5 tw-flex tw-items-start tw-gap-2.5 tw-border-t tw-border-slate-700 tw-pt-4">
                        <i class="fas fa-shield-alt tw-mt-0.5 tw-text-sm tw-text-rose-400" aria-hidden="true"></i>
                        <p class="home-esencia-muted tw-mb-0 tw-text-xs tw-leading-5 tw-text-slate-300">Estricto protocolo de confidencialidad, NDA y protección bilateral.</p>
                    </div>
                </aside>
            </div>
        </section>

        <!-- =========================================================
            SECCIÓN 3: RESPALDO OPERATIVO DE GRUPO IBCORP
            ========================================================= -->
        <section id="respaldo-ibcorp" class="home-group-support tw-bg-[#C0C0C0] tw-px-4 tw-py-12 sm:tw-py-16" aria-labelledby="home-group-support-title">
            <div class="tw-mx-auto tw-grid tw-w-full tw-max-w-[1280px] tw-grid-cols-1 tw-items-center tw-gap-8 tw-rounded-3xl tw-bg-white tw-p-5 tw-shadow-sm sm:tw-gap-10 sm:tw-p-8 lg:tw-grid-cols-[.85fr_1.15fr] lg:tw-gap-12 lg:tw-p-12">
                <article class="tw-relative tw-isolate tw-flex tw-min-h-[300px] tw-flex-col tw-justify-end tw-overflow-hidden tw-rounded-2xl tw-p-4 sm:tw-min-h-[360px] sm:tw-p-5">
                    <img src="{{ asset('img/torre40piso.webp') }}"
                        alt="Edificio corporativo del Grupo IBCORP"
                        loading="lazy"
                        class="tw-absolute tw-inset-0 tw-h-full tw-w-full tw-object-cover animate-pulse-fade-in">
                    <div class="tw-absolute tw-inset-0 tw-bg-gradient-to-t tw-from-gray-900 tw-via-gray-900/40 tw-to-transparent" aria-hidden="true"></div>
                    <div class="tw-z-10 tw-flex tw-items-center tw-gap-3 tw-rounded-xl tw-bg-white/95 tw-p-4 tw-shadow-lg">
                        <i class="fas fa-landmark tw-text-xl tw-text-slate-800" aria-hidden="true"></i>
                        <div>
                            <h3 class="tw-mb-1 tw-text-xs tw-font-bold tw-uppercase tw-tracking-wide tw-text-slate-800">Grupo IBCORP</h3>
                            <p class="tw-mb-0 tw-text-xs tw-leading-5 tw-text-slate-600">Holding multisectorial de servicios y operaciones de alta envergadura.</p>
                        </div>
                    </div>
                </article>

                <div>
                    <p class="tw-mb-4 tw-flex tw-items-center tw-gap-3 tw-text-[10px] tw-font-bold tw-uppercase tw-tracking-[.16em] tw-text-[#e9546a]">
                        <span class="tw-h-px tw-w-5 tw-bg-[#e9546a]" aria-hidden="true"></span>
                        Sinergia y fortaleza institucional
                    </p>
                    <h2 id="home-group-support-title" class="tw-mb-5 tw-text-3xl tw-font-semibold tw-leading-tight tw-tracking-[-.04em] tw-text-[#142235] sm:tw-text-4xl">
                        El respaldo operativo de Grupo IBCORP
                    </h2>
                    <p class="home-respaldo-desc tw-mb-6 tw-text-sm tw-leading-7 tw-text-slate-600 sm:tw-text-[15px]">
                        Formar parte de <strong class="tw-font-semibold tw-text-slate-800">Grupo IBCORP</strong> otorga a IBHUNTER una ventaja analítica sin precedentes: entendemos los sectores no desde la teoría de un cuestionario de recursos humanos, sino desde la realidad técnica y financiera de operar compañías en el terreno.
                    </p>
                    <div class="tw-grid tw-grid-cols-1 tw-gap-3 sm:tw-grid-cols-2">
                        <div class="home-support-feature animate-pop tw-rounded-xl tw-bg-slate-100 tw-p-4">
                            <i class="fas fa-check-square tw-mb-3 tw-text-base tw-text-[#e9546a]" aria-hidden="true"></i>
                            <h3 class="tw-mb-1 tw-text-sm tw-font-semibold tw-text-slate-800">Criterio técnico inmersivo</h3>
                            <p class="tw-mb-0 tw-text-xs tw-leading-5 tw-text-slate-600">Comprendemos de inmediato los KPIs reales, la normativa ambiental, de seguridad y la presión del balance corporativo.</p>
                        </div>
                        <div class="home-support-feature animate-pop tw-rounded-xl tw-bg-slate-100 tw-p-4">
                            <i class="fas fa-project-diagram tw-mb-3 tw-text-base tw-text-[#e9546a]" aria-hidden="true"></i>
                            <h3 class="tw-mb-1 tw-text-sm tw-font-semibold tw-text-slate-800">Red regional LATAM</h3>
                            <p class="tw-mb-0 tw-text-xs tw-leading-5 tw-text-slate-600">Vínculos corporativos inmediatos para homologar competencias y compensaciones en Perú, Colombia, Chile y México.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =========================================================
            SECCIÓN 4: DOS LÍNEAS DE ACCIÓN ESPECIALIZADA
            ========================================================= -->
        <section id="lineas-accion" class="home-capabilities" aria-labelledby="home-capabilities-title">
            <div class="container">
                
                <div class="home-capabilities-heading">
                    <span class="home-capabilities-kicker">Estructura de servicio</span>
                    <h2 id="home-capabilities-title">Dos Líneas de Acción Especializada</h2>
                    <p class="home-capabilities-intro">Cada requerimiento de talento tiene dinámicas diferentes. Separamos metodológicamente la búsqueda técnica de la evaluación directiva para maximizar la precisión del resultado.</p>
                </div>
                <div class="home-capability-grid">
                    <article class="home-service-card">
                        <div class="home-service-card__media">
                            <img src="{{ asset('img/ibhunterespecializado.webp') }}" alt="IBHUNTER Especializados" loading="lazy">
                        </div>
                        <div class="home-service-card__body">
                            <div class="home-service-card__eyebrow">
                                <span>Servicio 01 — Volumen técnico y especialidad</span>
                                <span class="home-service-card__icon" aria-hidden="true"><i class="fas fa-lightbulb"></i></span>
                            </div>
                            <h3>IBHUNTER Especializados</h3>
                            <p class="home-service-card__description">Diseñado para posiciones de alta complejidad técnica, científica, industrial o regulatoria donde la oferta en el mercado es escasa y altamente codiciada.</p>
                            <ul class="home-service-card__list">
                                <li><i class="fas fa-check-circle" aria-hidden="true"></i><span><strong>Células escalables:</strong> Activación rápida de hasta 10 reclutadores especializados en paralelo.</span></li>
                                <li><i class="fas fa-check-circle" aria-hidden="true"></i><span><strong>Validación técnica exhaustiva:</strong> Homologación de licencias, horas de vuelo técnico y referencias operativas directas.</span></li>
                                <li><i class="fas fa-check-circle" aria-hidden="true"></i><span><strong>Velocidad controlada:</strong> Primeras ternas validadas en plazo récord para posiciones críticas.</span></li>
                            </ul>
                            <div class="home-service-card__footer">
                                <p><strong>Alcance:</strong> Ingenieros Senior, Especialistas de Planta, Auditores, Arquitectos de Datos.</p>
                                <a href="{{ route('serviciodi') }}">Consultar <span aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    </article>

                    <article class="home-service-card home-service-card--executive">
                        <div class="home-service-card__media">
                            <img src="{{ asset('img/ibhunter-serch.webp') }}" alt="IBHUNTER Executive Search" loading="lazy">
                        </div>
                        <div class="home-service-card__body">
                            <div class="home-service-card__eyebrow">
                                <span>Servicio 02 — Liderazgo estratégico</span>
                                <span class="home-service-card__icon" aria-hidden="true"><i class="fas fa-user-tie"></i></span>
                            </div>
                            <h3>IBHUNTER Executive Search</h3>
                            <p class="home-service-card__description">Headhunting confidencial de nivel superior: Jefaturas estratégicas, Subgerencias, Gerencias de línea y Posiciones de Dirección Corporativa.</p>
                            <ul class="home-service-card__list">
                                <li><i class="fas fa-check-circle" aria-hidden="true"></i><span><strong>Confidencialidad absoluta:</strong> Procesos protegidos mediante códigos ciegos y acuerdos estrictos de reserva.</span></li>
                                <li><i class="fas fa-check-circle" aria-hidden="true"></i><span><strong>Evaluación de liderazgo integral:</strong> Medición de impacto en estados financieros, cultura y gestión de crisis.</span></li>
                                <li><i class="fas fa-check-circle" aria-hidden="true"></i><span><strong>Acompañamiento Onboarding:</strong> Seguimiento formal durante los primeros 180 días de gestión.</span></li>
                            </ul>
                            <div class="home-service-card__footer">
                                <p><strong>Alcance:</strong> Gerencias Generales, Directores de Operaciones, CFOs, Gerentes de Proyecto.</p>
                                <a href="{{ route('contacto') }}">Iniciar Búsqueda <span aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    @include('partials.chatbot')
    @include('partials.footer')

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <script src="{{ asset('js/engineering-motion.js') }}"></script>
</body>
</html>
