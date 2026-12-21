// Interações visuais: confirmação de exclusão e realce do campo de busca.
document.addEventListener('submit', e => {
  const f = e.target;
  if (f.hasAttribute('data-confirmar') && !confirm(f.dataset.confirmar)) e.preventDefault();
});
document.querySelectorAll('[data-autofoco]').forEach(el => el.focus());
