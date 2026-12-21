<?php

namespace App\Services;

use App\Models\FormaPagamento;
use Illuminate\Support\Facades\DB;

class FormaPagamentoService
{
    public function create(array $dados): FormaPagamento
    {
        return DB::transaction(function () use ($dados) {
            $forma = FormaPagamento::create([
                'descricao' => $dados['descricao'],
                'numero_parcelas' => count($dados['itens']),
            ]);

            $forma->itens()->createMany($dados['itens']);

            return $forma;
        });
    }

    public function update(array $dados, int $id): FormaPagamento
    {
        return DB::transaction(function () use ($dados, $id) {
            $forma = FormaPagamento::findOrFail($id);
            $forma->update([
                'descricao' => $dados['descricao'],
                'numero_parcelas' => count($dados['itens']),
            ]);

            $forma->itens()->delete();
            $forma->itens()->createMany($dados['itens']);

            return $forma;
        });
    }

    public function delete(int $id): void
    {
        FormaPagamento::findOrFail($id)->delete();
    }
}
