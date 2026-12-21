@extends('layouts.app')
@section('titulo', 'Orçamentos recebidos')
@section('conteudo')
<h1 class="h3 mb-3">Orçamentos recebidos</h1>
<div class="card">
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Documento</th><th>Data</th><th>Itens</th><th>Valor</th><th>Estado</th><th class="text-end">Ações</th></tr></thead>
    <tbody>
    @forelse($orcamentos as $o)
      <tr>
        <td>{{ $o->documento }}</td><td>{{ $o->data->format('d/m/Y') }}</td><td>{{ $o->itens->count() }}</td>
        <td>{{ $o->valor_total !== null ? 'R$ '.number_format($o->valor_total, 2, ',', '.') : '—' }}</td>
        <td><x-selo-estado :v="$o->estado" /></td>
        <td class="text-end"><a class="btn btn-sm btn-outline-caramelo" href="{{ route('fornecedor.orcamentos.show', $o->id) }}"><i class="bi bi-eye"></i></a></td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted py-5"><i class="bi bi-inbox icone-vazio d-block"></i>Nenhum orçamento recebido.</td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
@endsection
