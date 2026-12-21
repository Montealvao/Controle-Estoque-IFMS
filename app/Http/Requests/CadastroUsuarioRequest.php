<?php

namespace App\Http\Requests;

use App\Enums\EPapel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CadastroUsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => [
                'required',
                'string',
                'max:255',
            ],

            'documento' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:usuarios,email',
            ],

            'senha' => [
                'required',
                'string',
                'min:5',
            ],

            'endereco' => [
                'required',
                'string',
                'max:255',
            ],

            'telefone' => [
                'required',
                'string',
                'max:20',
            ],

            'papel_id' => [
                'required',
                'integer',
                Rule::exists('papel', 'id')->whereIn('nome', EPapel::valoresPublicos()),
            ],
        ];
    }
}
