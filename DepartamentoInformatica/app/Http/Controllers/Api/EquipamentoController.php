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
        return Equipamento::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $equipamento = Equipamento::findOrFail($id);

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

        return $equipamento;
    }

    public function destroy($id)
    {
        Equipamento::findOrFail($id)->delete();

        return response()->json(null, 204);
    }
}
