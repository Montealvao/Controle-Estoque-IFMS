@extends('layouts.app')
@section('titulo', 'Nova conta a pagar')
@section('conteudo')
<h1 class="h3 mb-3">Lançar conta a pagar</h1>
<form class="card card-body" style="max-width:640px" method="POST" action="{{ route('admin.contas-pagar.gravar') }}">
  @csrf
  <div class="mb-3">
    <label class="form-label" for="fornecedor_id">Fornecedor *</label>
    <select name="fornecedor_id" id="fornecedor_id" class="form-select @error('fornecedor_id') is-invalid @enderror" required>
      <option value="">Selecione</option>
      @foreach($fornecedores as $f)<option value="{{ $f->id }}">{{ $f->nome }}</option>@endforeach
    </select>
    @error('fornecedor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="mb-3">
    <label class="form-label" for="compra_id">Compra relacionada</label>
    <select name="compra_id" id="compra_id" class="form-select">
      <option value="">Nenhuma</option>
      @foreach($compras as $c)<option value="{{ $c->id }}">{{ $c->documento }} · {{ $c->fornecedor->nome }}</option>@endforeach
    </select>
  </div>
  <x-campo name="documento" label="Documento" />
  <div class="row"><div class="col-md-6"><x-campo name="data_vencimento" label="Data de vencimento" type="date" /></div><div class="col-md-6"><x-campo name="valor" label="Valor (R$)" /></div></div>
  <div class="mt-3 d-flex gap-2"><button class="btn btn-caramelo">Salvar</button><a class="btn btn-outline-secondary" href="{{ route('admin.contas-pagar.index') }}">Cancelar</a></div>
</form>
@endsection
