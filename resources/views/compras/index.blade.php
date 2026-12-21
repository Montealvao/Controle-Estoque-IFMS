@extends('layouts.app')
@section('titulo', 'Compras')
@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Compras</h1>
  <a class="btn btn-caramelo" href="{{ route('admin.compras.criar') }}"><i class="bi bi-plus-lg"></i> Nova compra</a>
</div>
<div class="card">
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Documento</th><th>Fornecedor</th><th>Data</th><th>Forma de pagamento</th><th>Itens</th><th>Valor</th><th class="text-end">Ações</th></tr></thead>
    <tbody>
    @forelse($compras as $c)
      <tr>
        <td>{{ $c->documento }}</td><td>{{ $c->fornecedor->nome }}</td><td>{{ $c->data->format('d/m/Y') }}</td>
        <td>{{ $c->formaPagamento->descricao }}</td><td>{{ $c->itens->count() }}</td>
        <td>R$ {{ number_format($c->valor, 2, ',', '.') }}</td>
        <td class="text-end"><a class="btn btn-sm btn-outline-caramelo" href="{{ route('admin.compras.show', $c->id) }}"><i class="bi bi-eye"></i></a></td>
      </tr>
    @empty
      <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-bag-check icone-vazio d-block"></i>Nenhuma compra registrada.</td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
@endsection
