@extends('layouts.app')
@section('titulo', 'Compra')
@section('conteudo')
<h1 class="h3 mb-3">Compra · {{ $compra->documento }}</h1>
<div class="card card-body mb-3"><dl class="row mb-0">
  <dt class="col-sm-3">Fornecedor</dt><dd class="col-sm-9">{{ $compra->fornecedor->nome }}</dd>
  <dt class="col-sm-3">Data</dt><dd class="col-sm-9">{{ $compra->data->format('d/m/Y') }}</dd>
  <dt class="col-sm-3">Forma de pagamento</dt><dd class="col-sm-9">{{ $compra->formaPagamento->descricao }}</dd>
  <dt class="col-sm-3">Valor</dt><dd class="col-sm-9 fw-bold">R$ {{ number_format($compra->valor, 2, ',', '.') }}</dd>
</dl></div>
<div class="card mb-3"><div class="card-header bg-white fw-semibold">Itens</div>
  <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Produto</th><th>Quantidade</th><th>Valor unitário</th><th>Valor total</th></tr></thead><tbody>
  @foreach($compra->itens as $i)<tr><td>{{ $i->produto->nome }}</td><td>{{ $i->quantidade }}</td><td>R$ {{ number_format($i->valor_unitario, 2, ',', '.') }}</td><td>R$ {{ number_format($i->valor_total, 2, ',', '.') }}</td></tr>@endforeach
  </table></div>
</div>
<div class="card mb-3"><div class="card-header bg-white fw-semibold">Contas a pagar geradas</div>
  <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Vencimento</th><th>Valor</th><th>Situação</th></tr></thead><tbody>
  @forelse($compra->contasPagar as $cp)<tr><td>{{ $cp->data_vencimento->format('d/m/Y') }}</td><td>R$ {{ number_format($cp->valor, 2, ',', '.') }}</td><td><x-selo-estado :v="$cp->estado" /></td></tr>
  @empty<tr><td colspan="3" class="text-center text-muted py-4">Nenhuma conta a pagar lançada para esta compra ainda. <a href="{{ route('admin.contas-pagar.criar') }}">Lançar</a>.</td></tr>@endforelse
  </table></div>
</div>
<a class="btn btn-outline-secondary" href="{{ route('admin.compras.index') }}"><i class="bi bi-arrow-left"></i> Voltar</a>
@endsection
