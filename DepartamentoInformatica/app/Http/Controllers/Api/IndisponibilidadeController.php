<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Indisponibilidade;
use Illuminate\Http\Request;

class IndisponibilidadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Indisponibilidade::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $indisponibilidade = Indisponibilidade::create($this->validar($request));

        return response()->json($indisponibilidade, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $indisponibilidade = Indisponibilidade::find($id);

        if (!$indisponibilidade) {
            return response()->json(['message' => 'Indisponibilidade não encontrada'], 404);
        }

        return response()->json($indisponibilidade);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $indisponibilidade = Indisponibilidade::find($id);

        if (!$indisponibilidade) {
            return response()->json(['message' => 'Indisponibilidade não encontrada'], 404);
        }

        $indisponibilidade->update($this->validar($request));

        return response()->json($indisponibilidade);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $indisponibilidade = Indisponibilidade::find($id);

        if (!$indisponibilidade) {
            return response()->json(['message' => 'Indisponibilidade não encontrada'], 404);
        }

        $indisponibilidade->delete();

        return response()->json(null, 204);
    }

    /** As mesmas regras da web (datas no formato Y-m-d, como nas outras APIs) */
    private function validar(Request $request): array
    {
        return $request->validate([
            'data_inicio'    => 'required|date',
            'data_fim'       => 'required|date|after_or_equal:data_inicio',
            'motivo'         => 'required|string|max:255',
            'id_equipamento' => 'required|integer|exists:equipamentos,id_equipamento',
        ]);
    }
}
