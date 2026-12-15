<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipamentoController extends Controller
{
    public function index()
    {
        return Equipamento::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => ['required', 'string', 'max:255', 'unique:equipamentos,codigo'],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string'],
            'estado' => ['required', Rule::in(Equipamento::ESTADOS)],
            'localizacao' => ['required', 'string', 'max:255'],
            'id_categoria' => ['required', 'exists:categorias,id_categoria'],
        ]);

        $equipamento = new Equipamento();
        $equipamento->codigo = $request->codigo;
        $equipamento->nome = $request->nome;
        $equipamento->descricao = $request->descricao;
        $equipamento->estado = $request->estado;
        $equipamento->localizacao = $request->localizacao;
        $equipamento->id_categoria = $request->id_categoria;
        $equipamento->save();

        return response()->json($equipamento, 201);
    }

    public function show($id)
    {
        $equipamento = Equipamento::find($id);

        if (!$equipamento) {
            return response()->json(['message' => 'Equipamento não encontrado'], 404);
        }

        return response()->json($equipamento);
    }

    public function update(Request $request, $id)
    {
        $equipamento = Equipamento::find($id);

        if (!$equipamento) {
            return response()->json(['message' => 'Equipamento não encontrado'], 404);
        }

        $request->validate([
            'codigo' => [
                'required', 'string', 'max:255',
                Rule::unique('equipamentos', 'codigo')->ignore($equipamento->id_equipamento, 'id_equipamento'),
            ],
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string'],
            'estado' => ['required', Rule::in(Equipamento::ESTADOS)],
            'localizacao' => ['required', 'string', 'max:255'],
            'id_categoria' => ['required', 'exists:categorias,id_categoria'],
        ]);

        $equipamento->codigo = $request->codigo;
        $equipamento->nome = $request->nome;
        $equipamento->descricao = $request->descricao;
        $equipamento->estado = $request->estado;
        $equipamento->localizacao = $request->localizacao;
        $equipamento->id_categoria = $request->id_categoria;
        $equipamento->save();

        return response()->json($equipamento);
    }

    public function destroy($id)
    {
        $equipamento = Equipamento::find($id);

        if (!$equipamento) {
            return response()->json(['message' => 'Equipamento não encontrado'], 404);
        }

        // Como nas categorias: não se apaga um equipamento com reservas
        // (a base de dados tirava-o dessas reservas sem avisar)
        if ($equipamento->reservas()->exists()) {
            return response()->json([
                'message' => 'O equipamento tem reservas associadas e não pode ser eliminado.',
            ], 409);
        }

        $equipamento->delete();

        return response()->json(null, 204);
    }
}
