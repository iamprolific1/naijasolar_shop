(() => {
  document.querySelectorAll('.review-rating-options').forEach(group => {
    const inputs = [...group.querySelectorAll('input[type="radio"]')];
    const paint = () => {
      const selected = Number(group.querySelector('input:checked')?.value || 0);
      inputs.forEach(input => {
        const label = group.querySelector(`label[for="${CSS.escape(input.id)}"]`);
        if (label) label.classList.toggle('is-selected', Number(input.value) <= selected);
      });
    };
    inputs.forEach(input => input.addEventListener('change', paint));
    paint();
  });
})();
