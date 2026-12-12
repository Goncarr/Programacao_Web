<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => [
                'required', 'string', 'max:255',
                Rule::unique('categorias', 'nome')
                    ->ignore($this->route('categoria')->getKey(), 'id_categoria'),
            ],
            'descricao' => ['required', 'string', 'max:255'],
        ];
    }
}
