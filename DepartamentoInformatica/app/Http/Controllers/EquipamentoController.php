<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEquipamentoRequest;
use App\Http\Requests\UpdateEquipamentoRequest;
use App\Models\Categoria;
use App\Models\Equipamento;
use Illuminate\Support\Facades\Gate;

class EquipamentoController extends Controller
{
    public function index()
    {
        $equipamentos = Equipamento::with('categoria')->orderBy('nome')->get();

        return view('equipamentos.index', compact('equipamentos'));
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
