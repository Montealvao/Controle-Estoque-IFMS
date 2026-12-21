@extends('layouts.app')
@section('titulo', 'Editar forma de pagamento')
@section('conteudo')
<h1 class="h3 mb-3">Editar forma de pagamento</h1>
<form id="ff" class="card card-body" method="POST" action="{{ route('admin.formas-pagamento.atualizar', $formaPagamento->id) }}">
  @csrf @method('PUT')
  <x-campo name="descricao" label="Descrição" :value="$formaPagamento->descricao" data-autofoco />
  <div class="d-flex justify-content-between align-items-center mb-2">
    <strong>Parcelas</strong>
    <button type="button" class="btn btn-sm btn-outline-caramelo" id="add"><i class="bi bi-plus"></i> Adicionar parcela</button>
  </div>
  <table class="table align-middle"><thead><tr><th>Porcentagem (%)</th><th>Dia (vencimento após a data do documento)</th><th></th></tr></thead><tbody id="itens"></tbody></table>
  @error('itens')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
  <p>Soma das porcentagens: <span id="soma" class="badge"></span></p>
  <div class="d-flex gap-2"><button class="btn btn-caramelo">Salvar</button><a class="btn btn-outline-secondary" href="{{ route('admin.formas-pagamento.index') }}">Cancelar</a></div>
</form>
@push('js')
<script>
const tb = document.getElementById('itens');
function add(pc, dia) {
  const i = tb.rows.length, tr = document.createElement('tr');
  tr.innerHTML = '<td><input type="number" min="1" max="100" name="itens[' + i + '][porcentagem]" value="' + (pc ?? '') + '" class="form-control pc" required></td>' +
    '<td><input type="number" min="0" name="itens[' + i + '][dia]" value="' + (dia ?? 30) + '" class="form-control" required></td>' +
    '<td><button type="button" class="btn btn-sm btn-outline-terracota x" aria-label="Remover"><i class="bi bi-x"></i></button></td>';
  tb.appendChild(tr); soma();
}
function soma() {
  const s = [...tb.querySelectorAll('.pc')].reduce((a, i) => a + (+i.value || 0), 0), b = document.getElementById('soma');
  b.textContent = s + '%'; b.className = 'badge text-bg-' + (s === 100 ? 'success' : 'danger');
}
tb.addEventListener('input', soma);
tb.addEventListener('click', e => { const x = e.target.closest('.x'); if (x && tb.rows.length > 1) { x.closest('tr').remove(); soma(); } });
document.getElementById('add').onclick = () => add(null, 30);
@foreach($formaPagamento->itens as $i) add({{ $i->porcentagem }}, {{ $i->dia }}); @endforeach
</script>
@endpush
@endsection
