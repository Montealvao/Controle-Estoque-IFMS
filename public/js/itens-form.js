function montarItens(container, produtos, opts) {
  opts = Object.assign({
    comValor: true,
    prefixo: 'itens'
  }, opts);

  let idx = 0;

  const totalEl = document.getElementById(opts.totalId);

  // Organiza os produtos pelo ID para localizar seus dados.
  const produtosPorId = {};

  produtos.forEach(produto => {
    produtosPorId[produto.id] = produto;
  });

  const brl = valor => Number(valor).toLocaleString('pt-BR', {
    style: 'currency',
    currency: 'BRL'
  });

  function recalcular() {
    if (!opts.comValor) return;

    let soma = 0;

    container.querySelectorAll('tr').forEach(tr => {
      const quantidade = Number(tr.querySelector('.q').value) || 0;
      const valorUnitario = Number(tr.querySelector('.v').value) || 0;

      const totalItem = quantidade * valorUnitario;

      soma += totalItem;

      tr.querySelector('.t').textContent = brl(totalItem);
    });

    if (totalEl) {
      totalEl.textContent = brl(soma);
    }
  }

  // Atualiza o preço conforme o produto selecionado.
  function atualizarProduto(select, valorInput, tr) {
    const produtoId = select.value;
    const produto = produtosPorId[produtoId];

    if (valorInput) {
      valorInput.value = produto
        ? Number(produto.valor_compra || 0).toFixed(2)
        : '0.00';
    }

    recalcular();
  }

  function linha(prodId, qtd) {
    const i = idx++;

    const tr = document.createElement('tr');

    // Campo de seleção de produto.
    const tdProduto = document.createElement('td');
    const select = document.createElement('select');

    select.name = `${opts.prefixo}[${i}][produto_id]`;
    select.className = 'form-select';
    select.required = true;

    select.add(new Option('Selecione um produto', ''));

    produtos.forEach(produto => {
      const option = new Option(
        `${produto.nome} — ${produto.categoria} (Estoque: ${produto.qtde_estoque})`,
        produto.id
      );

      select.add(option);
    });

    tdProduto.appendChild(select);
    tr.appendChild(tdProduto);

    // Campo de quantidade que será comprada.
    const tdQuantidade = document.createElement('td');
    const inputQuantidade = document.createElement('input');

    inputQuantidade.type = 'number';
    inputQuantidade.min = '1';
    inputQuantidade.step = '1';
    inputQuantidade.name = `${opts.prefixo}[${i}][quantidade]`;
    inputQuantidade.value = qtd || 1;
    inputQuantidade.className = 'form-control q';
    inputQuantidade.required = true;

    tdQuantidade.appendChild(inputQuantidade);
    tr.appendChild(tdQuantidade);

    if (opts.comValor) {
      // Campo de valor unitário.
      const tdValor = document.createElement('td');
      const inputValor = document.createElement('input');

      inputValor.type = 'number';
      inputValor.step = '0.01';
      inputValor.min = '0';
      inputValor.name = `${opts.prefixo}[${i}][valor_unitario]`;
      inputValor.value = '0.00';
      inputValor.className = 'form-control v';
      inputValor.readOnly = true;
      inputValor.required = true;

      tdValor.appendChild(inputValor);
      tr.appendChild(tdValor);

      // Total do item.
      const tdTotal = document.createElement('td');

      tdTotal.className = 't text-end';
      tdTotal.textContent = brl(0);

      tr.appendChild(tdTotal);

      // Atualiza o preço quando trocar o produto.
      select.addEventListener('change', () => {
        atualizarProduto(select, inputValor, tr);
      });

      // Atualiza os totais quando mudar a quantidade.
      inputQuantidade.addEventListener('input', recalcular);
    }

    // Botão para remover a linha.
    const tdRemover = document.createElement('td');
    const botao = document.createElement('button');

    botao.type = 'button';
    botao.className = 'btn btn-sm btn-outline-terracota remover';
    botao.setAttribute('aria-label', 'Remover item');
    botao.innerHTML = '<i class="bi bi-x"></i>';

    tdRemover.appendChild(botao);
    tr.appendChild(tdRemover);

    // Restaura o produto caso esteja editando/preenchendo uma linha.
    if (prodId) {
      select.value = prodId;
    }

    container.appendChild(tr);

    if (opts.comValor) {
      atualizarProduto(select, tr.querySelector('.v'), tr);
    }

    return tr;
  }

  // Remoção de itens.
  container.addEventListener('click', e => {
    const botao = e.target.closest('.remover');

    if (botao && container.rows.length > 1) {
      botao.closest('tr').remove();
      recalcular();
    }
  });

  return linha;
}