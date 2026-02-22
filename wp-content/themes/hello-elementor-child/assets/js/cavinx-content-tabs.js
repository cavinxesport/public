(function () {
  var wrappers = document.querySelectorAll('.cavinx-content-tabs');
  if (!wrappers.length) return;

  wrappers.forEach(function (wrap) {
    var tabs = Array.prototype.slice.call(wrap.querySelectorAll('.cavinx-content-tabs__tab'));
    var panels = Array.prototype.slice.call(wrap.querySelectorAll('.cavinx-content-tabs__panel'));
    if (!tabs.length || !panels.length) return;

    var startIndex = parseInt(wrap.getAttribute('data-start-index') || '0', 10);
    if (isNaN(startIndex) || startIndex < 0 || startIndex >= tabs.length) startIndex = 0;
    var syncHash = wrap.getAttribute('data-sync-hash') === '1';

    function activate(index, pushHash) {
      tabs.forEach(function (tab, i) {
        var panelId = tab.getAttribute('data-panel');
        var panel = panelId ? document.getElementById(panelId) : null;
        var active = i === index;

        tab.setAttribute('aria-selected', active ? 'true' : 'false');
        tab.setAttribute('tabindex', active ? '0' : '-1');
        if (panel) {
          if (active) panel.removeAttribute('hidden');
          else panel.setAttribute('hidden', 'hidden');
        }
      });

      if (syncHash && pushHash) {
        var hash = tabs[index].getAttribute('data-hash');
        if (hash && window.history && window.history.replaceState) {
          window.history.replaceState(null, '', '#' + hash);
        }
      }
    }

    tabs.forEach(function (tab, idx) {
      tab.addEventListener('click', function () {
        activate(idx, true);
      });

      tab.addEventListener('keydown', function (event) {
        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
        event.preventDefault();

        var next = idx;
        if (event.key === 'ArrowRight') next = (idx + 1) % tabs.length;
        if (event.key === 'ArrowLeft') next = (idx - 1 + tabs.length) % tabs.length;

        activate(next, true);
        tabs[next].focus();
      });
    });

    var selectedFromHash = -1;
    if (syncHash && window.location.hash) {
      var cleanHash = window.location.hash.replace(/^#/, '').trim();
      selectedFromHash = tabs.findIndex(function (tab) {
        return tab.getAttribute('data-hash') === cleanHash;
      });
    }

    activate(selectedFromHash >= 0 ? selectedFromHash : startIndex, false);
  });
})();
