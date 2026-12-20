<?php

namespace App\Enums;

enum EPapel: string
{
    case ADMINISTRADOR = 'administrador';
    case CLIENTE = 'cliente';
    case FORNECEDOR = 'fornecedor';

    public static function valoresPublicos(): array
    {
        return [
            self::CLIENTE->value,
            self::FORNECEDOR->value,
        ];
    }
}
