{{-- ============================================================
        FOOTER COMPARTIDO (todas las páginas)
        Uso: @include('partials.footer')
        Estilos: public/css/Nosotros/estilos.css + css/sitio-comun.css
     ============================================================ --}}
<footer class="footer-premium">
    <div class="container">
        <div class="row footer-main-row align-items-start">

            {{-- INFORMACIÓN --}}
            <div class="col-lg-4 col-md-5 mb-4 mb-lg-0 footer-brand-column">
                <a href="{{ route('home') }}" class="footer-logo-link">
                    <img src="{{ asset('img/executivesearch.webp') }}" height="50"
                            class="ibg-logo-img" alt="IBHunter Executive & Specialised Search">
                </a>
                <p class="footer-desc mt-2">
                    Unidad de negocio de IBCorp.<br>
                    Expertos en Reclutamiento de Profesionales
                    Altamente Especializados y Headhunting Ejecutivo.
                </p>
            </div>

            {{-- CONTACTO --}}
            <div class="col-lg-5 col-md-7 mb-4 mb-lg-0 footer-contact-column">
                <h5 class="footer-title">Contacto</h5>
                <div class="footer-line"></div>
                <ul class="footer-contact-list">
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:gestion@corporacionibgroup.pe">gestion@corporacionibgroup.pe</a>
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt mt-1"></i>
                        <span>
                            Av. Circunvalación Golf Los Incas, Nro 208, Torre 3,
                            oficina 602B, Santiago de Surco.
                        </span>
                    </li>
                </ul>
            </div>

            {{-- REDES SOCIALES --}}
            <div class="col-lg-3 col-md-12 footer-social-column">
                <h5 class="footer-title">Síguenos</h5>
                <div class="footer-line"></div>
                <div class="footer-social">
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                             fill="currentColor" viewBox="0 0 1200 1227">
                            <path d="M714.163 519.284L1160.89 0H1055.03L667.137 450.887L357.328 0H0L468.492 681.821L0 1226.37H105.866L515.491 750.218L842.672 1226.37H1200L714.137 519.284H714.163ZM569.165 687.828L521.697 619.934L144.011 79.6944H306.615L611.412 515.685L658.88 583.579L1055.08 1150.3H892.476L569.165 687.854V687.828Z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- LÍNEA INFERIOR --}}
        <div class="footer-bottom">
            <div class="footer-bottom-line" aria-hidden="true"></div>
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="footer-copyright">
                        &copy; {{ date('Y') }} IBHunters - IBCorp. Todos los derechos reservados.
                    </p>
                </div>
                <div class="col-md-6 text-md-right footer-cta-column">
                    <a href="{{ route('contacto') }}" class="footer-contact-link">
                        Solicitar una asesoría <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

{{-- JS compartido: menú móvil + header compacto al hacer scroll --}}
<script src="{{ asset('js/header.js') }}"></script>
