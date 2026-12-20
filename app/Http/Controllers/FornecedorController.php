<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Models\Usuario;
use App\Repositories\UsuarioRepositorio;
use App\Services\UsuarioService;

class FornecedorController extends Controller
{
    public function __construct(
        private UsuarioRepositorio $usuarioRepositorio
    ) {}

    public function index(UsuarioRequest $request)
    {
        $busca = $request->busca;

        $fornecedores = $this->usuarioRepositorio->buscarFornecedores($busca);

        return view('admin.fornecedores.index', compact('fornecedores'));
    }

}
