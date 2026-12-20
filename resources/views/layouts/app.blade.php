<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('titulo') · Estoque IFMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body>
@php($perfil = auth()->check() ? (is_object(auth()->user()->perfil) ? auth()->user()->perfil->value : auth()->user()->perfil) : null)
<nav class="navbar navbar-marca navbar-expand-lg px-3 px-lg-4">
  <div class="container-fluid">
    <a class="navbar-brand text-white fw-semibold" href="{{ route('produtos.index') }}"><i class="bi bi-boxes"></i> Estoque IFMS</a>
    <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Abrir menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('produtos.index') ? 'ativo' : '' }}" href="{{ route('produtos.index') }}">Produtos</a></li>
        @if($perfil === 'administrador')
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.fornecedores.index') ? 'ativo' : '' }}" href="{{ route('admin.fornecedores.index') }}">Fornecedores</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.clientes.index') ? 'ativo' : '' }}" href="{{ route('admin.clientes.index') }}">Clientes</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.categorias.index') ? 'ativo' : '' }}" href="{{ route('admin.categorias.index') }}">Categorias</a></li>
        @elseif($perfil === 'fornecedor')
          <li class="nav-item"><a class="nav-link {{ request()->routeIs('fornecedor.produto.novo') ? 'ativo' : '' }}" href="{{ route('fornecedor.produto.novo') }}">Novo produto</a></li>
        @endif
      </ul>
      <ul class="navbar-nav align-items-lg-center gap-lg-2">
        @auth
          <li class="nav-item"><x-selo-perfil :perfil="$perfil" /></li>
          <li class="nav-item text-white small">{{ auth()->user()->nome }}</li>
          <li class="nav-item">
            <form action="{{ route('auth.logout') }}" method="POST" class="m-0">@csrf
              <button class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-right"></i> Sair</button>
            </form>
          </li>
        @else
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Entrar</a></li>
          <li class="nav-item"><a class="btn btn-sm btn-light text-dark fw-semibold" href="{{ route('usuario.criar') }}">Cadastre-se</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
<main class="container py-4">
  <x-alertas />
  @yield('conteudo')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/ui.js') }}"></script>
@stack('js')
</body>
</html>
