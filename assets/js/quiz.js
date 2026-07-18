(() => {
  const panel = document.querySelector('[data-quiz-timer]');
  const form = document.querySelector('[data-quiz-form]');
  if (!panel || !form) return;

  const display = panel.querySelector('[data-timer-display]');
  const elapsedInput = form.querySelector('[data-elapsed-input]');
  const submitBtn = form.querySelector('[data-submit-quiz]');
  let remaining = Number(panel.getAttribute('data-limit') || '0');
  const total = remaining;
  let submitted = false;

  const format = (seconds) => {
    const m = Math.floor(seconds / 60);
    const s = seconds % 60;
    return `${String(m).padStart(2, '0')}:${String(s).padStart(2, '0')}`;
  };

  const syncElapsed = () => {
    if (elapsedInput) {
      elapsedInput.value = String(Math.max(0, total - remaining));
    }
  };

  const autoSubmit = () => {
    if (submitted) return;
    submitted = true;
    syncElapsed();
    if (submitBtn) submitBtn.disabled = true;
    panel.classList.add('is-expired');
    if (display) display.textContent = '00:00';
    form.querySelectorAll('input[required]').forEach((input) => {
      input.required = false;
    });
    form.submit();
  };

  if (display) display.textContent = format(remaining);

  const timer = window.setInterval(() => {
    remaining -= 1;
    syncElapsed();

    if (remaining <= 30) {
      panel.classList.add('is-warning');
    }

    if (remaining <= 0) {
      window.clearInterval(timer);
      autoSubmit();
      return;
    }

    if (display) display.textContent = format(remaining);
  }, 1000);

  form.addEventListener('submit', () => {
    submitted = true;
    syncElapsed();
    if (submitBtn) submitBtn.disabled = true;
    window.clearInterval(timer);
  });
})();
