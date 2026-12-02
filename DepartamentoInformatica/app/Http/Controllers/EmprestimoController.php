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
        return Emprestimo::all();
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $emprestimo = Emprestimo::find($id);

        if (!$emprestimo) {
            return response()->json(['message' => 'Emprestimo não encontrado'],404);
        }

        return  response()->json($emprestimo);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'data_levantamento' => 'nullable|date|required_with:data_devolucao',
            'data_devolucao'    => 'nullable|date|after_or_equal:data_levantamento',
        ]);

        $emprestimo = Emprestimo::create($validated);
        return response()->json($emprestimo,201);
    }

    public  function update(Request $request,$id){
        $emprestimo = Emprestimo::find($id);

        if (!$emprestimo) {
            return response()->json(['message' => 'Emprestimo não encontrado'],404);
        }

        $emprestimo->update($request->all());
        return  response()->json(null,204);
    }

    public function destroy($id)
    {
        $emprestimo = Emprestimo::find($id);

        if (!$emprestimo) {
            return response()->json(['message' => 'Emprestimo não encontrado'],404);
        }

        $emprestimo->delete();
        return  response()->json(null,204);
    }

    /**
     * Update the specified resource in storage.
     */
    public function registarLevantamento(Request $request, Emprestimo $emprestimo)
    {
            if (!$emprestimo->data_levantamento) {
                return back()->withErrors(['levantamenteo' => 'Já houve um levantamento']);

        }

        $emprestimo->update(['data_levantamento' => today()]);
            return back()->with('sucess','levantamento registado com sucesso');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function registarDevolucao(Emprestimo $emprestimo)
    {
        if (!$emprestimo->data_devolucao) {
            return back()->withErrors(['levantamenteo' => 'Já houve um levantamento']);

        }

        if ($emprestimo->data_devolucao) {
            return back()->withErrors(['devolucao' => 'Já foi devolvido.']);
        }

        $emprestimo->update(['data_devolucao' => today()]);
        return back()->with('sucess','levantamento registado com sucesso');
    }
}
