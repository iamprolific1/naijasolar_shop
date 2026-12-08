(() => {
  const dialog = document.querySelector('#quote-dialog');
  if (!(dialog instanceof HTMLDialogElement)) return;

  const image = dialog.querySelector('[data-quote-image]');
  const name = dialog.querySelector('[data-quote-name]');
  const brand = dialog.querySelector('[data-quote-brand]');
  const capacity = dialog.querySelector('[data-quote-capacity]');
  const price = dialog.querySelector('[data-quote-price]');
  const error = dialog.querySelector('[data-quote-error]');
  const fallback = dialog.querySelector('[data-quote-fallback]');
  const continueButton = dialog.querySelector('[data-quote-continue]');
  let selectedProduct = '';

  document.querySelectorAll('[data-quote-trigger]').forEach(trigger => {
    trigger.addEventListener('click', event => {
      event.preventDefault();
      selectedProduct = trigger.dataset.quoteProduct || '';
      name.textContent = trigger.dataset.productName || 'Solar package';
      brand.textContent = trigger.dataset.productBrand || '';
      capacity.textContent = trigger.dataset.productCapacity || '';
      const showPrice = trigger.dataset.productShowPrice === '1';
      if (price) {
        price.hidden = !showPrice;
        price.textContent = showPrice ? (trigger.dataset.productPrice || 'Price on request') : '';
      }
      image.src = trigger.dataset.productImage || '';
      image.alt = trigger.dataset.productName ? `${trigger.dataset.productName} solar package` : 'Selected solar package';
      error.hidden = true;
      error.textContent = '';
      fallback.hidden = true;
      fallback.removeAttribute('href');
      continueButton.disabled = false;
      continueButton.textContent = 'Continue to WhatsApp';
      if (!dialog.open) dialog.showModal();
    });
  });

  dialog.querySelectorAll('[data-quote-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
  dialog.addEventListener('close', () => { selectedProduct = ''; });

  continueButton.addEventListener('click', async () => {
    if (!selectedProduct || continueButton.disabled) return;
    const endpoint = document.querySelector('[data-quote-trigger]')?.dataset.quoteEndpoint;
    if (!endpoint) return showError('We could not prepare the WhatsApp enquiry. Please try again or contact an advisor.');

    continueButton.disabled = true;
    continueButton.setAttribute('aria-busy', 'true');
    continueButton.textContent = 'Preparing enquiry…';
    error.hidden = true;
    try {
      const response = await fetch(`${endpoint.replace(/\/$/, '')}/${encodeURIComponent(selectedProduct)}`, {
        method: 'GET', credentials: 'same-origin', headers: { Accept: 'application/json' }, cache: 'no-store',
      });
      const result = await response.json();
      if (!response.ok || !result.ok || typeof result.url !== 'string' || !result.url.startsWith('https://wa.me/')) {
        throw new Error(result.message || 'We could not prepare the WhatsApp enquiry. Please try again.');
      }
      fallback.href = result.url;
      fallback.hidden = false;
      window.location.assign(result.url);
    } catch (failure) {
      showError(failure.message || 'We could not open WhatsApp. Please try again or contact an advisor.');
      continueButton.disabled = false;
      continueButton.textContent = 'Try WhatsApp again';
    } finally {
      continueButton.removeAttribute('aria-busy');
    }
  });

  function showError(message) {
    error.textContent = message;
    error.hidden = false;
  }
})();
