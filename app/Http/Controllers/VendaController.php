<?php

namespace App\Http\Controllers;

use App\Enums\EPapel;
use App\Http\Requests\ComprarProdutoRequest;
use App\Http\Requests\VendaRequest;
use App\Models\FormaPagamento;
use App\Models\Produto;
use App\Models\Venda;
use App\Repositories\VendaRepositorio;
use App\Services\VendaService;
use Illuminate\Support\Facades\Auth;

class VendaController extends Controller
{
    public function __construct(
        private VendaRepositorio $vendaRepositorio,
        private VendaService $vendaService
    ) {
    }

    public function index()
    {
        $vendas = $this->vendaRepositorio->todas();

        return view('vendas.index', compact('vendas'));
    }

    public function indexCliente()
    {
        $vendas = $this->vendaRepositorio->doCliente(Auth::id());

        return view('vendas.index-cliente', compact('vendas'));
    }

    public function create()
    {
        $produtos = Produto::with('categoria')->where('qtde_estoque', '>', 0)->get();
        $formasPagamento = FormaPagamento::with('itens')->get();

        return view('vendas.create', compact('produtos', 'formasPagamento'));
    }

    public function store(VendaRequest $request)
    {
        $this->vendaService->create($request->validated(), Auth::id());

        return redirect()->route('cliente.vendas.index')
            ->with('success', 'Pedido enviado com sucesso.');
    }

    public function show(int $id)
    {
        $venda = $this->vendaRepositorio->comItens($id);

        $papel = Auth::user()->papel?->nome;

        abort_unless($papel === EPapel::ADMINISTRADOR || $venda->cliente_id === Auth::id(), 403);

        return view('vendas.show', compact('venda'));
    }

    public function aprovar(int $id)
    {
        $this->vendaService->aprovar($id);

        return redirect()->route('admin.vendas.show', $id)
            ->with('success', 'Venda aprovada. Registre a conta a receber correspondente.');
    }

    public function recusar(int $id)
    {
        $this->vendaService->recusar($id);

        return redirect()->route('admin.vendas.show', $id)
            ->with('success', 'Venda recusada.');
    }

    public function comprarProduto(int $produtoId)
    {
        $produto = Produto::with('categoria')->findOrFail($produtoId);

        if ($produto->qtde_estoque <= 0) {
            return redirect()->route('produtos.show', $produto->id)
                ->with('error', 'Este produto está indisponível.');
        }

        $formasPagamento = FormaPagamento::with('itens')->get();

        return view('vendas.comprar-produto', compact('produto', 'formasPagamento'));
    }

    public function storeProduto(ComprarProdutoRequest $request, int $produtoId)
    {
        $dados = $request->validated();

        $dados['tipo'] = Venda::COMPRA_DIRETA;

        $dados['itens'] = [
            [
                'produto_id' => $produtoId,
                'quantidade' => $dados['quantidade'],
            ],
        ];

        $venda = $this->vendaService->create($dados, Auth::id());

        return redirect()->route('cliente.vendas.show', $venda->id)
            ->with('success', 'Pedido enviado com sucesso.');
    }
}
