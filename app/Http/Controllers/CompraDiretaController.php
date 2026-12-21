<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompraDiretaRequest;
use App\Models\Produto;
use App\Services\CompraDiretaService;

class CompraDiretaController extends Controller
{
    public function __construct(
        private CompraDiretaService $compraDiretaService
    ) {
    }

    // Tela estilo "nota fiscal / contas a pagar" antes de confirmar a compra.
    public function create(int $produto)
    {
        $produto = Produto::with('categoria')->findOrFail($produto);

        return view('compras-diretas.create', compact('produto'));
    }

    public function store(CompraDiretaRequest $request, int $produto)
    {
        $quantidade = (int) $request->validated()['quantidade'];
        $produtoAtualizado = $this->compraDiretaService->registrar($produto, $quantidade);

        return redirect()->route('produtos.index')
            ->with('success', $quantidade.' unidade(s) de "'.$produtoAtualizado->nome.'" compradas e debitadas do estoque.');
    }
}
