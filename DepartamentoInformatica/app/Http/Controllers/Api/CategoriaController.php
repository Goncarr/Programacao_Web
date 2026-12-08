<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index()
    {
        return Categoria::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:255', 'unique:categorias,nome'],
            'descricao' => ['required', 'string', 'max:255'],
        ]);

        $categoria = new Categoria();
        $categoria->nome = $request->nome;
        $categoria->descricao = $request->descricao;
        $categoria->save();

        return response()->json($categoria, 201);
    }

    public function show($id)
    {
        return Categoria::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $categoria = Categoria::findOrFail($id);

        $request->validate([
            'nome' => [
                'required', 'string', 'max:255',
                Rule::unique('categorias', 'nome')->ignore($categoria->id_categoria, 'id_categoria'),
            ],
            'descricao' => ['required', 'string', 'max:255'],
        ]);

        $categoria->nome = $request->nome;
        $categoria->descricao = $request->descricao;
        $categoria->save();

        return $categoria;
    }

    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);

        if ($categoria->equipamentos()->exists()) {
            return response()->json([
                'message' => 'Não é possível eliminar: a categoria tem equipamentos associados.',
            ], 409);
        }

        $categoria->delete();

        return response()->json(null, 204);
    }
}
