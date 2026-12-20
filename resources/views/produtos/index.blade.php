@extends('layouts.app')
@section('titulo', 'Produtos')
@section('conteudo')
@php($perfil = auth()->check() ? (is_object(auth()->user()->perfil) ? auth()->user()->perfil->value : auth()->user()->perfil) : null)
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Catálogo de produtos</h1>
  @if($perfil === 'fornecedor')
    <a class="btn btn-caramelo" href="{{ route('fornecedor.produto.novo') }}"><i class="bi bi-plus-lg"></i> Novo produto</a>
  @endif
</div>
@if($produtos->isEmpty())
  <div class="card text-center py-5"><i class="bi bi-inbox icone-vazio"></i><p class="text-muted mt-2 mb-0">Nenhum produto cadastrado ainda.</p></div>
@else
<div class="row g-4">
@foreach($produtos as $p)
  <div class="col-sm-6 col-xl-4">
    <div class="card h-100">
      <div class="foto-produto"><i class="bi bi-box-seam"></i></div>
      <div class="card-body">
        <span class="badge" style="background:var(--baunilha-2);color:var(--tinta-suave)">{{ $p->categoria->nome ?? 'Sem categoria' }}</span>
        <h2 class="h6 mt-2 mb-1">{{ $p->nome }}</h2>
        <p class="fs-5 fw-bold mb-1">R$ {{ number_format($p->valor_venda, 2, ',', '.') }}</p>
        <small class="text-muted">{{ $p->qtde_estoque > 0 ? $p->qtde_estoque.' em estoque' : 'Indisponível' }}</small>
      </div>
      @if($perfil === 'fornecedor')
        <div class="card-footer rodape-card d-flex gap-2">
          <a class="btn btn-sm btn-outline-caramelo flex-fill" href="{{ route('fornecedor.produto.editar', $p->id) }}"><i class="bi bi-pencil"></i> Editar</a>
          <form action="{{ route('fornecedor.produto.excluir', $p->id) }}" method="POST" class="flex-fill" data-confirmar="Excluir o produto {{ $p->nome }}?">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-terracota w-100"><i class="bi bi-trash"></i> Excluir</button>
          </form>
        </div>
      @endif
    </div>
  </div>
@endforeach
</div>
@endif
@endsection
