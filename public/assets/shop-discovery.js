(() => {
  const form = document.querySelector('#catalog-form');
  if (!form) return;
  const search = form.querySelector('input[name="q"]');
  const clear = form.querySelector('.search-clear');
  let timer;
  search?.addEventListener('input', () => {
    clear.hidden = search.value.length === 0;
    window.clearTimeout(timer);
    timer = window.setTimeout(() => form.requestSubmit(), 400);
  });
  clear?.addEventListener('click', () => { search.value = ''; clear.hidden = true; form.requestSubmit(); });
  form.querySelectorAll('select').forEach(select => select.addEventListener('change', () => form.requestSubmit()));
})();
