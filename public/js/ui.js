// Comportamentos apenas visuais: toasts, exclusão simulada e formulários demonstrativos.
function toast(msg, tipo = 'success') {
  const c = document.getElementById('toasts'), t = document.createElement('div');
  t.className = 'toast align-items-center text-bg-' + tipo + ' border-0 show';
  t.setAttribute('role', 'status');
  t.innerHTML = '<div class="d-flex"><div class="toast-body"></div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fechar"></button></div>';
  t.querySelector('.toast-body').textContent = msg;
  c.appendChild(t); setTimeout(() => t.remove(), 3500);
}
// Interações visuais: confirmação de exclusão e realce do campo de busca.
document.addEventListener('submit', e => {
  const f = e.target;
  if (f.hasAttribute('data-confirmar') && !confirm(f.dataset.confirmar)) e.preventDefault();
});
document.querySelectorAll('[data-autofoco]').forEach(el => el.focus());