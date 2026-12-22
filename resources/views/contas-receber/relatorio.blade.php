@extends('layouts.app')
@section('titulo', 'Relatório de contas a receber')
@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Relatório de contas a receber</h1>
  <a class="btn btn-outline-secondary" href="{{ route('admin.contas-receber.index') }}"><i class="bi bi-arrow-left"></i> Voltar</a>
</div>

<form class="card card-body mb-4" method="GET" action="{{ route('admin.contas-receber.relatorio') }}">
  <div class="row g-3 align-items-end">
    <div class="col-md-4">
      <label class="form-label" for="data_inicio">Data inicial da venda</label>
      <input type="date" name="data_inicio" id="data_inicio" value="{{ $dataInicio }}" class="form-control">
    </div>
    <div class="col-md-4">
      <label class="form-label" for="data_fim">Data final da venda</label>
      <input type="date" name="data_fim" id="data_fim" value="{{ $dataFim }}" class="form-control">
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button class="btn btn-caramelo"><i class="bi bi-funnel"></i> Filtrar</button>
      <a class="btn btn-outline-secondary" href="{{ route('admin.contas-receber.relatorio') }}">Limpar</a>
    </div>
  </div>
</form>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card card-body border-danger">
      <div class="text-muted small">Não pagos vencidos</div>
      <div class="fs-4 fw-bold text-danger">R$ {{ number_format($totalNaoPagosVencidos, 2, ',', '.') }}</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card card-body border-warning">
      <div class="text-muted small">Não pagos a vencer</div>
      <div class="fs-4 fw-bold text-warning-emphasis">R$ {{ number_format($totalNaoPagosAVencer, 2, ',', '.') }}</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card card-body border-success">
      <div class="text-muted small">Pagos (recebidos)</div>
      <div class="fs-4 fw-bold text-success">R$ {{ number_format($totalPagos, 2, ',', '.') }}</div>
    </div>
  </div>
</div>

<div class="card">
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead>
      <tr>
        <th>Documento</th>
        <th>Cliente</th>
        <th>Data da venda</th>
        <th>Vencimento</th>
        <th>Valor</th>
        <th>Pagamento</th>
        <th>Situação</th>
      </tr>
    </thead>
    <tbody>
    @forelse($contas as $c)
      <tr>
        <td>{{ $c->documento }}</td>
        <td>{{ $c->cliente->nome ?? '—' }}</td>
        <td>{{ $c->venda?->data?->format('d/m/Y') ?? '—' }}</td>
        <td>{{ $c->data_vencimento->format('d/m/Y') }}</td>
        <td>R$ {{ number_format($c->valor, 2, ',', '.') }}</td>
        <td>{{ $c->data_pagamento?->format('d/m/Y') ?? '—' }}</td>
        <td><x-selo-estado :v="$c->estado" /></td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted py-5">Nenhuma conta encontrada no período.</td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
<div class="mt-3">{{ $contas->links() }}</div>
@endsection
