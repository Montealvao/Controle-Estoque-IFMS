// Monta linhas de itens (produto + quantidade [+ valor unitário]) com nomes indexados
// no formato que o Laravel espera: itens[0][produto_id], itens[0][quantidade], ...
function montarItens(container, produtos, opts) {
  opts = Object.assign({ comValor: true, prefixo: 'itens' }, opts);
  let idx = 0;
  const totalEl = document.getElementById(opts.totalId);
  const brl = n => n.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
  const num = s => { s = String(s || '').trim(); if (s.includes(',')) s = s.replace(/\./g, '').replace(',', '.'); return parseFloat(s) || 0; };

  function recalcular() {
    if (!opts.comValor) return;
    let soma = 0;
    container.querySelectorAll('tr').forEach(tr => {
      const q = +tr.querySelector('.q').value || 0, v = num(tr.querySelector('.v').value);
      const t = q * v; soma += t;
      tr.querySelector('.t').textContent = brl(t);
    });
    if (totalEl) totalEl.textContent = brl(soma);
  }

  function linha(prodId, qtd, valor) {
    const i = idx++;
    const tr = document.createElement('tr');
    const opcoes = produtos.map(p => '<option value="' + p.id + '">' + p.nome + ' — ' + p.categoria + '</option>').join('');
    tr.innerHTML =
      '<td><select name="' + opts.prefixo + '[' + i + '][produto_id]" class="form-select" required>' + opcoes + '</select></td>' +
      '<td><input type="number" min="1" name="' + opts.prefixo + '[' + i + '][quantidade]" value="' + (qtd || 1) + '" class="form-control q" required></td>' +
      (opts.comValor
        ? '<td><input type="text" name="' + opts.prefixo + '[' + i + '][valor_unitario]" value="' + (valor || '') + '" class="form-control v" placeholder="0,00" required></td><td class="t text-end">—</td>'
        : '') +
      '<td><button type="button" class="btn btn-sm btn-outline-terracota remover" aria-label="Remover item"><i class="bi bi-x"></i></button></td>';
    if (prodId) tr.querySelector('select').value = prodId;
    container.appendChild(tr);
    recalcular();
    return tr;
  }

  container.addEventListener('click', e => {
    const b = e.target.closest('.remover');
    if (b && container.rows.length > 1) { b.closest('tr').remove(); recalcular(); }
  });
  container.addEventListener('input', recalcular);
  return linha;
}
