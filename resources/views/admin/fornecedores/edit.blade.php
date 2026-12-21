<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Fornecedor</title>
</head>

<body>
    <div class="container mt-4">
        <form action="{{ route('admin.usuario.atualizar', $fornecedor->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">
                    Nome
                </label>
                <input type="text" name="nome" class="form-control" value="{{ $fornecedor->nome }}">
            </div>
            <div class="mb-3">
                <label class="form-label">
                    Documento
                </label>
                <input type="text" name="documento" class="form-control" value="{{ $fornecedor->documento }}">
            </div>
            <div class="mb-3">
                <label class="form-label">
                    Email
                </label>
                <input type="email" name="email" class="form-control" value="{{ $fornecedor->email }}">
            </div>
            <div class="mb-3">
                <label class="form-label">
                    Endereço
                </label>
                <input type="text" name="endereco" class="form-control" value="{{ $fornecedor->endereco }}">
            </div>
            <div class="mb-3">
                <label class="form-label">
                    Telefone
                </label>
                <input type="text" name="telefone" class="form-control" value="{{ $fornecedor->telefone }}">
            </div>
            <!-- 4. Substitua o botão Gravar por: -->
            <button type="submit" class="btn btn-primary">
                Salvar
            </button>
        </form>
    </div>
</body>

</html>