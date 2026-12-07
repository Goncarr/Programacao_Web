<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEquipamentoRequest;
use App\Http\Requests\UpdateEquipamentoRequest;
use App\Http\Resources\EquipamentoResource;
use App\Models\Equipamento;
use Illuminate\Http\Request;

class EquipamentoController extends Controller
{
    public function index(Request $request)
    {
        $pesquisa = $request->query('q');
        $idCategoria = $request->query('categoria');
        $estado = $request->query('estado');

        $equipamentos = Equipamento::with('categoria')
            ->when($pesquisa, function ($query, $pesquisa) {
                $query->where(function ($q) use ($pesquisa) {
                    $q->where('nome', 'like', "%{$pesquisa}%")
                        ->orWhere('codigo', 'like', "%{$pesquisa}%")
                        ->orWhere('localizacao', 'like', "%{$pesquisa}%");
                });
            })
            ->when($idCategoria, fn ($query, $id) => $query->where('id_categoria', $id))
            ->when($estado, fn ($query, $valor) => $query->where('estado', $valor))
            ->orderBy('nome')
            ->get();

        return EquipamentoResource::collection($equipamentos);
    }

    public function store(StoreEquipamentoRequest $request)
    {
        $equipamento = Equipamento::create($request->validated());

        return new EquipamentoResource($equipamento->load('categoria')); // 201
    }

    public function show(Equipamento $equipamento)
    {
        return new EquipamentoResource($equipamento->load('categoria'));
    }

    public function update(UpdateEquipamentoRequest $request, Equipamento $equipamento)
    {
        $equipamento->update($request->validated());

        return new EquipamentoResource($equipamento->load('categoria'));
    }

    public function destroy(Equipamento $equipamento)
    {
        if ($equipamento->reservas()->exists()) {
            return response()->json([
                'message' => 'O equipamento tem reservas associadas e não pode ser eliminado.',
            ], 409);
        }

        $equipamento->delete();

        return response()->noContent(); // 204
    }
}
