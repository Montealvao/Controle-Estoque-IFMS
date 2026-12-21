<?php

namespace App\Services;

use App\Models\Compra;
use App\Models\ContaPagar;
use App\Models\FormaPagamento;
use App\Models\Produto;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CompraService
{
    public function create(array $dados): Compra
    {
        return DB::transaction(function () use ($dados) {
            $valorTotal = 0;
            foreach ($dados['itens'] as $item) {
                $valorTotal += $item['quantidade'] * $item['valor_unitario'];
            }

            $compra = Compra::create([
                'documento' => $dados['documento'],
                'fornecedor_id' => $dados['fornecedor_id'],
                'forma_pagamento_id' => $dados['forma_pagamento_id'],
                'data' => $dados['data'],
                'valor' => $valorTotal,
            ]);

            foreach ($dados['itens'] as $item) {
                $compra->itens()->create([
                    'produto_id' => $item['produto_id'],
                    'quantidade' => $item['quantidade'],
                    'valor_unitario' => $item['valor_unitario'],
                    'valor_total' => $item['quantidade'] * $item['valor_unitario'],
                ]);

                // Atualiza valor de compra, valor de venda (pela margem da categoria) e estoque
                $produto = Produto::with('categoria')->findOrFail($item['produto_id']);
                $margem = (float) ($produto->categoria->margem_lucro ?? 0);
                $novoValorCompra = (float) $item['valor_unitario'];
                $novoValorVenda = round($novoValorCompra * (1 + $margem / 100), 2);

                $produto->update([
                    'valor_compra' => $novoValorCompra,
                    'valor_venda' => $novoValorVenda,
                    'qtde_estoque' => $produto->qtde_estoque + (int) $item['quantidade'],
                ]);
            }

            // Gera contas a pagar conforme o parcelamento da forma de pagamento
            $formaPagamento = FormaPagamento::with('itens')->findOrFail($dados['forma_pagamento_id']);
            $dataBase = Carbon::parse($dados['data']);
            $parcelas = $formaPagamento->itens;
            $somaParcelas = 0;
            $totalParcelas = $parcelas->count();

            foreach ($parcelas as $indice => $parcela) {
                $isUltima = ($indice === $totalParcelas - 1);
                $valorParcela = $isUltima
                    ? round($valorTotal - $somaParcelas, 2)
                    : round($valorTotal * ($parcela->porcentagem / 100), 2);
                $somaParcelas += $valorParcela;

                ContaPagar::create([
                    'documento' => $dados['documento'] . '-' . ($indice + 1) . '/' . $totalParcelas,
                    'fornecedor_id' => $dados['fornecedor_id'],
                    'compra_id' => $compra->id,
                    'data_vencimento' => $dataBase->copy()->addDays((int) $parcela->dia)->toDateString(),
                    'valor' => $valorParcela,
                    'situacao' => 'em_aberto',
                ]);
            }

            return $compra;
        });
    }
}
