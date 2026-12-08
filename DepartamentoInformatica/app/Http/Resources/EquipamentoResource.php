<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EquipamentoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id_equipamento,
            'codigo' => $this->codigo,
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'estado' => $this->estado,
            'localizacao' => $this->localizacao,
            'id_categoria' => $this->id_categoria,
            'categoria' => new CategoriaResource($this->whenLoaded('categoria')),
        ];
    }
}
