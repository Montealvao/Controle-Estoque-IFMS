@extends('layouts.app')
@section('titulo', 'Responder orçamento')
@section('conteudo')
@php($aberto = $orcamento->estado === 'aguardando_proposta')
<h1 class="h3 mb-3">Orçamento · {{ $orcamento->documento }}</h1>
<div class="card card-body mb-3"><dl class="row mb-0">
  <dt class="col-sm-3">Data</dt><dd class="col-sm-9">{{ $orcamento->data->format('d/m/Y') }}</dd>
  <dt class="col-sm-3">Estado</dt><dd class="col-sm-9"><x-selo-estado :v="$orcamento->estado" /></dd>
</dl></div>
<form method="POST" action="{{ route('fornecedor.orcamentos.responder', $orcamento->id) }}" class="card">
  @csrf @method('PUT')
  <div class="card-header bg-white fw-semibold">Informe o valor unitário de cada item</div>
  <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Produto</th><th>Quantidade</th><th style="width:200px">Valor unitário (R$) *</th></tr></thead><tbody>
  @foreach($orcamento->itens as $i)
    <tr><td>{{ $i->produto->nome }}</td><td>{{ $i->quantidade }}</td>
      <td><input type="text" name="itens[{{ $i->id }}]" value="{{ old('itens.'.$i->id, $i->valor) }}" class="form-control @error('itens.'.$i->id) is-invalid @enderror" placeholder="0,00" required>
        @error('itens.'.$i->id)<div class="invalid-feedback">{{ $message }}</div>@enderror
      </td></tr>
  @endforeach
  </table></div>
  @error('itens')<div class="text-danger small p-2">{{ $message }}</div>@enderror
  <div class="card-footer bg-white d-flex gap-2"><button class="btn btn-caramelo">Enviar proposta</button><a class="btn btn-outline-secondary" href="{{ route('fornecedor.orcamentos.index') }}">Voltar</a></div>
</form>
@endsection
