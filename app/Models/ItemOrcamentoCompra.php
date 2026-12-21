<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemOrcamentoCompra extends Model
{
    protected $table = 'itens_orcamento_compra';

    protected $fillable = ['orcamento_compra_id', 'produto_id', 'quantidade', 'valor'];

    public function orcamentoCompra()
    {
        return $this->belongsTo(OrcamentoCompra::class);
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }
}
