@extends('layouts.app')
@section('titulo', 'Painel administrativo')
@section('conteudo')
<h1 class="h3 mb-4">Painel administrativo</h1>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3"><a class="card-click" href="{{ route('produtos.index') }}"><div class="card card-body"><div class="fs-2 fw-bold">{{ $totalProdutos }}</div><div class="text-muted">Produtos cadastrados</div></div></a></div>
  <div class="col-6 col-xl-3"><a class="card-click" href="{{ route('admin.fornecedores.index') }}"><div class="card card-body"><div class="fs-2 fw-bold">{{ $totalFornecedores }}</div><div class="text-muted">Fornecedores</div></div></a></div>
  <div class="col-6 col-xl-3"><a class="card-click" href="{{ route('admin.categorias.index') }}"><div class="card card-body"><div class="fs-2 fw-bold">{{ $totalCategorias }}</div><div class="text-muted">Categorias</div></div></a></div>
  <div class="col-6 col-xl-3"><a class="card-click" href="{{ route('admin.compras.index') }}"><div class="card card-body"><div class="fs-2 fw-bold">{{ $totalCompras }}</div><div class="text-muted">Compras registradas</div></div></a></div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
  <a class="btn btn-outline-caramelo" href="{{ route('produtos.index') }}"><i class="bi bi-box-seam"></i> Ver produtos</a>
  <a class="btn btn-outline-caramelo" href="{{ route('admin.fornecedores.index') }}"><i class="bi bi-truck"></i> Ver fornecedores</a>
  <a class="btn btn-outline-caramelo" href="{{ route('admin.categorias.index') }}"><i class="bi bi-tags"></i> Gerenciar categorias</a>
  <a class="btn btn-caramelo" href="{{ route('admin.compras.criar') }}"><i class="bi bi-plus-lg"></i> Nova compra</a>
  <a class="btn btn-outline-caramelo" href="{{ route('admin.contas-receber.relatorio') }}"><i class="bi bi-bar-chart-line"></i> Relatório A Receber</a>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header bg-white d-flex justify-content-between"><strong>Produtos recentes</strong><a href="{{ route('produtos.index') }}">Ver todos</a></div>
      <ul class="list-group list-group-flush">
        @forelse($produtosRecentes as $p)
          <li class="list-group-item d-flex justify-content-between"><span>{{ $p->nome }} <small class="text-muted">· {{ $p->categoria->nome ?? 'Sem categoria' }}</small></span><span>R$ {{ number_format($p->valor_venda, 2, ',', '.') }}</span></li>
        @empty
          <li class="list-group-item text-muted">Nenhum produto cadastrado ainda.</li>
        @endforelse
      </ul>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header bg-white d-flex justify-content-between"><strong>Fornecedores recentes</strong><a href="{{ route('admin.fornecedores.index') }}">Ver todos</a></div>
      <ul class="list-group list-group-flush">
        @forelse($fornecedoresRecentes as $f)
          <li class="list-group-item d-flex justify-content-between"><span>{{ $f->nome }}</span><small class="text-muted">{{ $f->email }}</small></li>
        @empty
          <li class="list-group-item text-muted">Nenhum fornecedor cadastrado ainda.</li>
        @endforelse
      </ul>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header bg-white d-flex justify-content-between"><strong>Compras recentes</strong><a href="{{ route('admin.compras.index') }}">Ver todas</a></div>
      <ul class="list-group list-group-flush">
        @forelse($comprasRecentes as $c)
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <span>{{ $c->documento }} <small class="text-muted">· {{ $c->fornecedor->nome ?? '—' }}</small></span>
            <span>R$ {{ number_format($c->valor, 2, ',', '.') }} <a class="ms-2" href="{{ route('admin.compras.show', $c->id) }}">Abrir</a></span>
          </li>
        @empty
          <li class="list-group-item text-muted">Nenhuma compra registrada ainda.</li>
        @endforelse
      </ul>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header bg-white d-flex justify-content-between"><strong>Categorias</strong><a href="{{ route('admin.categorias.index') }}">Gerenciar</a></div>
      <ul class="list-group list-group-flush">
        @forelse($categorias as $c)
          <li class="list-group-item d-flex justify-content-between"><span>{{ $c->nome }}</span><small class="text-muted">margem {{ number_format($c->margem_lucro, 0) }}%</small></li>
        @empty
          <li class="list-group-item text-muted">Nenhuma categoria cadastrada ainda.</li>
        @endforelse
      </ul>
    </div>
  </div>
</div>
@endsection
