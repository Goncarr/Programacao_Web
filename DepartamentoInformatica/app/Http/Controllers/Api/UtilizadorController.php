<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UtilizadorController extends Controller
{
    private const ROLES = ['Utilizador', 'Gestor', 'Administrador'];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return User::all();
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $utilizador = User::find($id);

        if (!$utilizador) {
            return response()->json(['message' => 'Utilizador não encontrado'], 404);
        }

        return response()->json($utilizador);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'telefone' => 'nullable|string|max:30',
            // Optional: the database defaults to 'Utilizador'
            'role' => ['sometimes', Rule::in(self::ROLES)],
        ]);

        $utilizador = User::create($validated);

        return response()->json($utilizador->fresh(), 201);
    }

    /**
     * Update the specified resource in storage.
     * Only the fields sent are changed; the user's own email is
     * ignored by the unique rule.
     */
    public function update(Request $request, $id)
    {
        $utilizador = User::find($id);

        if (!$utilizador) {
            return response()->json(['message' => 'Utilizador não encontrado'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => [
                'sometimes', 'required', 'string', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($utilizador->id_utilizador, 'id_utilizador'),
            ],
            'password' => 'sometimes|nullable|string|min:8',
            'telefone' => 'sometimes|nullable|string|max:30',
            'role' => ['sometimes', 'required', Rule::in(self::ROLES)],
        ]);

        if ($utilizador->id_utilizador === $request->user()->id_utilizador
            && isset($validated['role']) && $validated['role'] !== 'Administrador') {
            return response()->json(['message' => 'Não pode retirar a si próprio o papel de Administrador.'], 422);
        }

        // Empty password: keep the current one
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $utilizador->update($validated);

        return response()->json($utilizador->fresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $utilizador = User::find($id);

        if (!$utilizador) {
            return response()->json(['message' => 'Utilizador não encontrado'], 404);
        }

        if ($utilizador->id_utilizador === auth()->id()) {
            return response()->json(['message' => 'Não pode apagar a sua própria conta.'], 422);
        }

        $utilizador->delete();

        return response()->json(null, 204);
    }
}
