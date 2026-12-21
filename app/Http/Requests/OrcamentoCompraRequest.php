<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrcamentoCompraRequest extends FormRequest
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
            'data' => ['required', 'date'],
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.produto_id' => ['required', 'exists:produtos,id'],
            'itens.*.quantidade' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'fornecedor_id.required' => 'Selecione o fornecedor que receberá a solicitação.',
            'itens.required' => 'Adicione ao menos um item à solicitação.',
            'itens.*.produto_id.required' => 'Selecione o produto do item.',
            'itens.*.quantidade.required' => 'Informe a quantidade do item.',
        ];
    }
}
