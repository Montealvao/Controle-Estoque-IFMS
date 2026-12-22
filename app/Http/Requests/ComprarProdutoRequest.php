<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ComprarProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'documento' => ['required', 'string', 'max:255'],
            'forma_pagamento_id' => ['required', 'exists:formas_pagamento,id'],
            'quantidade' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'documento.required' => 'Informe o documento da venda.',
            'forma_pagamento_id.required' => 'Selecione a forma de pagamento.',
            'quantidade.required' => 'Informe a quantidade desejada.',
            'quantidade.integer' => 'A quantidade deve ser um número inteiro.',
            'quantidade.min' => 'A quantidade mínima é 1.',
        ];
    }
}