(() => {
  const accordion = document.querySelector('[data-faq-accordion]');
  if (!accordion) return;

  const triggers = [...accordion.querySelectorAll('.home-faq-trigger')];

  const closeItem = (trigger) => {
    const panel = document.getElementById(trigger.getAttribute('aria-controls'));
    trigger.setAttribute('aria-expanded', 'false');
    trigger.closest('.home-faq-item')?.classList.remove('is-open');
    if (!panel || panel.hidden) return;
    panel.classList.remove('is-visible');
    const finishClosing = () => {
      if (trigger.getAttribute('aria-expanded') === 'false') panel.hidden = true;
    };
    panel.addEventListener('transitionend', finishClosing, { once: true });
    window.setTimeout(finishClosing, 320);
  };

  const openItem = (trigger) => {
    const panel = document.getElementById(trigger.getAttribute('aria-controls'));
    if (!panel) return;
    panel.hidden = false;
    panel.inert = false;
    trigger.setAttribute('aria-expanded', 'true');
    trigger.closest('.home-faq-item')?.classList.add('is-open');
    requestAnimationFrame(() => panel.classList.add('is-visible'));
  };

  triggers.forEach((trigger) => {
    trigger.addEventListener('click', () => {
      if (trigger.getAttribute('aria-expanded') === 'true') {
        const panel = document.getElementById(trigger.getAttribute('aria-controls'));
        if (panel) panel.inert = true;
        closeItem(trigger);
        return;
      }
      triggers.forEach((other) => {
        if (other !== trigger && other.getAttribute('aria-expanded') === 'true') {
          const panel = document.getElementById(other.getAttribute('aria-controls'));
          if (panel) panel.inert = true;
          closeItem(other);
        }
      });
      openItem(trigger);
    });
  });
})();
