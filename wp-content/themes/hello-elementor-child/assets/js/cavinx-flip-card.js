(function () {
  var cards = document.querySelectorAll('.cavinx-flip-card');
  if (!cards.length) return;

  var isTouch = window.matchMedia('(hover: none), (pointer: coarse), (max-width: 1024px)').matches;

  cards.forEach(function (card) {
    var toggle = card.querySelector('.cavinx-flip-card__toggle');
    var closeBtn = card.querySelector('.cavinx-flip-card__close');

    if (!toggle) return;

    function setFlip(open) {
      card.classList.toggle('is-flipped', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    toggle.addEventListener('click', function () {
      if (!isTouch) return;
      setFlip(!card.classList.contains('is-flipped'));
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        setFlip(false);
      });
    }
  });
})();
