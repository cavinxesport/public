(function () {
  const portal = document.querySelector(".cavinx-auth-portal");
  if (!portal) return;

  const cards = document.querySelectorAll(".cavinx-auth-portal__card");
  cards.forEach(function (card) {
    const socialWrap = card.querySelector(".cavinx-auth-portal__social");
    if (!socialWrap) return;

    card.querySelectorAll(".nsl-container, .nsl-separator, .nsl-clear, .nsl-or").forEach(function (el) {
      if (socialWrap.contains(el)) return;
      el.style.display = "none";
    });
  });

  portal.addEventListener("mousemove", function (event) {
    const rect = portal.getBoundingClientRect();
    const x = ((event.clientX - rect.left) / rect.width) * 100;
    const y = ((event.clientY - rect.top) / rect.height) * 100;
    portal.style.setProperty("--mouse-x", x.toFixed(2) + "%");
    portal.style.setProperty("--mouse-y", y.toFixed(2) + "%");
  });
})();
