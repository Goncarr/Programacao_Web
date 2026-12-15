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
            return response()->json(['message' => 'Empréstimo não encontrado'], 404);
        }

        return response()->json($emprestimo);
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
        return response()->json($emprestimo, 201);
    }

    public function update(Request $request, $id)
    {
        $emprestimo = Emprestimo::find($id);

        if (!$emprestimo) {
            return response()->json(['message' => 'Empréstimo não encontrado'], 404);
        }

        $validated = $request->validate([
            'data_levantamento' => 'nullable|date|required_with:data_devolucao',
            'data_devolucao'    => 'nullable|date|after_or_equal:data_levantamento',
        ]);

        $emprestimo->update($validated);

        return response()->json($emprestimo);
    }

    public function destroy($id)
    {
        $emprestimo = Emprestimo::with('reserva')->find($id);

        if (!$emprestimo) {
            return response()->json(['message' => 'Empréstimo não encontrado'], 404);
        }

        // Igual à web: não se apaga um empréstimo ligado a uma reserva
        // (a base de dados apagaria a reserva em cascata)
        if ($emprestimo->reserva) {
            return response()->json([
                'message' => 'Este empréstimo está associado à reserva #' . $emprestimo->reserva->id_reserva . '. Apague primeiro a reserva.',
            ], 409);
        }

        $emprestimo->delete();
        return response()->json(null, 204);
    }

}
