<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrcamentoCompraRequest;
use App\Http\Requests\PropostaOrcamentoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use App\Repositories\OrcamentoCompraRepositorio;
use App\Repositories\UsuarioRepositorio;
use App\Services\OrcamentoCompraService;
use Illuminate\Support\Facades\Auth;

class OrcamentoCompraController extends Controller
{
    public function __construct(
        private OrcamentoCompraRepositorio $orcamentoCompraRepositorio,
        private OrcamentoCompraService $orcamentoCompraService,
        private UsuarioRepositorio $usuarioRepositorio
    ) {
    }

    // Administrador: lista todas as solicitações enviadas aos fornecedores.
    public function index()
    {
        $orcamentos = $this->orcamentoCompraRepositorio->todos();

        return view('orcamentos.index', compact('orcamentos'));
    }

    public function create()
    {
        $fornecedores = $this->usuarioRepositorio->buscarFornecedores(null);
        $produtos = Produto::with('categoria')->get();

        return view('orcamentos.create', compact('fornecedores', 'produtos'));
    }

    public function store(OrcamentoCompraRequest $request)
    {
        $this->orcamentoCompraService->create($request->validated());

        return redirect()->route('admin.orcamentos.index')
            ->with('success', 'Solicitação de orçamento enviada ao fornecedor.');
    }

    // Aberta por administrador ou pelo próprio fornecedor (a view muda conforme o perfil).
    public function show(int $id)
    {
        $orcamento = $this->orcamentoCompraRepositorio->comItens($id);

        return view('orcamentos.show', compact('orcamento'));
    }

    // Tela do fornecedor para preencher os valores dos itens recebidos.
    public function responderForm(int $id)
    {
        $orcamento = $this->orcamentoCompraRepositorio->comItens($id);

        abort_unless($orcamento->fornecedor_id === Auth::id(), 403);

        return view('orcamentos.responder', compact('orcamento'));
    }

    public function responder(PropostaOrcamentoRequest $request, int $id)
    {
        $orcamento = $this->orcamentoCompraRepositorio->comItens($id);

        abort_unless($orcamento->fornecedor_id === Auth::id(), 403);

        $this->orcamentoCompraService->responder($request->validated(), $id);

        return redirect()->route('fornecedor.orcamentos.index')
            ->with('success', 'Proposta enviada ao administrador.');
    }

    public function aprovar(int $id)
    {
        $this->orcamentoCompraService->aprovar($id);

        return redirect()->route('admin.orcamentos.show', $id)
            ->with('success', 'Orçamento aprovado. Registre a compra para dar continuidade.');
    }

    public function recusar(int $id)
    {
        $this->orcamentoCompraService->recusar($id);

        return redirect()->route('admin.orcamentos.show', $id)
            ->with('success', 'Orçamento recusado.');
    }

    // Fornecedor: lista apenas os orçamentos que ele recebeu.
    public function indexFornecedor()
    {
        $orcamentos = $this->orcamentoCompraRepositorio->doFornecedor(Auth::id());

        return view('orcamentos.index-fornecedor', compact('orcamentos'));
    }
}
