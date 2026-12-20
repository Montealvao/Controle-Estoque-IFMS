<?php

namespace App\Services;

use App\Enums\EPapel;
use App\Models\Usuario;
use App\Repositories\UsuarioRepositorio;

class UsuarioService
{
    //  public function __construct(
    //     private UsuarioRepositorio $usuarioRepositorio
    // ) {}

    // // public function index(string $busca, EPapel $papel)
    // // {
    // //     $usuarios = $this->usuarioRepositorio->;

    // //     return $usuarios;
    // // }


    public function create(array $request): Usuario
    {
        return Usuario::create([
            'nome' => $request['nome'],
            'documento' => $request['documento'],
            'email' => $request['email'],
            'senha' => $request['senha'],
            'endereco' => $request['endereco'],
            'telefone' => $request['telefone'],
            'papel_id' => $request['papel_id'],
        ]);
    }

    public function update(array $request, int  $id): bool
    {
        $fornecedor = Usuario::findOrFail($id);

        return $fornecedor->update([
            'nome' => $request['nome'],
            'documento' => $request['documento'],
            'email' => $request['email'],
            'endereco' => $request['endereco'],
            'telefone' => $request['telefone'],
            'papel_id' => $request['papel_id'],
        ]);
    }

    public function delete(int $id)
    {
        $fornecedor = Usuario::findOrFail($id);

        $fornecedor->update([
            'ativo' => 0
        ]);
    }
}
