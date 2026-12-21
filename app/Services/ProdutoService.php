<?php

namespace App\Services;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProdutoService
{
    private function calcularValorVenda(float $valorCompra, int $categoriaId): float
    {
        $categoria = Categoria::find($categoriaId);
        $margem = (float) ($categoria->margem_lucro ?? 0);

        return round($valorCompra * (1 + $margem / 100), 2);
    }

    public function create(array $request): Produto
    {
        $valorCompra = (float) $request['valor_compra'];
        $categoriaId = (int) $request['categoria_id'];

        $imagemPath = null;
        if (isset($request['imagem']) && $request['imagem'] instanceof UploadedFile) {
            $imagemPath = $request['imagem']->store('produtos', 'public');
        }

        return Produto::create([
            'nome' => $request['nome'],
            'embalagem' => $request['embalagem'],
            'qtde_estoque' => $request['qtde_estoque'],
            'codigo_barra' => $request['codigo_barra'],
            'valor_compra' => $valorCompra,
            'valor_venda' => $this->calcularValorVenda($valorCompra, $categoriaId),
            'categoria_id' => $categoriaId,
            'qtde_minima' => $request['qtde_minima'],
            'qtde_maxima' => $request['qtde_maxima'],
            'imagem' => $imagemPath,
        ]);
    }

    public function update(array $request, int $id): bool
    {
        $produto = Produto::findOrFail($id);
        $valorCompra = (float) $request['valor_compra'];
        $categoriaId = (int) $request['categoria_id'];

        $imagemPath = $produto->imagem;
        if (isset($request['imagem']) && $request['imagem'] instanceof UploadedFile) {
            if ($produto->imagem) {
                Storage::disk('public')->delete($produto->imagem);
            }
            $imagemPath = $request['imagem']->store('produtos', 'public');
        }

        return $produto->update([
            'nome' => $request['nome'],
            'embalagem' => $request['embalagem'],
            'qtde_estoque' => $request['qtde_estoque'],
            'codigo_barra' => $request['codigo_barra'],
            'valor_compra' => $valorCompra,
            'valor_venda' => $this->calcularValorVenda($valorCompra, $categoriaId),
            'categoria_id' => $categoriaId,
            'qtde_minima' => $request['qtde_minima'],
            'qtde_maxima' => $request['qtde_maxima'],
            'imagem' => $imagemPath,
        ]);
    }

    public function delete(int $id)
    {
        $produto = Produto::findOrFail($id);
        if ($produto->imagem) {
            Storage::disk('public')->delete($produto->imagem);
        }
        $produto->delete();
    }
}
