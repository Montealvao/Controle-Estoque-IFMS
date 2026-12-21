<?php

namespace App\Services;

use App\Models\Categoria;
use Illuminate\Support\Facades\DB;

class CategoriaService
{
    public function create(array $request): Categoria
    {
        return Categoria::create([
            'nome' => $request['nome'],
            'margem_lucro' => $request['margem_lucro'],
        ]);
    }

    public function update(array $request, int $id): bool
    {
        return DB::transaction(function () use ($request, $id) {
            $categoria = Categoria::findOrFail($id);

            $updated = $categoria->update([
                'nome' => $request['nome'],
                'margem_lucro' => $request['margem_lucro'],
            ]);

            $margem = (float) $request['margem_lucro'];

            // Atualiza o preço de venda de todos os produtos da categoria
            $categoria->produtos()->each(function ($produto) use ($margem) {
                $novoValorVenda = round((float) $produto->valor_compra * (1 + $margem / 100), 2);
                $produto->update(['valor_venda' => $novoValorVenda]);
            });

            return $updated;
        });
    }

    public function delete(int $id)
    {
        $categoria = Categoria::findOrFail($id);

        $categoria->delete();
    }
}
