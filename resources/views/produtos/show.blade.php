@extends('layouts.app')
@section('titulo', $produto->nome)
@section('conteudo')
@php($perfil = auth()->check() ? (is_object(auth()->user()->papel->nome) ? auth()->user()->papel->nome->value : auth()->user()->papel->nome) : null)
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('produtos.index') }}">Catálogo</a></li>
    <li class="breadcrumb-item active">{{ $produto->nome }}</li>
  </ol>
</nav>
<div class="row g-4">
  <div class="col-md-6">
    <div class="foto-produto rounded-4 overflow-hidden" style="height:380px;font-size:5rem">
      @if($produto->imagem)
        <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" class="w-100 h-100"
          style="object-fit: cover;">
      @else
        <i class="bi bi-box-seam"></i>
      @endif
    </div>
  </div>
  <div class="col-md-6">
    <div class="card card-body">
      <span class="badge align-self-start"
        style="background:var(--baunilha-2);color:var(--tinta-suave)">{{ $produto->categoria->nome ?? 'Sem categoria' }}</span>
      <h1 class="h3 mt-2">{{ $produto->nome }}</h1>
      <p class="fs-3 fw-bold mb-1">R$ {{ number_format($produto->valor_venda_calculado, 2, ',', '.') }}</p>
      <p class="text-muted">Embalagem: {{ $produto->embalagem }} · Código de barras: {{ $produto->codigo_barra }} ·
        {{ $produto->qtde_estoque > 0 ? $produto->qtde_estoque . ' un em estoque' : 'Indisponível' }}
      </p>
      @if($perfil === 'cliente')
        @if($produto->qtde_estoque > 0)
          <a class="btn btn-caramelo align-self-start" href="{{ route('cliente.vendas.comprar-produto', $produto->id) }}">
            <i class="bi bi-bag-check"></i> Comprar
          </a>
        @else
          <button class="btn btn-secondary align-self-start" disabled>Produto indisponível</button>
        @endif
      @elseif(!$perfil)
        <p class="small text-muted mb-0"><a href="{{ route('login') }}">Entre</a> como cliente para comprar este produto.
        </p>
      @endif
    </div>
  </div>
</div>
@endsection