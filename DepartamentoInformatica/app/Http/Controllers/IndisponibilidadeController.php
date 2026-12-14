<?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use App\Models\Indisponibilidade;
use Illuminate\Http\Request;

class IndisponibilidadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $indisponibilidades = Indisponibilidade::with('equipamento')->orderByDesc('data_inicio')->get();

        return view('indisponibilidades.index', compact('indisponibilidades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('indisponibilidades.create', [
            'indisponibilidade' => new Indisponibilidade(),
            'equipamentos' => Equipamento::orderBy('nome')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Indisponibilidade::create($this->validar($request));

        return redirect()->route('indisponibilidades.index')->with('success', 'Indisponibilidade criada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $indisponibilidade = Indisponibilidade::with('equipamento')->findOrFail($id);

        return view('indisponibilidades.show', compact('indisponibilidade'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $indisponibilidade = Indisponibilidade::findOrFail($id);
        $equipamentos = Equipamento::orderBy('nome')->get();

        return view('indisponibilidades.edit', compact('indisponibilidade', 'equipamentos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $indisponibilidade = Indisponibilidade::findOrFail($id);
        $indisponibilidade->update($this->validar($request));

        return redirect()->route('indisponibilidades.show', $indisponibilidade->id_indisponibilidade)
            ->with('success', 'Indisponibilidade atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $indisponibilidade = Indisponibilidade::findOrFail($id);

        $indisponibilidade->delete();

        return redirect()->route('indisponibilidades.index')->with('success', 'Indisponibilidade eliminada com sucesso.');
    }

    public function validar(Request $request){

        return $request->validate([
            'data_inicio'    => 'required|date',
            'data_fim'       => 'required|date|after_or_equal:data_inicio',
            'motivo'         => 'required|string|max:255',
            'id_equipamento' => 'required|integer|exists:equipamentos,id_equipamento',
        ], [
            'id_equipamento.required' => 'Escolha o equipamento.',
            'data_inicio.required'    => 'Indique a data de início.',
            'data_fim.required'       => 'Indique a data de fim.',
            'data_fim.after_or_equal' => 'A data de fim tem de ser igual ou posterior à data de início.',
            'motivo.required'         => 'Indique o motivo da indisponibilidade.',
        ]);

    }
}
