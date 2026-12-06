<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UtilizadorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return User::all();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function show($id)
    {
        $utilizador = User::find($id);

        if (!$utilizador) {
            return response()->json(['message' => 'Utilizador não encontrado'],404);
        }

        return  response()->json($utilizador);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users|max:255',
            'password'=> 'required|string|min:8',
            'telefone' => 'string|nullable|max:30'
        ]);

        $utilizador = User::create($validated);
        return response()->json($utilizador,201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $utilizador = User::find($id);

        if (!$utilizador) {
            return response()->json(['message' => 'Utilizador não encontrado'],404);
        }

        $utilizador->update($request->all());
        return  response()->json(null,204);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $utilizdador = User::find($id);

        if (!$utilizdador) {
            return response()->json(['message' => 'Utilizador não encontrado'],404);
        }

        $utilizdador->delete();
        return  response()->json(null,204);
    }
}
