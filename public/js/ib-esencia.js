/* ib-esencia.js – Animación de entrada de tarjetas */
document.documentElement.classList.add('js');

if ('IntersectionObserver' in window) {
  const cards = document.querySelectorAll('.esencia-card');
  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.transition = 'opacity 0.7s ease-out, transform 0.7s ease-out, filter 0.7s ease-out';
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        entry.target.style.filter = 'blur(0)';
        obs.unobserve(entry.target);
      }
    });
  }, {threshold: 0.2});

  cards.forEach((card, i) => {
    // initial hidden state
    card.style.opacity = '0';
    card.style.transform = 'translateY(28px)';
    card.style.filter = 'blur(6px)';
    // staggered start
    setTimeout(() => observer.observe(card), i * 120);
  });
}
