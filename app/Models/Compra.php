<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    protected $table = 'compras';

    protected $fillable = ['documento', 'fornecedor_id', 'forma_pagamento_id', 'orcamento_compra_id', 'data', 'valor'];

    protected $casts = ['data' => 'date'];

    public function fornecedor()
    {
        return $this->belongsTo(Usuario::class, 'fornecedor_id');
    }

    public function formaPagamento()
    {
        return $this->belongsTo(FormaPagamento::class);
    }

    public function orcamentoCompra()
    {
        return $this->belongsTo(OrcamentoCompra::class);
    }

    public function itens()
    {
        return $this->hasMany(ItemCompra::class);
    }

    public function contasPagar()
    {
        return $this->hasMany(ContaPagar::class);
    }
}
