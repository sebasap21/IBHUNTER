document.addEventListener('DOMContentLoaded', function () {
  var cards = document.querySelectorAll('.ib-flip-card');
  cards.forEach(function (card) {
    function toggle(e) {
      if (e.target.closest('a, button:not(.ib-flip-card)')) return;
      var isFlipped = card.classList.toggle('is-flipped');
      card.setAttribute('aria-pressed', isFlipped ? 'true' : 'false');
    }
    card.addEventListener('click', toggle);
    card.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        if (e.target.closest('a, button:not(.ib-flip-card)')) return;
        e.preventDefault();
        toggle(e);
      }
    });
  });
});

