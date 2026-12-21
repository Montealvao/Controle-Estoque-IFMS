<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompraRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'documento' => ['required', 'string', 'max:255'],
            'fornecedor_id' => ['required', 'exists:usuarios,id'],
            'forma_pagamento_id' => ['required', 'exists:formas_pagamento,id'],
            'orcamento_compra_id' => ['nullable', 'exists:orcamentos_compra,id'],
            'data' => ['required', 'date'],
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.produto_id' => ['required', 'exists:produtos,id'],
            'itens.*.quantidade' => ['required', 'integer', 'min:1'],
            'itens.*.valor_unitario' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'fornecedor_id.required' => 'Selecione o fornecedor.',
            'forma_pagamento_id.required' => 'Selecione a forma de pagamento.',
            'itens.required' => 'Adicione ao menos um item à compra.',
        ];
    }
}
