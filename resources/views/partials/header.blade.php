@php($active = $active ?? '')
{{-- ============================================================
    HEADER COMPARTIDO (todas las páginas)
    Uso: @include('partials.header', ['active' => 'nosotros'])
    Valores de $active: home, nosotros, servicios, metodologia,
    diferencia, contacto
    Estilos: Tailwind (resources/css/app.css) + CSS compartido
    JS:      public/js/header.js (menú móvil y header compacto)
    ============================================================ --}}
<header class="ibg-header tw-border-b tw-border-slate-200 tw-bg-[#FAFAFA] tw-shadow-sm tw-backdrop-blur-none" id="ibgHeader">
    <div class="ibg-container ibg-navbar-inner tw-mx-auto tw-flex tw-w-[92%] tw-max-w-[1400px] tw-items-center tw-justify-between tw-gap-4">

        {{-- LOGO --}}
        <a href="{{ route('home') }}" class="ibg-logo">
            <img src="{{ asset('img/ibhunter.webp') }}"
                    class="ibg-logo-img tw-h-12 tw-w-auto tw-object-contain sm:tw-h-14"
                    alt="IBHunter Executive & Specialised Search">
        </a>

        {{-- NAVEGACIÓN DESKTOP --}}
        <nav class="ibg-nav tw-hidden tw-flex-1 tw-items-center tw-justify-center tw-gap-5 lg:tw-gap-8 min-[993px]:tw-flex" aria-label="Navegación principal">
            <a href="{{ route('home') }}"
                class="nav-link tw-text-slate-700 hover:tw-text-rose-600 {{ $active === 'home' ? 'active tw-text-rose-600' : '' }}"
                @if($active === 'home') aria-current="page" @endif>
                Inicio
            </a>
            <a href="{{ route('nosotros') }}"
                class="nav-link tw-text-slate-700 hover:tw-text-rose-600 {{ $active === 'nosotros' ? 'active tw-text-rose-600' : '' }}"
                @if($active === 'nosotros') aria-current="page" @endif>
                Nosotros
            </a>
            <a href="{{ route('servicios') }}"
                class="nav-link tw-text-slate-700 hover:tw-text-rose-600 {{ $active === 'servicios' ? 'active tw-text-rose-600' : '' }}"
                @if($active === 'servicios') aria-current="page" @endif>
                Servicios
            </a>
            <a href="{{ route('metodologia') }}"
                class="nav-link tw-text-slate-700 hover:tw-text-rose-600 {{ $active === 'metodologia' ? 'active tw-text-rose-600' : '' }}"
                @if($active === 'metodologia') aria-current="page" @endif>
                Metodología
            </a>
            <a href="{{ route('diferencia') }}"
                class="nav-link tw-text-slate-700 hover:tw-text-rose-600 {{ $active === 'diferencia' ? 'active tw-text-rose-600' : '' }}"
                @if($active === 'diferencia') aria-current="page" @endif>
                Diferencia
            </a>
        </nav>

        {{-- ACCIONES (solo botón Contacto; las redes quedan en el menú móvil y el footer) --}}
        <div class="ibg-actions tw-hidden tw-items-center min-[993px]:tw-flex">
            <a href="{{ route('contacto') }}" class="btn-header-cta tw-bg-[#b81d2b] tw-px-5 tw-py-3 tw-text-white tw-shadow-none hover:tw-bg-[#d9465f]">
                <i class="fas fa-envelope"></i> Contacto
            </a>
        </div>

        {{-- BOTÓN MENÚ MÓVIL --}}
        <button class="ibg-mobile-btn tw-border-slate-300 tw-bg-white tw-text-slate-700 min-[993px]:tw-hidden" id="mobileMenuBtn" type="button"
                aria-label="Abrir menú" aria-controls="mobileMenu" aria-expanded="false">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    {{-- OVERLAY MENÚ MÓVIL --}}
    <div class="mobile-overlay" id="mobileOverlay"></div>

    {{-- MENÚ MÓVIL --}}
    <nav class="ibg-mobile-menu" id="mobileMenu" aria-label="Menú móvil">
        <div class="mobile-menu-header">
            <div class="mobile-logo">
                <img src="{{ asset('img/ibhunter.webp') }}" alt="IBHunter">
            </div>
            <button class="mobile-close-btn" id="mobileCloseBtn" type="button"
                    aria-label="Cerrar menú">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="mobile-menu-links">
            <a href="{{ route('home') }}" class="{{ $active === 'home' ? 'active' : '' }}">
                <i class="fas fa-home"></i> <span>Inicio</span>
            </a>
            <a href="{{ route('nosotros') }}" class="{{ $active === 'nosotros' ? 'active' : '' }}">
                <i class="fas fa-info-circle"></i> <span>Nosotros</span>
            </a>
            <a href="{{ route('servicios') }}" class="{{ $active === 'servicios' ? 'active' : '' }}">
                <i class="fas fa-briefcase"></i> <span>Servicios</span>
            </a>
            <a href="{{ route('metodologia') }}" class="{{ $active === 'metodologia' ? 'active' : '' }}">
                <i class="fas fa-cogs"></i> <span>Metodología</span>
            </a>
            <a href="{{ route('diferencia') }}" class="{{ $active === 'diferencia' ? 'active' : '' }}">
                <i class="fas fa-star"></i> <span>Diferencia</span>
            </a>
            <a href="{{ route('contacto') }}" class="{{ $active === 'contacto' ? 'active' : '' }}">
                <i class="fas fa-envelope"></i> <span>Contacto</span>
            </a>
        </div>

        <div class="mobile-menu-footer">
            <p class="mobile-footer-text">Conéctate con nosotros</p>
            <div class="mobile-social">
                <a href="https://www.facebook.com/ibgcorpoficial/" target="_blank"
                    rel="noopener noreferrer" aria-label="Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://www.linkedin.com/company/corporacion-ibgroup/" target="_blank"
                    rel="noopener noreferrer" aria-label="LinkedIn">
                    <i class="fab fa-linkedin-in"></i>
                </a>
                <a href="https://twitter.com/IBGroupConsulto" target="_blank"
                    rel="noopener noreferrer" aria-label="X">
                    <i class="fab fa-twitter"></i>
                </a>
            </div>
        </div>
    </nav>
</header>