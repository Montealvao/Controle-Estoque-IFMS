<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VendaRequest extends FormRequest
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
            'tipo' => ['required', Rule::in(['compra_direta', 'orcamento'])],
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.produto_id' => ['required', 'exists:produtos,id'],
            'itens.*.quantidade' => ['required', 'integer', 'min:1'],
            'itens.*.valor_unitario' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'forma_pagamento_id.required' => 'Selecione a forma de pagamento.',
            'itens.required' => 'Adicione ao menos um item ao pedido.',
        ];
    }
}
