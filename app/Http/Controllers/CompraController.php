<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompraRequest;
use App\Models\FormaPagamento;
use App\Models\Produto;
use App\Repositories\CompraRepositorio;
use App\Repositories\UsuarioRepositorio;
use App\Services\CompraService;

class CompraController extends Controller
{
    public function __construct(
        private CompraRepositorio $compraRepositorio,
        private CompraService $compraService,
        private UsuarioRepositorio $usuarioRepositorio
    ) {
    }

    public function index()
    {
        $compras = $this->compraRepositorio->todas();

        return view('compras.index', compact('compras'));
    }

    public function create()
    {
        $fornecedores = $this->usuarioRepositorio->buscarFornecedores(null);
        $produtos = Produto::with('categoria')->get();
        $formasPagamento = FormaPagamento::with('itens')->get();

        return view('compras.create', compact('fornecedores', 'produtos', 'formasPagamento'));
    }

    public function store(CompraRequest $request)
    {
        $this->compraService->create($request->validated());

        return redirect()->route('admin.compras.index')
            ->with('success', 'Compra registrada com sucesso.');
    }

    public function show(int $id)
    {
        $compra = $this->compraRepositorio->comItens($id);

        return view('compras.show', compact('compra'));
    }
}
