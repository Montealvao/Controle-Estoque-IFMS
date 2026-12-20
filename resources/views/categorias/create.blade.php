@extends('layouts.app')
@section('titulo', 'Nova categoria')
@section('conteudo')
<h1 class="h3 mb-3">Nova categoria</h1>
<form class="card card-body" style="max-width:520px" method="POST" action="{{ route('admin.categoria.gravar') }}">
  @csrf
  <x-campo name="nome" label="Nome" data-autofoco />
  <x-campo name="margem_lucro" label="Margem de lucro (%)" type="number" ajuda="O valor de venda dos produtos segue esta margem sobre o valor de compra." />
  <div class="mt-3 d-flex gap-2"><button class="btn btn-caramelo">Salvar</button><a class="btn btn-outline-secondary" href="{{ route('admin.categorias.index') }}">Cancelar</a></div>
</form>
@endsection
