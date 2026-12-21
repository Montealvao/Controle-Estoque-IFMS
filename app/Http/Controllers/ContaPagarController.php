<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContaPagarRequest;
use App\Models\Compra;
use App\Repositories\ContaPagarRepositorio;
use App\Repositories\UsuarioRepositorio;
use App\Services\ContaPagarService;

class ContaPagarController extends Controller
{
    public function __construct(
        private ContaPagarRepositorio $contaPagarRepositorio,
        private ContaPagarService $contaPagarService,
        private UsuarioRepositorio $usuarioRepositorio
    ) {
    }

    public function index()
    {
        $contasPagar = $this->contaPagarRepositorio->todas();

        return view('contas-pagar.index', compact('contasPagar'));
    }

    public function create()
    {
        $fornecedores = $this->usuarioRepositorio->buscarFornecedores(null);
        $compras = Compra::with('fornecedor')->get();

        return view('contas-pagar.create', compact('fornecedores', 'compras'));
    }

    public function store(ContaPagarRequest $request)
    {
        $this->contaPagarService->create($request->validated());

        return redirect()->route('admin.contas-pagar.index')
            ->with('success', 'Conta a pagar lançada com sucesso.');
    }

    public function pagar(int $id)
    {
        $this->contaPagarService->registrarPagamento($id);

        return redirect()->route('admin.contas-pagar.index')
            ->with('success', 'Pagamento registrado com sucesso.');
    }
}
