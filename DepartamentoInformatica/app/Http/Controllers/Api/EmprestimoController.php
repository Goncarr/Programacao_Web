<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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

        $validated = $request->validate([
            'data_levantamento' => 'nullable|date|required_with:data_devolucao',
            'data_devolucao'    => 'nullable|date|after_or_equal:data_levantamento',
        ]);

        $emprestimo->update($validated);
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

}
