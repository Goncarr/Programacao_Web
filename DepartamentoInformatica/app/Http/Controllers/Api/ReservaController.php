<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use Illuminate\Http\Request;
class ReservaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Reserva::with(['utilizador', 'emprestimo'])->get();

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dados = $request->validate($this->regras());
        $reserva = Reserva::create($dados);

        return response()->json($reserva, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Reserva $reserva)
    {
        return $reserva->load(['utilizador', 'emprestimo']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reserva $reserva)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reserva $reserva)
    {
        $dados = $request->validate($this->regras(parcial: true));
        $reserva->update($dados);

        return $reserva;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reserva $reserva)
    {
        $reserva->delete();

        return response()->noContent();
    }
    private  function regras($parcial = false):array{
        $req = $parcial ? "sometimes":"required";
        return [
            'data_inicio'   => [$req, 'date'],
            'data_fim'      => [$req, 'date', 'after_or_equal:data_inicio'],
            'user_id'       => [$req, 'exists:users,id_utilizador'],
            'id_emprestimo' => [$req, 'exists:emprestimos,id_emprestimo'],
        ];
    }
}
