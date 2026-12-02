(function () {
  'use strict';

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ============================================================
     ANIMACIÓN MÁQUINA DE ESCRIBIR (TYPEWRITER EFFECT) - MOTION.DEV
     Escribe el titular #home-title carácter por carácter con
     cadencia realista y cursor parpadeante animado con Motion.
     ============================================================ */
  function initTypewriterEffect() {
    var title = document.getElementById('home-title');
    if (!title) return;

    var fullText = title.textContent.trim().replace(/\s+/g, ' ');
    title.setAttribute('aria-label', fullText);

    if (reducedMotion) {
      return;
    }

    // Extraer texto normal y texto destacado (.hero-highlight)
    var highlightEl = title.querySelector('.hero-highlight');
    var normalText = '';
    var highlightText = '';

    if (highlightEl) {
      highlightText = highlightEl.textContent.trim();
      var childNodes = Array.prototype.slice.call(title.childNodes);
      childNodes.forEach(function (node) {
        if (node.nodeType === Node.TEXT_NODE) {
          normalText += node.textContent;
        }
      });
      normalText = normalText.replace(/\s+$/, ' ');
    } else {
      normalText = fullText;
    }

    // Preparar el DOM
    title.innerHTML = '';
    title.classList.add('typewriter-active');

    var textSpan = document.createElement('span');
    textSpan.className = 'typewriter-text';

    var highlightSpan = null;
    if (highlightText) {
      highlightSpan = document.createElement('span');
      highlightSpan.className = 'hero-highlight typewriter-highlight';
    }

    var cursor = document.createElement('span');
    cursor.className = 'typewriter-cursor';
    cursor.setAttribute('aria-hidden', 'true');

    title.appendChild(textSpan);
    if (highlightSpan) {
      title.appendChild(highlightSpan);
    }
    title.appendChild(cursor);

    // Animación del cursor con Motion.dev (o fallback nativo)
    var cursorControls = null;
    (async function () {
      try {
        var motion = await import('https://cdn.jsdelivr.net/npm/motion@latest/+esm');
        if (motion && typeof motion.animate === 'function') {
          cursorControls = motion.animate(
            cursor,
            { opacity: [1, 0, 1] },
            { duration: 0.75, repeat: Infinity, easing: 'steps(2, start)' }
          );
        }
      } catch (e) {
        cursor.classList.add('typewriter-cursor-blink');
      }
    })();

    // Escritura carácter por carácter con variación humana
    var normalIndex = 0;
    var highlightIndex = 0;
    var startDelay = 220;

    function getVariance() {
      return Math.floor(Math.random() * 26) - 13; // entre -13ms y +13ms
    }

    function typeNextChar() {
      // 1. Escribir texto base
      if (normalIndex < normalText.length) {
        var char = normalText.charAt(normalIndex);
        textSpan.textContent += char;
        normalIndex++;

        var delay = 36 + getVariance();
        if (char === ' ') delay += 40;
        if (char === ',' || char === '.') delay += 120;

        setTimeout(typeNextChar, Math.max(18, delay));
        return;
      }

      // Pausa previa al texto destacado
      if (normalIndex === normalText.length && highlightIndex === 0 && highlightText) {
        normalIndex++;
        setTimeout(typeNextChar, 140);
        return;
      }

      // 2. Escribir texto destacado ("talento extraordinario.")
      if (highlightSpan && highlightIndex < highlightText.length) {
        var hChar = highlightText.charAt(highlightIndex);
        highlightSpan.textContent += hChar;
        highlightIndex++;

        var hDelay = 42 + getVariance();
        if (hChar === ' ') hDelay += 45;
        if (hChar === '.') hDelay += 180;

        setTimeout(typeNextChar, Math.max(22, hDelay));
        return;
      }

      // 3. Finalización: parpadeo final y desvanecimiento suave del cursor
      setTimeout(function () {
        (async function () {
          try {
            var motion = await import('https://cdn.jsdelivr.net/npm/motion@latest/+esm');
            if (motion && typeof motion.animate === 'function') {
              if (cursorControls && typeof cursorControls.stop === 'function') {
                cursorControls.stop();
              }
              motion.animate(cursor, { opacity: 0 }, { duration: 0.6 });
              return;
            }
          } catch (e) {}
          cursor.style.transition = 'opacity 0.6s ease';
          cursor.style.opacity = '0';
        })();
      }, 3500);
    }

    setTimeout(typeNextChar, startDelay);
  }

  /* ============================================================
     BOTONES SERA.UI - BRILLO REACTIVO AL CURSOR
     Calcula la posición del puntero sobre el botón para proyectar
     el spotlight dinámico (--glow-x, --glow-y) en tiempo real.
     ============================================================ */
  function initReactiveGlowButtons() {
    var buttons = document.querySelectorAll('.btn-reactive-glow, .btn-modern-secondary');
    buttons.forEach(function (btn) {
      btn.addEventListener('mousemove', function (e) {
        var rect = btn.getBoundingClientRect();
        var x = e.clientX - rect.left;
        var y = e.clientY - rect.top;
        btn.style.setProperty('--glow-x', x + 'px');
        btn.style.setProperty('--glow-y', y + 'px');
      });
      btn.addEventListener('mouseleave', function () {
        btn.style.removeProperty('--glow-x');
        btn.style.removeProperty('--glow-y');
      });
    });
  }

  var start = function () {
    initTypewriterEffect();
    initReactiveGlowButtons();

    if (reducedMotion) return;

    var revealTargets = [
      '.hero-content-modern > p', '.hero-buttons-modern', '.hero-kpis-modern .kpi-item',
      '.intro-superior-box', '.bloque-principal-wrapper', '.esencia-card', '.service-card',
      '.diff-card', '.method-card', '.comparativa-card', '.costos-card', '.control-card',
      '.sd-service-box', '.sd-process-item', '.contact-container-card', '.info-box-contact',
      '.home-capability-card', '.nosotros-process-consulting-image',
      '.nosotros-expertise-heading', '.nosotros-expertise-card', '.nosotros-expertise-regulatory'
    ].join(',');
    var items = Array.prototype.slice.call(document.querySelectorAll(revealTargets));
    var progress = document.createElement('div');
    progress.className = 'engineering-progress';
    progress.setAttribute('aria-hidden', 'true');
    document.body.prepend(progress);

    var expertiseCardIndex = 0;
    items.forEach(function (item, index) {
      item.setAttribute('data-ib-reveal', '');
      var delay = (index % 4) * 65;
      if (item.classList.contains('nosotros-expertise-heading')) {
        delay = 0;
      } else if (item.classList.contains('nosotros-expertise-card')) {
        delay = expertiseCardIndex * 75;
        expertiseCardIndex += 1;
      } else if (item.classList.contains('nosotros-expertise-regulatory')) {
        delay = 450;
      }
      item.style.setProperty('--ib-reveal-delay', delay + 'ms');
    });

    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });

      document.body.classList.add('ib-motion');
      items.forEach(function (item) { observer.observe(item); });
    }

    var updateProgress = function () {
      var scrollable = document.documentElement.scrollHeight - window.innerHeight;
      var ratio = scrollable > 0 ? window.scrollY / scrollable : 0;
      progress.style.width = Math.min(100, Math.max(0, ratio * 100)) + '%';
    };
    window.addEventListener('scroll', updateProgress, { passive: true });
    updateProgress();
  };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start, { once: true });
  else start();
})();
