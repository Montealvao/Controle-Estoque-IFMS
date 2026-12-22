<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContaReceberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'documento' => ['required', 'string', 'max:255'],
            'cliente_id' => ['required', 'exists:usuarios,id'],
            'venda_id' => ['nullable', 'exists:vendas,id'],
            'data_vencimento' => ['required', 'date'],
            'valor' => ['required', 'numeric', 'min:0.01'],
        ];
    }
}
