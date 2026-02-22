(function () {
  var menus = document.querySelectorAll('.cavinx-account-menu');
  if (!menus.length) return;

  menus.forEach(function (menu) {
    var userWrap = menu.querySelector('.cavinx-account-menu__user');
    var trigger = menu.querySelector('.cavinx-account-menu__trigger');
    if (!userWrap || !trigger) return;

    function closeMenu() {
      userWrap.classList.remove('is-open');
      trigger.setAttribute('aria-expanded', 'false');
    }

    trigger.addEventListener('click', function (event) {
      event.preventDefault();
      var isOpen = userWrap.classList.toggle('is-open');
      trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
      if (!menu.contains(event.target)) {
        closeMenu();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        closeMenu();
      }
    });
  });
})();
