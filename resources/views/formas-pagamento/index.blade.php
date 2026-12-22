@extends('layouts.app')
@section('titulo', 'Formas de pagamento')
@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Formas de pagamento</h1>
  <a class="btn btn-caramelo" href="{{ route('admin.formas-pagamento.criar') }}"><i class="bi bi-plus-lg"></i> Nova forma de pagamento</a>
</div>
<div class="card">
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Descrição</th><th>Nº de parcelas</th><th>Parcelas (porcentagem · dia)</th><th class="text-end">Ações</th></tr></thead>
    <tbody>
    @forelse($formasPagamento as $f)
      <tr>
        <td>{{ $f->descricao }}</td>
        <td>{{ $f->numero_parcelas }}</td>
        <td>{{ $f->itens->map(fn ($i) => $i->porcentagem.'% em '.$i->dia.'d')->join(' · ') }}</td>
        <td class="text-end text-nowrap">
          <a class="btn btn-sm btn-outline-caramelo" href="{{ route('admin.formas-pagamento.editar', $f->id) }}"><i class="bi bi-pencil"></i></a>
          <form action="{{ route('admin.formas-pagamento.excluir', $f->id) }}" method="POST" class="d-inline" data-confirmar="Excluir a forma de pagamento {{ $f->descricao }}?">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-terracota"><i class="bi bi-trash"></i></button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="4" class="text-center text-muted py-5"><i class="bi bi-credit-card icone-vazio d-block"></i>Nenhuma forma de pagamento cadastrada.</td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
@endsection
