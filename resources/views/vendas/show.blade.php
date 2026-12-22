@extends('layouts.app')
@section('titulo', 'Detalhes da venda')
@section('conteudo')
@php($admin = auth()->user()?->papel?->nome === \App\Enums\EPapel::ADMINISTRADOR)
<div class="d-flex align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Venda · {{ $venda->documento }}</h1>
  <x-selo-estado :v="$venda->estado" />
</div>
<div class="card card-body mb-3">
  <dl class="row mb-0">
    <dt class="col-sm-3">Cliente</dt><dd class="col-sm-9">{{ $venda->cliente->nome ?? '—' }}</dd>
    <dt class="col-sm-3">Data</dt><dd class="col-sm-9">{{ $venda->data->format('d/m/Y') }}</dd>
    <dt class="col-sm-3">Forma de pagamento</dt><dd class="col-sm-9">{{ $venda->formaPagamento->descricao ?? '—' }}</dd>
    <dt class="col-sm-3">Valor total</dt><dd class="col-sm-9 fw-bold">R$ {{ number_format($venda->valor, 2, ',', '.') }}</dd>
  </dl>
</div>
<div class="card mb-3">
  <div class="card-header bg-white fw-semibold">Itens</div>
  <div class="table-responsive"><table class="table mb-0">
    <thead><tr><th>Produto</th><th>Quantidade</th><th>Valor unitário</th><th>Valor total</th></tr></thead>
    <tbody>
    @foreach($venda->itens as $i)
      <tr>
        <td>{{ $i->produto->nome ?? '—' }}</td>
        <td>{{ $i->quantidade }}</td>
        <td>R$ {{ number_format($i->valor_unitario, 2, ',', '.') }}</td>
        <td>R$ {{ number_format($i->valor_total, 2, ',', '.') }}</td>
      </tr>
    @endforeach
    </tbody>
  </table></div>
</div>
<div class="d-flex flex-wrap gap-2">
  <a class="btn btn-outline-secondary" href="{{ $admin ? route('admin.vendas.index') : route('cliente.vendas.index') }}"><i class="bi bi-arrow-left"></i> Voltar</a>
  @if($admin && $venda->estado === 'pendente')
    <form action="{{ route('admin.vendas.aprovar', $venda->id) }}" method="POST" data-confirmar="Aprovar esta venda?">@csrf<button class="btn btn-salvia">Aprovar</button></form>
    <form action="{{ route('admin.vendas.recusar', $venda->id) }}" method="POST" data-confirmar="Recusar esta venda?">@csrf<button class="btn btn-outline-terracota">Recusar</button></form>
  @endif
</div>
@endsection
