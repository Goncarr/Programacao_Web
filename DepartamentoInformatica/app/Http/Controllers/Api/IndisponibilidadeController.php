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
        $request->validate([
            'data_inicio' => 'required|date_format:d-m-Y',
            'data_fim' => 'required|date_format:d-m-Y|after_or_equal:data_inicio',
            'motivo' => 'string|required',
            'id_equipamento' => 'required|exists:equipamentos,id_equipamento',
        ]);

        $indisponibilidade = new Indisponibilidade();
        $indisponibilidade->data_inicio = $request->data_inicio;
        $indisponibilidade->data_fim = $request->data_fim;
        $indisponibilidade->motivo = $request->motivo;
        $indisponibilidade->id_equipamento = $request->id_equipamento;
        $indisponibilidade->save();

        return response()->json($indisponibilidade, 201);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $indisponibilidate = Indisponibilidade::findOrFail($id);

        return  response()->json($indisponibilidate);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $indisponibilidade = Indisponibilidade::findOrFail($id);

        $request->validate([
            'data_inicio' => 'required|date_format:d-m-Y',
            'data_fim' => 'required|date_format:d-m-Y|after_or_equal:data_inicio',
            'motivo' => 'string|required',
            'id_equipamento' => 'required|exists:equipamentos,id_equipamento',
        ]);

        $indisponibilidade->data_inicio = $request->data_inicio;
        $indisponibilidade->data_fim = $request->data_fim;
        $indisponibilidade->motivo = $request->motivo;
        $indisponibilidade->id_equipamento = $request->id_equipamento;
        $indisponibilidade->save();

        return response()->json($indisponibilidade, 200);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $indisponibilidade = Indisponibilidade::findOrFail($id);

        $indisponibilidade->delete();

        return response()->json(null, 200);
    }
}
