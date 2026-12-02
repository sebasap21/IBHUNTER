/* ============================================================
   IBHUNTER - HOVER AUTOMÁTICO EN MÓVIL / TÁCTIL
   Agrega la clase .is-inview a las tarjetas cuando pasan por la
   zona central de la pantalla (y la quita al salir), para que su
   animación se reproduzca sola al hacer scroll, sin tener que
   tocar cada cuadro. Los estilos están en css/hover-movil.css.
   En escritorio con mouse no hace nada.
   ============================================================ */
(function () {
    'use strict';

    var mq = window.matchMedia('(hover: none), (max-width: 991.98px)');

    if (!mq.matches || !('IntersectionObserver' in window)) {
        return;
    }

    var SELECTOR = [
        '.esencia-card',
        '.estructura-card',
        '.stat-item',
        '.service-card',
        '.consultoria-box',
        '.method-card',
        '.comparativa-card',
        '.costos-card',
        '.diff-card',
        '.info-box-contact'
    ].join(',');

    // Zona activa: franja central (el 40% medio de la pantalla).
    // Ajusta los porcentajes para activar antes o después.
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            entry.target.classList.toggle('is-inview', entry.isIntersecting);
        });
    }, {
        rootMargin: '-30% 0px -30% 0px',
        threshold: 0
    });

    function init() {
        document.querySelectorAll(SELECTOR).forEach(function (el) {
            observer.observe(el);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
