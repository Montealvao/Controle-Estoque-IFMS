@extends('layouts.app')

@section('titulo', 'Comprar produto')

@section('conteudo')
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('produtos.index') }}">Catálogo</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('produtos.show', $produto->id) }}">
                        {{ $produto->nome }}
                    </a>
                </li>
                <li class="breadcrumb-item active">Comprar</li>
            </ol>
        </nav>

        <h1 class="h3 mb-4">Finalizar compra</h1>

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card card-body h-100">
                    <div class="mb-3 rounded-3 overflow-hidden text-center"
                        style="height: 250px; background: var(--baunilha-2);">

                        @if($produto->imagem)
                            <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" class="w-100 h-100"
                                style="object-fit: cover;">
                        @else
                            <div class="h-100 d-flex align-items-center justify-content-center">
                                <i class="bi bi-box-seam" style="font-size: 5rem;"></i>
                            </div>
                        @endif
                    </div>

                    <span class="badge align-self-start" style="background: var(--baunilha-2); color: var(--tinta-suave);">
                        {{ $produto->categoria->nome ?? 'Sem categoria' }}
                    </span>

                    <h2 class="h4 mt-2">{{ $produto->nome }}</h2>

                    <p class="text-muted mb-2">
                        Embalagem: {{ $produto->embalagem }}
                    </p>

                    <p class="text-muted mb-2">
                        Código de barras: {{ $produto->codigo_barra }}
                    </p>

                    <p class="text-muted mb-2">
                        Estoque disponível:
                        <strong>{{ $produto->qtde_estoque }} unidades</strong>
                    </p>

                    <p class="fs-3 fw-bold mb-0">
                        R$ {{ number_format($produto->valor_venda_calculado, 2, ',', '.') }}
                        <small class="fs-6 fw-normal text-muted">por unidade</small>
                    </p>
                </div>
            </div>

            {{-- Formulário da compra --}}
            <div class="col-md-6">
                <form method="POST" action="{{ route('cliente.vendas.comprar-produto.gravar', $produto->id) }}"
                    class="card card-body">
                    @csrf

                    <h2 class="h5 mb-3">Dados do pedido</h2>

                    <div class="mb-3">
                        <label for="documento" class="form-label">
                            Documento da venda
                        </label>

                        <input type="text" name="documento" id="documento"
                            class="form-control @error('documento') is-invalid @enderror" value="{{ old('documento') }}"
                            required>

                        @error('documento')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="forma_pagamento_id" class="form-label">
                            Forma de pagamento
                        </label>

                        <select name="forma_pagamento_id" id="forma_pagamento_id"
                            class="form-select @error('forma_pagamento_id') is-invalid @enderror" required>
                            <option value="">Selecione...</option>

                            @foreach($formasPagamento as $forma)
                                <option value="{{ $forma->id }}" @selected(old('forma_pagamento_id') == $forma->id)>
                                    {{ $forma->descricao }}
                                </option>
                            @endforeach
                        </select>

                        @error('forma_pagamento_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="quantidade" class="form-label">
                            Quantidade
                        </label>

                        <input type="number" name="quantidade" id="quantidade"
                            class="form-control @error('quantidade') is-invalid @enderror"
                            value="{{ old('quantidade', 1) }}" min="1" max="{{ $produto->qtde_estoque }}" required>

                        <small class="text-muted">
                            Máximo disponível: {{ $produto->qtde_estoque }} unidades.
                        </small>

                        @error('quantidade')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fs-5">Total:</span>

                        <strong class="fs-4" id="valor-total">
                            R$ {{ number_format($produto->valor_venda_calculado, 2, ',', '.') }}
                        </strong>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('produtos.show', $produto->id) }}" class="btn btn-outline-secondary w-50">
                            Voltar
                        </a>

                        <button type="submit" class="btn btn-caramelo w-50">
                            <i class="bi bi-bag-check"></i>
                            Confirmar compra
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const quantidadeInput = document.getElementById('quantidade');
            const valorTotal = document.getElementById('valor-total');

            const precoUnitario = {{ number_format($produto->valor_venda_calculado, 2, '.', '') }};

            function atualizarTotal() {
                let quantidade = parseInt(quantidadeInput.value) || 0;

                if (quantidade < 0) {
                    quantidade = 0;
                }

                const total = quantidade * precoUnitario;

                valorTotal.textContent = total.toLocaleString('pt-BR', {
                    style: 'currency',
                    currency: 'BRL'
                });
            }

            quantidadeInput.addEventListener('input', atualizarTotal);

            atualizarTotal();
        });
    </script>
@endsection