<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProdutoRequest;
use App\Models\Produto;
use App\Services\ProdutoService;
use Illuminate\Http\Request;
use App\Models\Categoria;

class ProdutoController extends Controller
{
    public function __construct(
        private ProdutoService $produtoService
    ) {
    }

    public function index()
    {
        $produtos = Produto::with('categoria')->orderBy('nome')->paginate(10);

        return view('produtos.index', compact('produtos'));
    }

    // Novo: detalhe público do produto, usado pelo cliente para iniciar a compra.
    public function show(int $id)
    {
        $produto = Produto::with('categoria')->findOrFail($id);

        return view('produtos.show', compact('produto'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nome')->get();
        return view('produtos.create', compact('categorias'));
    }

    public function store(ProdutoRequest $request)
    {
        $this->produtoService->create($request->validated());
        return redirect()->route('produtos.index');
    }

    public function edit(int $id)
    {
        $categorias = Categoria::orderBy('nome')->get();
        $produto = Produto::findOrFail($id);

        return view('produtos.edit', compact('produto', 'categorias'));
    }

    public function update(ProdutoRequest $request, int $id)
    {
        $this->produtoService->update($request->validated(), $id);
        return redirect()->route('produtos.index');
    }

    public function destroy(int $id)
    {
        $this->produtoService->delete($id);
        return redirect()->route('produtos.index');
    }
}
