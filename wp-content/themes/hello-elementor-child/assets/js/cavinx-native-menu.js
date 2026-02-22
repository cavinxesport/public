(function () {
  var menus = document.querySelectorAll('.cavinx-native-menu');
  if (!menus.length) return;

  menus.forEach(function (menu) {
    var toggle = menu.querySelector('.cavinx-native-menu__toggle');
    var panel = menu.querySelector('.cavinx-native-menu__panel');
    var breakpoint = parseInt(menu.getAttribute('data-breakpoint') || '1024', 10);

    function isMobile() {
      return window.matchMedia('(max-width: ' + breakpoint + 'px)').matches;
    }

    function closeAll() {
      menu.classList.remove('is-open');
      menu.querySelectorAll('.menu-item-has-children.is-open').forEach(function (item) {
        item.classList.remove('is-open');
      });
      if (toggle) toggle.setAttribute('aria-expanded', 'false');
    }

    if (toggle && panel) {
      toggle.addEventListener('click', function () {
        var isOpen = menu.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      });
    }

    menu.querySelectorAll('.menu-item-has-children > a').forEach(function (anchor) {
      anchor.addEventListener('click', function (event) {
        if (!isMobile()) return;
        var li = anchor.parentElement;
        if (!li) return;

        if (!li.classList.contains('is-open')) {
          event.preventDefault();
          li.parentElement.querySelectorAll(':scope > .menu-item-has-children.is-open').forEach(function (sibling) {
            if (sibling !== li) sibling.classList.remove('is-open');
          });
          li.classList.add('is-open');
        } else {
          li.classList.remove('is-open');
        }
      });
    });

    document.addEventListener('click', function (event) {
      if (!menu.contains(event.target)) {
        closeAll();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeAll();
      }
    });

    window.addEventListener('resize', function () {
      if (!isMobile()) {
        menu.querySelectorAll('.menu-item-has-children.is-open').forEach(function (item) {
          item.classList.remove('is-open');
        });
      }
    });
  });
})();
