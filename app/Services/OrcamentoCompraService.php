<?php

namespace App\Services;

use App\Models\OrcamentoCompra;
use Illuminate\Support\Facades\DB;

class OrcamentoCompraService
{
    public function create(array $dados): OrcamentoCompra
    {
        return DB::transaction(function () use ($dados) {
            $orcamento = OrcamentoCompra::create([
                'documento' => $dados['documento'],
                'fornecedor_id' => $dados['fornecedor_id'],
                'data' => $dados['data'],
                'estado' => OrcamentoCompra::AGUARDANDO_PROPOSTA,
            ]);

            foreach ($dados['itens'] as $item) {
                $orcamento->itens()->create([
                    'produto_id' => $item['produto_id'],
                    'quantidade' => $item['quantidade'],
                    'valor' => null,
                ]);
            }

            return $orcamento;
        });
    }

    // O fornecedor informa o valor unitário de cada item recebido.
    public function responder(array $dados, int $id): OrcamentoCompra
    {
        return DB::transaction(function () use ($dados, $id) {
            $orcamento = OrcamentoCompra::findOrFail($id);

            foreach ($dados['itens'] as $itemId => $valor) {
                $orcamento->itens()->whereKey($itemId)->update(['valor' => $valor]);
            }

            $orcamento->update(['estado' => OrcamentoCompra::EM_ANALISE]);

            return $orcamento->fresh('itens');
        });
    }

    public function aprovar(int $id): OrcamentoCompra
    {
        $orcamento = OrcamentoCompra::findOrFail($id);
        $orcamento->update(['estado' => OrcamentoCompra::APROVADO]);

        return $orcamento;
    }

    public function recusar(int $id): OrcamentoCompra
    {
        $orcamento = OrcamentoCompra::findOrFail($id);
        $orcamento->update(['estado' => OrcamentoCompra::RECUSADO]);

        return $orcamento;
    }
}
