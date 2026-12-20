<?php

namespace App\Http\Controllers;

use App\Repositories\UsuarioRepositorio;
use Illuminate\Http\Request;

class FornecedorController extends Controller
{
    public function __construct(
        private UsuarioRepositorio $usuarioRepositorio
    ) {}

    public function index(Request $request)
    {
        $busca = $request->busca;

        $fornecedores = $this->usuarioRepositorio->buscarFornecedores($busca);

        return view('admin.fornecedores.index', compact('fornecedores'));
    }

}
