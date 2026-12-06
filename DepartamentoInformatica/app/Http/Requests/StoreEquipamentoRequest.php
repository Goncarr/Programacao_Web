<?php

namespace App\Http\Requests;

use App\Models\Equipamento;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEquipamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo' => ['required', 'string', 'max:255', 'unique:equipamentos,codigo'],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string'],
            'estado' => ['required', Rule::in(Equipamento::ESTADOS)],
            'localizacao' => ['required', 'string', 'max:255'],
            'id_categoria' => ['required', 'exists:categorias,id_categoria'],
        ];
    }
}
