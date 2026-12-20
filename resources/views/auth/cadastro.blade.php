@extends('layouts.auth')
@section('titulo', 'Cadastro')
@section('conteudo')
<h2 class="h4 mb-4">Criar conta</h2>
<form method="POST" action="{{ route('usuario.gravar') }}">
  @csrf
  <x-campo name="nome" label="Nome" data-autofoco />
  <x-campo name="documento" label="Documento (CPF/CNPJ)" />
  <x-campo name="email" label="E-mail" type="email" />
  <div class="row">
    <div class="col-md-6"><x-campo name="telefone" label="Telefone" /></div>
    <div class="col-md-6">
      <div class="mb-3">
        <label class="form-label" for="papel_id">Tipo de conta *</label>
        <select name="papel_id" id="papel_id" class="form-select @error('papel_id') is-invalid @enderror" required>
          @foreach ($papeis as $papel)
            <option value="{{ $papel->id }}" @selected((string) old('papel_id') === (string) $papel->id)>
              {{ ucfirst($papel->nome->value) }}
            </option>
          @endforeach
        </select>
        @error('papel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">Contas de administrador são criadas internamente.</div>
      </div>
    </div>
  </div>
  <x-campo name="endereco" label="Endereço" />
  <x-campo name="senha" label="Senha" type="password" ajuda="Mínimo de 5 caracteres." />
  <button class="btn btn-caramelo w-100">Cadastrar</button>
</form>
<p class="text-center mt-3 mb-0">Já tem conta? <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Entrar</a></p>
@endsection
