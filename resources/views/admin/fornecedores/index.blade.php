@extends('layouts.app')
@section('titulo', 'Fornecedores')
@section('conteudo')
  <h1 class="h3 mb-3">Fornecedores</h1>
  <form method="GET" action="{{ route('admin.fornecedores.index') }}" class="mb-3">
    <div class="input-group" style="max-width:420px">
      <input type="text" name="busca" class="form-control" placeholder="Buscar por nome, e-mail ou documento"
        value="{{ request('busca') }}">
      <button class="btn btn-outline-caramelo"><i class="bi bi-search"></i></button>
    </div>
  </form>
  <div class="card">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Nome</th>
            <th>Documento</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th class="text-end">Ações</th>
          </tr>
        </thead>
        <tbody>
          @forelse($fornecedores as $f)
            <tr>
              <td>{{ $f->nome }}</td>
              <td>{{ $f->documento }}</td>
              <td>{{ $f->email }}</td>
              <td>{{ $f->telefone }}</td>
              <td class="text-end text-nowrap">
                <a class="btn btn-sm btn-outline-caramelo" href="{{ route('admin.usuario.editar', $f->id) }}"><i
                    class="bi bi-pencil"></i></a>
                <form action="{{ route('admin.usuario.excluir', $f->id) }}" method="POST" class="d-inline"
                  data-confirmar="Excluir o fornecedor {{ $f->nome }}?">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-terracota"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-5"><i class="bi bi-truck icone-vazio d-block"></i>Nenhum
                fornecedor encontrado.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection