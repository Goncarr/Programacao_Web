<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEquipamentoRequest;
use App\Http\Requests\UpdateEquipamentoRequest;
use App\Models\Categoria;
use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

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

        $categorias = Categoria::orderBy('nome')->get();
        $estados = Equipamento::ESTADOS;

        return view('equipamentos.index', compact(
            'equipamentos', 'categorias', 'estados', 'pesquisa', 'idCategoria', 'estado'
        ));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nome')->get();
        $estados = Equipamento::ESTADOS;

        return view('equipamentos.create', compact('categorias', 'estados'));
    }

    public function store(StoreEquipamentoRequest $request)
    {
        Equipamento::create($request->validated());

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento criado com sucesso.');
    }

    public function show(Equipamento $equipamento)
    {
        $equipamento->load('categoria');

        return view('equipamentos.show', compact('equipamento'));
    }

    public function edit(Equipamento $equipamento)
    {
        $categorias = Categoria::orderBy('nome')->get();
        $estados = Equipamento::ESTADOS;

        return view('equipamentos.edit', compact('equipamento', 'categorias', 'estados'));
    }

    public function update(UpdateEquipamentoRequest $request, Equipamento $equipamento)
    {
        $equipamento->update($request->validated());

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento atualizado com sucesso.');
    }

    public function destroy(Equipamento $equipamento)
    {
        Gate::authorize('administrar');

        $equipamento->delete();

        return redirect()->route('equipamentos.index')
            ->with('success', 'Equipamento eliminado com sucesso.');
    }
}
