(() => {
  const toggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-nav]');

  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  const counter = document.querySelector('[data-count-up]');
  if (counter) {
    const target = Number(counter.getAttribute('data-count-up') || '0');
    const duration = 1100;
    const start = performance.now();

    const tick = (now) => {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      counter.textContent = String(Math.round(target * eased));
      if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
  }

  document.querySelectorAll('.category-tile, .quiz-card, .result-hero').forEach((el, index) => {
    el.style.setProperty('--reveal-delay', `${index * 60}ms`);
    el.classList.add('reveal-in');
  });
})();
