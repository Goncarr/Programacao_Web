<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('equipamentos')->orderBy('nome')->get();

        return view('categorias.index', ['categorias' => $categorias]);
    }

    public function create()
    {
        return view('categorias.create');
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

        return redirect('/categorias')->with('success', 'Categoria criada com sucesso.');
    }

    public function edit($id)
    {
        $categoria = Categoria::findOrFail($id);

        return view('categorias.edit', ['categoria' => $categoria]);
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

        return redirect('/categorias')->with('success', 'Categoria atualizada com sucesso.');
    }

    public function destroy($id)
    {
        $categoria = Categoria::findOrFail($id);

        if ($categoria->equipamentos()->exists()) {
            return redirect('/categorias')
                ->with('error', 'Não é possível eliminar: a categoria tem equipamentos associados.');
        }

        $categoria->delete();

        return redirect('/categorias')->with('success', 'Categoria eliminada com sucesso.');
    }
}
