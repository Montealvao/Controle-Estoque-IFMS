@extends('layouts.app')
@section('titulo', 'Novo produto')
@section('conteudo')
  <h1 class="h3 mb-3">Novo produto</h1>
  <form class="card card-body" method="POST" action="{{ route('fornecedor.produto.gravar') }}"
    enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
      <div class="col-md-8"><x-campo name="nome" label="Nome" data-autofoco /></div>
      <div class="col-md-4">
        <label class="form-label" for="categoria_id">Categoria *</label>
        <select name="categoria_id" id="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror"
          required>
          <option value="">Selecione</option>
          @foreach($categorias as $c)
          <option value="{{ $c->id }}" @selected(old('categoria_id') == $c->id)>{{ $c->nome }}</option>@endforeach
        </select>
        @error('categoria_id')
        <div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6"><x-campo name="embalagem" label="Embalagem" /></div>
      <div class="col-md-6"><x-campo name="codigo_barra" label="Código de barras" ajuda="Exatamente 13 caracteres." />
      </div>
      <div class="col-md-4"><x-campo name="qtde_minima" label="Quantidade mínima" type="number" /></div>
      <div class="col-md-4"><x-campo name="qtde_maxima" label="Quantidade máxima" type="number" /></div>
      <div class="col-md-4"><x-campo name="qtde_estoque" label="Quantidade em estoque" type="number" :req="false" /></div>
      <div class="col-md-6"><x-campo name="valor_compra" label="Valor de compra (R$)" /></div>
      <div class="col-md-6"><x-campo name="valor_venda" label="Valor de venda (R$)" :req="false"
          ajuda="Calculado automaticamente pela margem da categoria." /></div>
      <div class="col-12">
        <label class="form-label" for="imagem">Imagem do produto</label>
        <input type="file" name="imagem" id="imagem" accept="image/*"
          class="form-control @error('imagem') is-invalid @enderror">
        @error('imagem')
        <div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-caramelo">Salvar</button><a class="btn btn-outline-secondary"
        href="{{ route('produtos.index') }}">Cancelar</a></div>
  </form>
@endsection