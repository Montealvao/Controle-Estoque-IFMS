@extends('layouts.app')
@section('titulo', 'Orçamentos de compra')
@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Orçamentos de compra</h1>
  <a class="btn btn-caramelo" href="{{ route('admin.orcamentos.criar') }}"><i class="bi bi-plus-lg"></i> Nova solicitação</a>
</div>
<div class="card">
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Documento</th><th>Fornecedor</th><th>Data</th><th>Itens</th><th>Valor</th><th>Estado</th><th class="text-end">Ações</th></tr></thead>
    <tbody>
    @forelse($orcamentos as $o)
      <tr>
        <td>{{ $o->documento }}</td><td>{{ $o->fornecedor->nome }}</td><td>{{ $o->data->format('d/m/Y') }}</td>
        <td>{{ $o->itens->count() }}</td>
        <td>{{ $o->valor_total !== null ? 'R$ '.number_format($o->valor_total, 2, ',', '.') : '—' }}</td>
        <td><x-selo-estado :v="$o->estado" /></td>
        <td class="text-end"><a class="btn btn-sm btn-outline-caramelo" href="{{ route('admin.orcamentos.show', $o->id) }}"><i class="bi bi-eye"></i></a></td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-clipboard-data icone-vazio d-block"></i>Nenhuma solicitação de orçamento ainda.</td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
@endsection
