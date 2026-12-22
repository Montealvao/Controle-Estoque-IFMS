<?php

namespace App\Services;

use App\Mail\VendaRealizadaMail;
use App\Models\ContaReceber;
use App\Models\FormaPagamento;
use App\Models\Produto;
use App\Models\Venda;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class VendaService
{
    public function create(array $dados, int $clienteId): Venda
    {
        $venda = DB::transaction(function () use ($dados, $clienteId) {
            $dataVenda = isset($dados['data'])
                ? Carbon::parse($dados['data'])
                : now();

            $valorTotal = 0;
            $itensVenda = [];

            foreach ($dados['itens'] as $item) {
                $produto = Produto::with('categoria')
                    ->lockForUpdate()
                    ->findOrFail($item['produto_id']);

                $quantidade = (int) $item['quantidade'];

                if ($quantidade > $produto->qtde_estoque) {
                    throw ValidationException::withMessages([
                        'itens' => "Estoque insuficiente para o produto {$produto->nome} (disponível: {$produto->qtde_estoque}).",
                    ]);
                }

                $valorUnitario = $produto->valor_venda_calculado;
                $valorItem = round($quantidade * $valorUnitario, 2);

                $valorTotal += $valorItem;

                $itensVenda[] = [
                    'produto' => $produto,
                    'quantidade' => $quantidade,
                    'valor_unitario' => $valorUnitario,
                    'valor_total' => $valorItem,
                ];
            }

            $venda = Venda::create([
                'documento' => $dados['documento'],
                'cliente_id' => $clienteId,
                'forma_pagamento_id' => $dados['forma_pagamento_id'],
                'tipo' => $dados['tipo'] ?? Venda::COMPRA_DIRETA,
                'estado' => Venda::APROVADA,
                'data' => $dataVenda->toDateString(),
                'valor' => $valorTotal,
            ]);

            foreach ($itensVenda as $item) {
                $venda->itens()->create([
                    'produto_id' => $item['produto']->id,
                    'quantidade' => $item['quantidade'],
                    'valor_unitario' => $item['valor_unitario'],
                    'valor_total' => $item['valor_total'],
                ]);

                $item['produto']->decrement(
                    'qtde_estoque',
                    $item['quantidade']
                );
            }

            $formaPagamento = FormaPagamento::with('itens')
                ->findOrFail($dados['forma_pagamento_id']);

            $parcelas = $formaPagamento->itens;
            $somaParcelas = 0;
            $totalParcelas = $parcelas->count();

            foreach ($parcelas as $indice => $parcela) {
                $isUltima = ($indice === $totalParcelas - 1);

                $valorParcela = $isUltima
                    ? round($valorTotal - $somaParcelas, 2)
                    : round($valorTotal * ($parcela->porcentagem / 100), 2);

                $somaParcelas += $valorParcela;

                ContaReceber::create([
                    'documento' => $dados['documento'] . '-' . ($indice + 1) . '/' . $totalParcelas,
                    'cliente_id' => $clienteId,
                    'venda_id' => $venda->id,
                    'data_vencimento' => $dataVenda->copy()
                        ->addDays((int) $parcela->dia)
                        ->toDateString(),
                    'valor' => $valorParcela,
                ]);
            }

            return $venda;
        });

        $venda->load(['cliente', 'formaPagamento', 'itens.produto']);

        if ($venda->cliente?->email) {
            Mail::to($venda->cliente->email)
                ->send(new VendaRealizadaMail($venda));
        }

        return $venda;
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
