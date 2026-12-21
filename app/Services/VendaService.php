<?php

namespace App\Services;

use App\Models\Venda;
use Illuminate\Support\Facades\DB;

class VendaService
{
    public function create(array $dados, int $clienteId): Venda
    {
        return DB::transaction(function () use ($dados, $clienteId) {
            $valorTotal = 0;
            foreach ($dados['itens'] as $item) {
                $valorTotal += $item['quantidade'] * $item['valor_unitario'];
            }

            $venda = Venda::create([
                'documento' => $dados['documento'],
                'cliente_id' => $clienteId,
                'forma_pagamento_id' => $dados['forma_pagamento_id'],
                'tipo' => $dados['tipo'],
                'estado' => Venda::PENDENTE,
                'data' => now(),
                'valor' => $valorTotal,
            ]);

            foreach ($dados['itens'] as $item) {
                $venda->itens()->create([
                    'produto_id' => $item['produto_id'],
                    'quantidade' => $item['quantidade'],
                    'valor_unitario' => $item['valor_unitario'],
                    'valor_total' => $item['quantidade'] * $item['valor_unitario'],
                ]);
            }

            return $venda;
        });
    }

    public function aprovar(int $id): Venda
    {
        $venda = Venda::findOrFail($id);
        $venda->update(['estado' => Venda::APROVADA]);

        return $venda;
    }

    public function recusar(int $id): Venda
    {
        $venda = Venda::findOrFail($id);
        $venda->update(['estado' => Venda::RECUSADA]);

        return $venda;
    }
}
