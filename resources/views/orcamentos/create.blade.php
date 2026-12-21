@extends('layouts.app')
@section('titulo', 'Nova solicitação de orçamento')
@section('conteudo')
<h1 class="h3 mb-3">Nova solicitação de orçamento de compra</h1>
<form novalidate method="POST" action="{{ route('admin.orcamentos.gravar') }}">
  @csrf
  <div class="card card-body mb-3"><div class="row g-3">
    <div class="col-md-4">
      <label class="form-label" for="fornecedor_id">Fornecedor *</label>
      <select name="fornecedor_id" id="fornecedor_id" class="form-select @error('fornecedor_id') is-invalid @enderror" required>
        <option value="">Selecione</option>
        @foreach($fornecedores as $f)<option value="{{ $f->id }}" @selected(old('fornecedor_id') == $f->id)>{{ $f->nome }}</option>@endforeach
      </select>
      @error('fornecedor_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4"><x-campo name="documento" label="Documento" value="SOL-0001" /></div>
    <div class="col-md-4"><x-campo name="data" label="Data" type="date" :value="date('Y-m-d')" /></div>
  </div></div>
  <div class="card mb-3">
    <div class="card-header bg-white d-flex justify-content-between align-items-center"><strong>Itens solicitados</strong><button type="button" class="btn btn-sm btn-outline-caramelo" id="add"><i class="bi bi-plus"></i> Adicionar item</button></div>
    <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Produto</th><th style="width:130px">Quantidade</th><th></th></tr></thead><tbody id="itens"></tbody></table></div>
    @error('itens')<div class="text-danger small p-2">{{ $message }}</div>@enderror
    <div class="card-footer bg-white small text-muted">O fornecedor informará o valor unitário de cada item ao responder.</div>
  </div>
  <button class="btn btn-caramelo">Enviar solicitação</button> <a class="btn btn-outline-secondary" href="{{ route('admin.orcamentos.index') }}">Cancelar</a>
</form>
@push('js')
<script src="{{ asset('js/itens-form.js') }}"></script>
<script>
const linha = montarItens(document.getElementById('itens'), @json($produtos->map(fn($p) => ['id' => $p->id, 'nome' => $p->nome, 'categoria' => $p->categoria->nome ?? ''])), {comValor: false});
document.getElementById('add').onclick = () => linha();
linha();
</script>
@endpush
@endsection
