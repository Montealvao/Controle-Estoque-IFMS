@extends('layouts.app')
@section('titulo', 'Orçamento de compra')
@section('conteudo')
@php($admin = auth()->user()?->papel?->nome === \App\Enums\EPapel::ADMINISTRADOR)
<div class="d-flex align-items-center gap-2 mb-3"><h1 class="h3 mb-0">Orçamento · {{ $orcamento->documento }}</h1><x-selo-estado :v="$orcamento->estado" /></div>
<div class="card card-body mb-3"><dl class="row mb-0">
  <dt class="col-sm-3">Fornecedor</dt><dd class="col-sm-9">{{ $orcamento->fornecedor->nome }}</dd>
  <dt class="col-sm-3">Data</dt><dd class="col-sm-9">{{ $orcamento->data->format('d/m/Y') }}</dd>
  <dt class="col-sm-3">Valor total</dt><dd class="col-sm-9 fw-bold">{{ $orcamento->valor_total !== null ? 'R$ '.number_format($orcamento->valor_total, 2, ',', '.') : 'aguardando proposta do fornecedor' }}</dd>
</dl></div>
<div class="card mb-3"><div class="card-header bg-white fw-semibold">Itens solicitados</div>
  <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Produto</th><th>Quantidade</th><th>Valor unitário</th><th>Valor total</th></tr></thead><tbody>
  @foreach($orcamento->itens as $i)
    <tr><td>{{ $i->produto->nome }}</td><td>{{ $i->quantidade }}</td>
      <td>{{ $i->valor !== null ? 'R$ '.number_format($i->valor, 2, ',', '.') : '—' }}</td>
      <td>{{ $i->valor !== null ? 'R$ '.number_format($i->valor * $i->quantidade, 2, ',', '.') : '—' }}</td></tr>
  @endforeach
  </table></div>
</div>
<div class="d-flex flex-wrap gap-2">
  <a class="btn btn-outline-secondary" href="{{ route('admin.orcamentos.index') }}"><i class="bi bi-arrow-left"></i> Voltar</a>
  @if($admin && $orcamento->estado === 'em_analise' && $orcamento->valor_total !== null)
    <a class="btn btn-caramelo" href="{{ route('admin.compras.criar', ['orcamento' => $orcamento->id]) }}">Aprovar e registrar compra</a>
    <form action="{{ route('admin.orcamentos.recusar', $orcamento->id) }}" method="POST" data-confirmar="Recusar este orçamento?">@csrf<button class="btn btn-outline-terracota">Recusar</button></form>
  @endif
</div>
@endsection
