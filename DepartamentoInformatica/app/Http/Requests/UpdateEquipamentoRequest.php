<?php

namespace App\Http\Requests;

use App\Models\Equipamento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEquipamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo' => [
                'required', 'string', 'max:255',
                Rule::unique('equipamentos', 'codigo')
                    ->ignore($this->route('equipamento')->id_equipamento, 'id_equipamento'),
            ],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string'],
            'estado' => ['required', Rule::in(Equipamento::ESTADOS)],
            'localizacao' => ['required', 'string', 'max:255'],
            'id_categoria' => ['required', 'exists:categorias,id_categoria'],
        ];
    }
}
