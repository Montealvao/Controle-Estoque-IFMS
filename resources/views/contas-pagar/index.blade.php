@extends('layouts.app')
@section('titulo', 'Contas a pagar')
@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Contas a pagar</h1>
  <a class="btn btn-caramelo" href="{{ route('admin.contas-pagar.criar') }}"><i class="bi bi-plus-lg"></i> Lançar conta</a>
</div>
<div class="card">
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Documento</th><th>Fornecedor</th><th>Vencimento</th><th>Valor</th><th>Pagamento</th><th>Situação</th><th class="text-end">Ações</th></tr></thead>
    <tbody>
    @forelse($contasPagar as $c)
      <tr>
        <td>{{ $c->documento }}</td><td>{{ $c->fornecedor->nome }}</td><td>{{ $c->data_vencimento->format('d/m/Y') }}</td>
        <td>R$ {{ number_format($c->valor, 2, ',', '.') }}</td><td>{{ $c->data_pagamento?->format('d/m/Y') ?? '—' }}</td>
        <td><x-selo-estado :v="$c->estado" /></td>
        <td class="text-end">
          @if(!$c->data_pagamento)
            <form action="{{ route('admin.contas-pagar.pagar', $c->id) }}" method="POST" class="d-inline" data-confirmar="Registrar o pagamento de {{ $c->documento }}?">@csrf<button class="btn btn-sm btn-salvia">Registrar pagamento</button></form>
          @endif
        </td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-cash-stack icone-vazio d-block"></i>Nenhuma conta a pagar lançada.</td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
@endsection
