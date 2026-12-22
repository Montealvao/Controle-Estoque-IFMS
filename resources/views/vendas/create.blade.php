@extends('layouts.app')
@section('titulo', 'Nova compra')
@section('conteudo')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Nova compra</h1>
    <a class="btn btn-outline-secondary" href="{{ route('cliente.vendas.index') }}"><i class="bi bi-arrow-left"></i>
      Voltar</a>
  </div>
  <form class="card card-body" method="POST" action="{{ route('cliente.vendas.gravar') }}">
    @csrf
    <input type="hidden" name="tipo" value="compra_direta">
    <div class="row g-3 mb-3">
      <div class="col-md-6"><x-campo name="documento" label="Documento" /></div>
      <div class="col-md-6">
        <label class="form-label" for="forma_pagamento_id">Forma de pagamento *</label>
        <select name="forma_pagamento_id" id="forma_pagamento_id"
          class="form-select @error('forma_pagamento_id') is-invalid @enderror" required>
          <option value="">Selecione</option>
          @foreach($formasPagamento as $fp)
            <option value="{{ $fp->id }}" @selected(old('forma_pagamento_id') == $fp->id)>{{ $fp->descricao }}
              ({{ $fp->numero_parcelas }}x)</option>
          @endforeach
        </select>
        @error('forma_pagamento_id')
        <div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    <h2 class="h6 mb-2">Itens da venda</h2>
    @error('itens')
    <div class="alert alert-danger">{{ $message }}</div>@enderror
    <div id="itens-container">
      <div class="row g-2 mb-2 item-row">
        <div class="col-md-6">
          <select name="itens[0][produto_id]" class="form-select produto-select" required>
            <option value="">Selecione o produto</option>
            @foreach($produtos as $p)
              <option value="{{ $p->id }}" data-preco="{{ $p->valor_venda_calculado }}">
                {{ $p->nome }} (Estoque: {{ $p->qtde_estoque }} · R$
                {{ number_format($p->valor_venda_calculado, 2, ',', '.') }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3">
          <input type="number" name="itens[0][quantidade]" class="form-control" min="1" value="1" placeholder="Quantidade"
            required>
        </div>
        <div class="col-md-3">
          <input type="text" class="form-control preco-input" readonly>
        </div>
      </div>
    </div>
    <div class="mt-2 mb-4">
      <button type="button" class="btn btn-sm btn-outline-caramelo" id="add-item"><i class="bi bi-plus-lg"></i> Adicionar
        item</button>
    </div>

    <div class="d-flex gap-2">
      <button class="btn btn-caramelo">Finalizar venda</button>
      <a class="btn btn-outline-secondary" href="{{ route('cliente.vendas.index') }}">Cancelar</a>
    </div>
  </form>

  @push('js')
    <script>
      let idx = 1;
      document.addEventListener('change', (e) => {
        if (e.target.classList.contains('produto-select')) {
          const opt = e.target.selectedOptions[0];
          const row = e.target.closest('.item-row');
          if (opt && opt.dataset.preco) {
            row.querySelector('.preco-input').value = opt.dataset.preco;
          }
        }
      });
      document.getElementById('add-item')?.addEventListener('click', () => {
        const container = document.getElementById('itens-container');
        const first = container.querySelector('.item-row').cloneNode(true);
        first.querySelectorAll('select, input').forEach((el) => {
          el.name = el.name.replace(/\[\d+\]/, `[${idx}]`);
          if (el.tagName === 'INPUT') el.value = el.type === 'number' && el.min === '1' ? '1' : '';
          else el.selectedIndex = 0;
        });
        container.appendChild(first);
        idx++;
      });
    </script>
  @endpush
@endsection