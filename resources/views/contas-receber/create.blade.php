@extends('layouts.app')
@section('titulo', 'Nova conta a receber')
@section('conteudo')
<h1 class="h3 mb-3">Lançar conta a receber</h1>
<form class="card card-body" style="max-width:640px" method="POST" action="{{ route('admin.contas-receber.gravar') }}">
  @csrf
  <div class="mb-3">
    <label class="form-label" for="cliente_id">Cliente *</label>
    <select name="cliente_id" id="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror" required>
      <option value="">Selecione</option>
      @foreach($clientes as $cl)<option value="{{ $cl->id }}">{{ $cl->nome }}</option>@endforeach
    </select>
    @error('cliente_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="mb-3">
    <label class="form-label" for="venda_id">Venda relacionada</label>
    <select name="venda_id" id="venda_id" class="form-select">
      <option value="">Nenhuma</option>
      @foreach($vendas as $v)<option value="{{ $v->id }}">{{ $v->documento }} · {{ $v->cliente->nome }}</option>@endforeach
    </select>
  </div>
  <x-campo name="documento" label="Documento" />
  <div class="row"><div class="col-md-6"><x-campo name="data_vencimento" label="Data de vencimento" type="date" /></div><div class="col-md-6"><x-campo name="valor" label="Valor (R$)" /></div></div>
  <div class="mt-3 d-flex gap-2"><button class="btn btn-caramelo">Salvar</button><a class="btn btn-outline-secondary" href="{{ route('admin.contas-receber.index') }}">Cancelar</a></div>
</form>
@endsection
