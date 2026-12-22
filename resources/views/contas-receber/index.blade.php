@extends('layouts.app')
@section('titulo', 'Contas a receber')
@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Contas a receber</h1>
  <div class="d-flex gap-2">
    <a class="btn btn-outline-caramelo" href="{{ route('admin.contas-receber.relatorio') }}"><i class="bi bi-bar-chart-line"></i> Relatório</a>
    <a class="btn btn-caramelo" href="{{ route('admin.contas-receber.criar') }}"><i class="bi bi-plus-lg"></i> Lançar conta</a>
  </div>
</div>
<div class="card">
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Documento</th><th>Cliente</th><th>Vencimento</th><th>Valor</th><th>Recebimento</th><th>Situação</th><th class="text-end">Ações</th></tr></thead>
    <tbody>
    @forelse($contasReceber as $c)
      <tr>
        <td>{{ $c->documento }}</td><td>{{ $c->cliente->nome }}</td><td>{{ $c->data_vencimento->format('d/m/Y') }}</td>
        <td>R$ {{ number_format($c->valor, 2, ',', '.') }}</td><td>{{ $c->data_pagamento?->format('d/m/Y') ?? '—' }}</td>
        <td><x-selo-estado :v="$c->estado" /></td>
        <td class="text-end">
          @if(!$c->data_pagamento)
            <form action="{{ route('admin.contas-receber.receber', $c->id) }}" method="POST" class="d-inline" data-confirmar="Registrar o recebimento de {{ $c->documento }}?">@csrf<button class="btn btn-sm btn-salvia">Registrar recebimento</button></form>
          @endif
        </td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-cash-coin icone-vazio d-block"></i>Nenhuma conta a receber lançada.</td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
<div class="mt-3">{{ $contasReceber->links() }}</div>
@endsection
