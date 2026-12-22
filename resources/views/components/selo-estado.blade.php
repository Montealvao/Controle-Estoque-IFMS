@props(['v'])
@php($cor = match ($v) {
    'aprovado', 'aprovada', 'pago', 'recebido' => 'salvia',
    'recusado', 'recusada', 'vencida' => 'terracota',
    default => 'caramelo', // em_analise, pendente, em_aberto
})
@php($rotulo = str_replace('_', ' ', $v))
<span class="selo selo-{{ $cor }}">{{ ucfirst($rotulo) }}</span>
