<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrcamentoCompra extends Model
{
    use HasFactory;

    protected $table = 'orcamentos_compra';

    protected $fillable = ['documento', 'fornecedor_id', 'data', 'estado'];

    protected $casts = ['data' => 'date'];

    public const AGUARDANDO_PROPOSTA = 'aguardando_proposta';
    public const EM_ANALISE = 'em_analise';
    public const APROVADO = 'aprovado';
    public const RECUSADO = 'recusado';

    public function fornecedor()
    {
        return $this->belongsTo(Usuario::class, 'fornecedor_id');
    }

    public function itens()
    {
        return $this->hasMany(ItemOrcamentoCompra::class);
    }

    public function compra()
    {
        return $this->hasOne(Compra::class);
    }

    public function getValorTotalAttribute(): ?float
    {
        if ($this->itens->contains(fn ($i) => $i->valor === null)) {
            return null;
        }

        return (float) $this->itens->sum(fn ($i) => $i->valor * $i->quantidade);
    }
}
