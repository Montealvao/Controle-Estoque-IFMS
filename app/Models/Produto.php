<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Categoria;

class Produto extends Model
{
    protected $table = 'produtos';

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    protected $fillable = [
        'nome',
        'embalagem',
        'qtde_estoque',
        'codigo_barra',
        'valor_compra',
        'valor_venda',
        'categoria_id',
        'qtde_minima',
        'qtde_maxima',
        'imagem',
    ];

    // Preço de venda ao cliente: valor de compra + margem de lucro da categoria.
    // Não substitui o campo 'valor_venda' (preenchido pelo fornecedor) — é só o
    // valor usado na tela de compra do cliente, como pedido.
    public function getValorVendaCalculadoAttribute(): float
    {
        $margem = $this->categoria->margem_lucro ?? 0;

        return round($this->valor_compra * (1 + $margem / 100), 2);
    }
}
