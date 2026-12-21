<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class FormaPagamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'descricao' => ['required', 'string', 'max:255'],
            'itens' => ['required', 'array', 'min:1'],
            'itens.*.porcentagem' => ['required', 'integer', 'min:1', 'max:100'],
            'itens.*.dia' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'descricao.required' => 'Informe a descrição da forma de pagamento.',
            'itens.required' => 'Adicione ao menos uma parcela.',
            'itens.*.porcentagem.required' => 'Informe a porcentagem da parcela.',
            'itens.*.dia.required' => 'Informe o dia de vencimento da parcela.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $soma = collect($this->input('itens', []))->sum('porcentagem');
            if ($soma !== 100) {
                $validator->errors()->add('itens', 'A soma das porcentagens deve ser 100% (atual: '.$soma.'%).');
            }
        });
    }
}
