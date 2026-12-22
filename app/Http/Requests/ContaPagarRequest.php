<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContaPagarRequest extends FormRequest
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
            'compra_id' => ['nullable', 'exists:compras,id'],
            'data_vencimento' => ['required', 'date'],
            'valor' => ['required', 'numeric', 'min:0.01'],
        ];
    }
}
