<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use Illuminate\Http\Request;

class EmprestimoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        return view('emprestimos.index', ['emprestimos' => Emprestimo::all()]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $emprestimo = Emprestimo::with('reserva')->findOrFail($id);

        return view('emprestimos.show', ['emprestimo' => $emprestimo]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('emprestimos.create', ['emprestimo' => new Emprestimo()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $emprestimo = Emprestimo::create($this->validar($request));

        return redirect()->route('emprestimos.show', $emprestimo)
            ->with('success', 'Empréstimo criado com sucesso!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $emprestimo = Emprestimo::findOrFail($id);

        return view('emprestimos.edit', ['emprestimo' => $emprestimo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $emprestimo = Emprestimo::findOrFail($id);

        $emprestimo->update($this->validar($request));

        return redirect()->route('emprestimos.show', $emprestimo)
            ->with('success', 'Empréstimo atualizado com sucesso!');
    }

    /**
     * Validation rules shared by store and update.
     */
    private function validar(Request $request): array
    {
        return $request->validate([
            'data_levantamento' => 'nullable|date',
            'data_devolucao' => 'nullable|date|after_or_equal:data_levantamento',
        ], [
            'data_devolucao.after_or_equal' => 'A data de devolução não pode ser anterior à data de levantamento.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $emprestimo = Emprestimo::findOrFail($id);

        $emprestimo->delete();

        return redirect()->route('emprestimos.index')
            ->with('success', 'Empréstimo eliminado com sucesso!');
    }
}
