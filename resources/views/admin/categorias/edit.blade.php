@extends('layouts.app')
@section('titulo', 'Editar categoria')
@section('conteudo')
<h1 class="h3 mb-3">Editar categoria</h1>
<form class="card card-body" style="max-width:520px" method="POST" action="{{ route('admin.categorias.atualizar', $categoria->id) }}">
  @csrf @method('PUT')
  <x-campo name="nome" label="Nome" :value="$categoria->nome" data-autofoco />
  <x-campo name="margem_lucro" label="Margem de lucro (%)" type="number" :value="$categoria->margem_lucro" />
  <div class="mt-3 d-flex gap-2"><button class="btn btn-caramelo">Salvar</button><a class="btn btn-outline-secondary" href="{{ route('admin.categorias.index') }}">Cancelar</a></div>
</form>
@endsection
