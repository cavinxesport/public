(function () {
  var wrappers = document.querySelectorAll('.cavinx-faq');
  if (!wrappers.length) return;

  wrappers.forEach(function (faq) {
    var multiOpen = faq.getAttribute('data-multi-open') === '1';
    var items = Array.prototype.slice.call(faq.querySelectorAll('.cavinx-faq__item'));

    function closeItem(item) {
      var btn = item.querySelector('.cavinx-faq__button');
      var panel = item.querySelector('.cavinx-faq__panel');
      item.classList.remove('is-open');
      if (btn) btn.setAttribute('aria-expanded', 'false');
      if (panel) panel.setAttribute('hidden', 'hidden');
    }

    function openItem(item) {
      var btn = item.querySelector('.cavinx-faq__button');
      var panel = item.querySelector('.cavinx-faq__panel');
      item.classList.add('is-open');
      if (btn) btn.setAttribute('aria-expanded', 'true');
      if (panel) panel.removeAttribute('hidden');
    }

    items.forEach(function (item) {
      var btn = item.querySelector('.cavinx-faq__button');
      if (!btn) return;

      btn.addEventListener('click', function () {
        var isOpen = item.classList.contains('is-open');

        if (!multiOpen) {
          items.forEach(function (other) {
            if (other !== item) closeItem(other);
          });
        }

        if (isOpen) closeItem(item);
        else openItem(item);
      });
    });
  });
})();
