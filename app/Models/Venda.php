<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    use HasFactory;

    protected $table = 'vendas';

    protected $fillable = ['documento', 'cliente_id', 'forma_pagamento_id', 'tipo', 'estado', 'data', 'valor'];

    protected $casts = ['data' => 'date'];

    public const PENDENTE = 'pendente';
    public const APROVADA = 'aprovada';
    public const RECUSADA = 'recusada';

    public const COMPRA_DIRETA = 'compra_direta';
    public const ORCAMENTO = 'orcamento';

    public function cliente()
    {
        return $this->belongsTo(Usuario::class, 'cliente_id');
    }

    public function formaPagamento()
    {
        return $this->belongsTo(FormaPagamento::class);
    }

    public function itens()
    {
        return $this->hasMany(ItemVenda::class);
    }

    public function contasReceber()
    {
        return $this->hasMany(ContaReceber::class);
    }
}
