@extends('layouts.app')
@section('titulo', 'Minhas compras')
@section('conteudo')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Minhas compras</h1>
    <a class="btn btn-caramelo" href="{{ route('cliente.vendas.criar') }}"><i class="bi bi-plus-lg"></i> Nova compra</a>
  </div>
  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Documento</th>
            <th>Data</th>
            <th>Forma de pagamento</th>
            <th>Valor</th>
            <th>Situação</th>
            <th class="text-end">Ações</th>
          </tr>
        </thead>
        <tbody>
          @forelse($vendas as $v)
            <tr>
              <td>{{ $v->documento }}</td>
              <td>{{ $v->data->format('d/m/Y') }}</td>
              <td>{{ $v->formaPagamento->descricao ?? '—' }}</td>
              <td>R$ {{ number_format($v->valor, 2, ',', '.') }}</td>
              <td><x-selo-estado :v="$v->estado" /></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-caramelo" href="{{ route('cliente.vendas.show', $v->id) }}"><i
                    class="bi bi-eye"></i> Ver</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-5"><i class="bi bi-receipt icone-vazio d-block"></i>Você
                ainda não possui compras registradas.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="mt-3">{{ $vendas->links() }}</div>
@endsection