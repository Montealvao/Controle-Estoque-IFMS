<?php

namespace App\Http\Controllers;

use App\Repositories\UsuarioRepositorio;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function __construct(
        private UsuarioRepositorio $usuarioRepositorio
    ) {}

    public function index(Request $request){
        $busca = $request->busca;

        $clientes = $this->usuarioRepositorio->buscarClientes($busca);

        return view('cliente.catalogo', compact('clientes'));
    }
}
