// ── Premium form validation ──
document.querySelectorAll('form[data-validate]').forEach(form => {
  const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');

  inputs.forEach(input => {
    input.addEventListener('blur', () => validateField(input));
    input.addEventListener('input', () => {
      if (input.classList.contains('error')) validateField(input);
    });
  });

  form.addEventListener('submit', e => {
    let valid = true;
    inputs.forEach(input => {
      if (!validateField(input)) valid = false;
    });
    if (!valid) {
      e.preventDefault();
      const firstError = form.querySelector('.error');
      if (firstError) firstError.focus();
    }
  });
});

function validateField(input) {
  const group = input.closest('.form-group');
  let errorEl = group ? group.querySelector('.field-error') : null;

  let message = '';
  if (!input.value.trim()) {
    message = 'Ce champ est requis.';
  } else if (input.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(input.value)) {
    message = 'Adresse e-mail invalide.';
  } else if (input.type === 'tel' && input.value && !/^[\d\s\+\-\(\)]{7,}$/.test(input.value)) {
    message = 'Numéro de téléphone invalide.';
  }

  if (message) {
    input.classList.add('error');
    input.style.borderColor = '#dc3545';
    if (group && !errorEl) {
      errorEl = document.createElement('span');
      errorEl.className = 'field-error';
      errorEl.style.cssText = 'font-size:.75rem;color:#dc3545;margin-top:.2rem;display:block;';
      group.appendChild(errorEl);
    }
    if (errorEl) errorEl.textContent = message;
    return false;
  } else {
    input.classList.remove('error');
    input.style.borderColor = '';
    if (errorEl) errorEl.remove();
    return true;
  }
}
