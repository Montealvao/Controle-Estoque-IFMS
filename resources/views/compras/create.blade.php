@extends('layouts.app')
@section('titulo', 'Nova compra')
@section('conteudo')
  <h1 class="h3 mb-3">Nova compra</h1>
  <form novalidate method="POST" action="{{ route('admin.compras.gravar') }}">
    @csrf
    <div class="card card-body mb-3">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label" for="fornecedor_id">Fornecedor *</label>
          <select name="fornecedor_id" id="fornecedor_id" class="form-select @error('fornecedor_id') is-invalid @enderror"
            required>
            <option value="">Selecione</option>
            @foreach($fornecedores as $f)
            <option value="{{ $f->id }}" @selected(old('fornecedor_id') == $f->id)>{{ $f->nome }}</option>@endforeach
          </select>
          @error('fornecedor_id')
          <div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-3"><x-campo name="documento" label="Documento" :value="'NF-' . random_int(1000, 9999)" /></div>
        <div class="col-md-2"><x-campo name="data" label="Data" type="date" :value="date('Y-m-d')" /></div>
        <div class="col-md-3">
          <label class="form-label" for="forma_pagamento_id">Forma de pagamento *</label>
          <select name="forma_pagamento_id" id="forma_pagamento_id"
            class="form-select @error('forma_pagamento_id') is-invalid @enderror" required>
            <option value="">Selecione</option>
            @foreach($formasPagamento as $f)
            <option value="{{ $f->id }}">{{ $f->descricao }}</option>@endforeach
          </select>
          @error('forma_pagamento_id')
          <div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>
    <div class="card mb-3">
      <div class="card-header bg-white d-flex justify-content-between align-items-center"><strong>Itens da
          compra</strong><button type="button" class="btn btn-sm btn-outline-caramelo" id="add"><i class="bi bi-plus"></i>
          Adicionar item</button></div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Produto</th>
              <th style="width:120px">Quantidade</th>
              <th style="width:160px">Valor unitário</th>
              <th class="text-end">Total</th>
              <th></th>
            </tr>
          </thead>
          <tbody id="itens"></tbody>
        </table>
      </div>
      @error('itens')
      <div class="text-danger small p-2">{{ $message }}</div>@enderror
      <div class="card-footer bg-white text-end fs-5">Valor da compra: <strong id="total"></strong></div>
    </div>
    <button class="btn btn-caramelo">Registrar compra</button> <a class="btn btn-outline-secondary"
      href="{{ route('admin.compras.index') }}">Cancelar</a>
  </form>
  @push('js')
    <script src="{{ asset('js/itens-form.js') }}"></script>

    <script>
      const produtos = {{ Js::from(
      $produtos->map(function ($p) {
        return [
          'id' => $p->id,
          'nome' => $p->nome,
          'categoria' => $p->categoria->nome ?? '',
          'qtde_estoque' => $p->qtde_estoque,
          'valor_compra' => (float) $p->valor_compra
        ];
      })->values()
    ) }};

      const linha = montarItens(
        document.getElementById('itens'),
        produtos,
        { totalId: 'total' }
      );

      linha();

      document.getElementById('add').addEventListener('click', () => linha());
    </script>
  @endpush
@endsection