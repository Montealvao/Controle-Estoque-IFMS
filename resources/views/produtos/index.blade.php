@extends('layouts.app')
@section('titulo', 'Produtos')
@section('conteudo')
@php($perfil = auth()->user()?->papel?->nome?->value)

@if($perfil === 'fornecedor')
  {{-- Gestão: o fornecedor vê todos os produtos cadastrados e pode criar/editar/excluir --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Produtos</h1>
    <a class="btn btn-caramelo" href="{{ route('fornecedor.produto.novo') }}"><i class="bi bi-plus-lg"></i> Novo produto</a>
  </div>
  @if($produtos->isEmpty())
    <div class="card text-center py-5"><i class="bi bi-inbox icone-vazio"></i><p class="text-muted mt-2 mb-0">Nenhum produto cadastrado ainda.</p></div>
  @else
  <div class="row g-4">
  @foreach($produtos as $p)
    <div class="col-sm-6 col-xl-4">
      <div class="card h-100">
        <div class="foto-produto">
          @if($p->imagem)
            <img src="{{ asset('storage/' . $p->imagem) }}" alt="{{ $p->nome }}" class="w-100 h-100" style="object-fit: cover;">
          @else
            <i class="bi bi-box-seam"></i>
          @endif
        </div>
        <div class="card-body">
          <span class="badge" style="background:var(--baunilha-2);color:var(--tinta-suave)">{{ $p->categoria->nome ?? 'Sem categoria' }}</span>
          <h2 class="h6 mt-2 mb-1">{{ $p->nome }}</h2>
          <p class="fs-5 fw-bold mb-1">R$ {{ number_format($p->valor_venda, 2, ',', '.') }}</p>
          <small class="text-muted">{{ $p->qtde_estoque > 0 ? $p->qtde_estoque.' em estoque' : 'Indisponível' }}</small>
        </div>
        <div class="card-footer rodape-card d-flex gap-2">
          <a class="btn btn-sm btn-outline-caramelo flex-fill" href="{{ route('fornecedor.produto.editar', $p->id) }}"><i class="bi bi-pencil"></i> Editar</a>
          <form action="{{ route('fornecedor.produto.excluir', $p->id) }}" method="POST" class="flex-fill" data-confirmar="Excluir o produto {{ $p->nome }}?">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-terracota w-100"><i class="bi bi-trash"></i> Excluir</button>
          </form>
        </div>
      </div>
    </div>
  @endforeach
  </div>
  @endif
@else
  {{-- Catálogo: cliente, administrador ou visitante navegam os produtos por categoria --}}
  <h1 class="h3 mb-4">Catálogo de produtos</h1>
  @php($porCategoria = $produtos->groupBy(fn ($p) => $p->categoria->nome ?? 'Sem categoria'))
  @if($produtos->isEmpty())
    <div class="card text-center py-5"><i class="bi bi-inbox icone-vazio"></i><p class="text-muted mt-2 mb-0">Nenhum produto cadastrado ainda.</p></div>
  @else
    @foreach($porCategoria as $nomeCategoria => $itens)
      <h2 class="h5 mt-4 mb-3 pb-2" style="border-bottom:2px solid var(--borda)">{{ $nomeCategoria }}</h2>
      <div class="row g-4 mb-2">
      @foreach($itens as $p)
        <div class="col-sm-6 col-xl-3">
          <a class="card-click" href="{{ route('produtos.show', $p->id) }}">
            <div class="card h-100">
              <div class="foto-produto">
          @if($p->imagem)
            <img src="{{ asset('storage/' . $p->imagem) }}" alt="{{ $p->nome }}" class="w-100 h-100" style="object-fit: cover;">
          @else
            <i class="bi bi-box-seam"></i>
          @endif
        </div>
              <div class="card-body">
                <h3 class="h6 mt-0 mb-1">{{ $p->nome }}</h3>
                <p class="fs-5 fw-bold mb-1">R$ {{ number_format($p->valor_venda_calculado, 2, ',', '.') }}</p>
                <small class="text-muted">{{ $p->qtde_estoque > 0 ? $p->qtde_estoque.' em estoque' : 'Indisponível' }}</small>
              </div>
            </div>
          </a>
        </div>
      @endforeach
      </div>
    @endforeach
  @endif
@endif
<div class="mt-4">{{ $produtos->links() }}</div>
@endsection
