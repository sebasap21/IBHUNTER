/* ============================================================
   IBHUNTER - JS COMPARTIDO DEL HEADER
   - Menú móvil (abrir / cerrar con botón, overlay, enlaces y Esc)
   - Header compacto al hacer scroll (clase .shrink)
   Se carga desde resources/views/partials/footer.blade.php
   ============================================================ */
(function () {
    'use strict';

    var header  = document.getElementById('ibgHeader');
    var btn     = document.getElementById('mobileMenuBtn');
    var menu    = document.getElementById('mobileMenu');
    var closeBt = document.getElementById('mobileCloseBtn');
    var overlay = document.getElementById('mobileOverlay');

    /* ---------- Menú móvil ---------- */
    function openMenu() {
        if (!menu || !overlay) { return; }
        menu.classList.add('show');
        overlay.classList.add('show');
        if (btn) { btn.setAttribute('aria-expanded', 'true'); }
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        if (!menu || !overlay) { return; }
        menu.classList.remove('show');
        overlay.classList.remove('show');
        if (btn) { btn.setAttribute('aria-expanded', 'false'); }
        document.body.style.overflow = '';
    }

    function toggleMenu() {
        if (!menu) { return; }
        if (menu.classList.contains('show')) {
            closeMenu();
        } else {
            openMenu();
        }
    }

    if (btn)     { btn.addEventListener('click', function (e) { e.stopPropagation(); toggleMenu(); }); }
    if (closeBt) { closeBt.addEventListener('click', function (e) { e.stopPropagation(); closeMenu(); }); }
    if (overlay) { overlay.addEventListener('click', function (e) { e.stopPropagation(); closeMenu(); }); }

    document.querySelectorAll('.mobile-menu-links a').forEach(function (link) {
        link.addEventListener('click', closeMenu);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeMenu(); }
    });

    /* ---------- Header compacto al hacer scroll ---------- */
    function onScroll() {
        if (header) { header.classList.toggle('shrink', window.scrollY > 40); }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();

/* ---------- Burbuja móvil arrastrable en landscape ---------- */
(function () {
    var floatingBtn = document.getElementById('mobileMenuBtn');
    if (!floatingBtn) return;

    var dragging = false;
    var moved = false;
    var startX = 0;
    var startY = 0;
    var startLeft = 0;
    var startTop = 0;

    function isLandscapeMobile() {
        return window.matchMedia('(orientation: landscape) and (max-height: 500px)').matches;
    }

    floatingBtn.addEventListener('pointerdown', function (e) {
        if (!isLandscapeMobile()) return;

        dragging = true;
        moved = false;
        startX = e.clientX;
        startY = e.clientY;

        var rect = floatingBtn.getBoundingClientRect();
        startLeft = rect.left;
        startTop = rect.top;

        floatingBtn.style.left = startLeft + 'px';
        floatingBtn.style.top = startTop + 'px';
        floatingBtn.style.right = 'auto';
        floatingBtn.style.bottom = 'auto';
        floatingBtn.setPointerCapture(e.pointerId);
    });

    floatingBtn.addEventListener('pointermove', function (e) {
        if (!dragging || !isLandscapeMobile()) return;

        var dx = e.clientX - startX;
        var dy = e.clientY - startY;

        if (Math.abs(dx) > 4 || Math.abs(dy) > 4) {
            moved = true;
        }

        var maxLeft = window.innerWidth - floatingBtn.offsetWidth - 6;
        var maxTop = window.innerHeight - floatingBtn.offsetHeight - 6;

        var newLeft = Math.max(6, Math.min(maxLeft, startLeft + dx));
        var newTop = Math.max(6, Math.min(maxTop, startTop + dy));

        floatingBtn.style.left = newLeft + 'px';
        floatingBtn.style.top = newTop + 'px';
    });

    floatingBtn.addEventListener('pointerup', function (e) {
        if (!dragging) return;
        dragging = false;

        if (floatingBtn.hasPointerCapture(e.pointerId)) {
            floatingBtn.releasePointerCapture(e.pointerId);
        }

        /* Si se arrastró, evitamos que el gesto abra el menú. */
        if (moved) {
            e.preventDefault();
            floatingBtn.dataset.wasDragged = 'true';
            setTimeout(function () {
                delete floatingBtn.dataset.wasDragged;
            }, 0);
        }
    });

    floatingBtn.addEventListener('click', function (e) {
        if (floatingBtn.dataset.wasDragged === 'true') {
            e.preventDefault();
            e.stopImmediatePropagation();
        }
    }, true);

    window.addEventListener('resize', function () {
        if (!isLandscapeMobile()) {
            floatingBtn.style.left = '';
            floatingBtn.style.top = '';
            floatingBtn.style.right = '';
            floatingBtn.style.bottom = '';
        }
    });
})();
