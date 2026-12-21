@extends('layouts.app')
@section('titulo', 'Confirmar compra')
@section('conteudo')
<h1 class="h3 mb-3">Confirmar compra</h1>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header bg-white fw-semibold"><i class="bi bi-receipt"></i> Nota de compra (prévia)</div>
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-sm-4">Cliente</dt><dd class="col-sm-8">{{ auth()->user()->nome }}</dd>
          <dt class="col-sm-4">Produto</dt><dd class="col-sm-8">{{ $produto->nome }}</dd>
          <dt class="col-sm-4">Categoria</dt><dd class="col-sm-8">{{ $produto->categoria->nome ?? 'Sem categoria' }}</dd>
          <dt class="col-sm-4">Valor unitário</dt><dd class="col-sm-8" id="unit" data-valor="{{ $produto->valor_venda_calculado }}">R$ {{ number_format($produto->valor_venda_calculado, 2, ',', '.') }}</dd>
          <dt class="col-sm-4">Forma de pagamento</dt><dd class="col-sm-8">À vista (simulado)</dd>
        </dl>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <form method="POST" action="{{ route('cliente.comprar.gravar', $produto->id) }}" class="card card-body">
      @csrf
      <label class="form-label" for="quantidade">Quantidade *</label>
      <input type="number" name="quantidade" id="quantidade" min="1" max="{{ $produto->qtde_estoque }}"
        value="{{ old('quantidade', 1) }}" class="form-control @error('quantidade') is-invalid @enderror" required>
      @error('quantidade')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <div class="form-text">Estoque disponível: {{ $produto->qtde_estoque }} un.</div>

      <hr>
      <div class="d-flex justify-content-between"><span>Valor total (contas a pagar)</span><strong id="total" class="fs-5"></strong></div>
      <div class="mt-3 d-flex gap-2">
        <button class="btn btn-caramelo flex-fill">Pagar e confirmar</button>
        <a class="btn btn-outline-secondary" href="{{ route('produtos.show', $produto->id) }}">Cancelar</a>
      </div>
      <p class="form-text mt-2 mb-0">Ao confirmar, a quantidade comprada é debitada imediatamente do estoque do produto.</p>
    </form>
  </div>
</div>
@push('js')
<script>
const unit = +document.getElementById('unit').dataset.valor, qtd = document.getElementById('quantidade'), total = document.getElementById('total');
function calc() { total.textContent = ((+qtd.value || 0) * unit).toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'}); }
qtd.oninput = calc; calc();
</script>
@endpush
@endsection
