<?php

namespace App\Http\Controllers;

use App\Http\Requests\FormaPagamentoRequest;
use App\Models\FormaPagamento;
use App\Services\FormaPagamentoService;

class FormaPagamentoController extends Controller
{
    public function __construct(
        private FormaPagamentoService $formaPagamentoService
    ) {
    }

    public function index()
    {
        $formasPagamento = FormaPagamento::with('itens')->paginate(10);

        return view('formas-pagamento.index', compact('formasPagamento'));
    }

    public function create()
    {
        return view('formas-pagamento.create');
    }

    public function store(FormaPagamentoRequest $request)
    {
        $this->formaPagamentoService->create($request->validated());

        return redirect()->route('admin.formas-pagamento.index')
            ->with('success', 'Forma de pagamento cadastrada com sucesso.');
    }

    public function edit(int $id)
    {
        $formaPagamento = FormaPagamento::with('itens')->findOrFail($id);

        return view('formas-pagamento.edit', compact('formaPagamento'));
    }

    public function update(FormaPagamentoRequest $request, int $id)
    {
        $this->formaPagamentoService->update($request->validated(), $id);

        return redirect()->route('admin.formas-pagamento.index')
            ->with('success', 'Forma de pagamento atualizada com sucesso.');
    }

    public function destroy(int $id)
    {
        $this->formaPagamentoService->delete($id);

        return redirect()->route('admin.formas-pagamento.index')
            ->with('success', 'Forma de pagamento excluída com sucesso.');
    }
}
