@extends('layouts.app')
@section('titulo', 'Categorias')
@section('conteudo')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Categorias</h1>
  <a class="btn btn-caramelo" href="{{ route('admin.categoria.criar') }}"><i class="bi bi-plus-lg"></i> Nova categoria</a>
</div>
<div class="card">
  <div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Nome</th><th>Margem de lucro</th><th class="text-end">Ações</th></tr></thead>
    <tbody>
    @forelse($categorias as $c)
      <tr>
        <td>{{ $c->nome }}</td>
        <td>{{ number_format($c->margem_lucro, 2, ',', '.') }}%</td>
        <td class="text-end text-nowrap">
          <a class="btn btn-sm btn-outline-caramelo" href="{{ route('admin.categoria.editar', $c->id) }}"><i class="bi bi-pencil"></i></a>
          <form action="{{ route('admin.categorias.excluir', $c->id) }}" method="POST" class="d-inline" data-confirmar="Excluir a categoria {{ $c->nome }}?">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-terracota"><i class="bi bi-trash"></i></button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="3" class="text-center text-muted py-5"><i class="bi bi-tags icone-vazio d-block"></i>Nenhuma categoria cadastrada.</td></tr>
    @endforelse
    </tbody>
  </table></div>
</div>
<div class="mt-3">{{ $categorias->links() }}</div>
@endsection
