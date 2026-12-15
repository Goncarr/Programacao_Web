<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipamentoController extends Controller
{
    public function index(Request $request)
    {
        // PP-37: pesquisa por nome, código ou localização, e filtros por categoria e estado
        $pesquisa = $request->input('q');
        $idCategoria = $request->input('categoria');
        $estado = $request->input('estado');

        $query = Equipamento::with('categoria');

        if ($pesquisa) {
            $query->where(function ($q) use ($pesquisa) {
                $q->where('nome', 'like', '%' . $pesquisa . '%')
                    ->orWhere('codigo', 'like', '%' . $pesquisa . '%')
                    ->orWhere('localizacao', 'like', '%' . $pesquisa . '%');
            });
        }

        if ($idCategoria) {
            $query->where('id_categoria', $idCategoria);
        }

        if ($estado) {
            $query->where('estado', $estado);
        }

        $equipamentos = $query->orderBy('nome')->get();

        return view('equipamentos.index', [
            'equipamentos' => $equipamentos,
            'categorias' => Categoria::orderBy('nome')->get(),
            'estados' => Equipamento::ESTADOS,
            'pesquisa' => $pesquisa,
            'idCategoria' => $idCategoria,
            'estado' => $estado,
        ]);
    }

    public function create()
    {
        return view('equipamentos.create', [
            'categorias' => Categoria::orderBy('nome')->get(),
            'estados' => Equipamento::ESTADOS,
        ]);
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

        return redirect('/equipamentos')->with('success', 'Equipamento criado com sucesso.');
    }

    public function show($id)
    {
        $equipamento = Equipamento::with('categoria')->findOrFail($id);

        return view('equipamentos.show', ['equipamento' => $equipamento]);
    }

    public function edit($id)
    {
        $equipamento = Equipamento::findOrFail($id);

        return view('equipamentos.edit', [
            'equipamento' => $equipamento,
            'categorias' => Categoria::orderBy('nome')->get(),
            'estados' => Equipamento::ESTADOS,
        ]);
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

        return redirect('/equipamentos')->with('success', 'Equipamento atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $equipamento = Equipamento::findOrFail($id);

        // Como nas categorias: não se apaga um equipamento com reservas
        // (a base de dados tirava-o dessas reservas sem avisar)
        if ($equipamento->reservas()->exists()) {
            return redirect('/equipamentos')
                ->with('error', 'Não é possível eliminar: o equipamento tem reservas associadas.');
        }

        $equipamento->delete();

        return redirect('/equipamentos')->with('success', 'Equipamento eliminado com sucesso.');
    }
}
