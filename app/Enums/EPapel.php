<?php

namespace App\Enums;

enum EPapel: string
{
    case CLIENTE = 'cliente';
    case FORNECEDOR = 'fornecedor';
    case ADMINISTRADOR = 'administrador';
}
