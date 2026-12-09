<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UtilizadorController extends Controller
{
    public function index()
    {

        return view('utilizadores.index', ['utilizadores' => User::all()]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $utilizador = User::findorfail($id);

        return view('utilizadores.show', ['utilizador' => $utilizador]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('utilizadores.create', ['utilizador' => new User()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $utilizador = User::create($this->validar($request));

        return redirect()->route('utilizadores.show', $utilizador)
            ->with('success', 'Utilizador criado com sucesso!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $utilizador = User::findOrFail($id);

        return view('utilizadores.edit', ['utilizador' => $utilizador]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $utilizador = User::findOrFail($id);

        $dados = $this->validar($request, $utilizador);

        // An administrator cannot remove their own admin role (avoids locking everyone out)
        if ($utilizador->id_utilizador === $request->user()->id_utilizador
            && $dados['role'] !== 'Administrador') {
            return back()->withInput()
                ->withErrors(['role' => 'Não pode retirar a si próprio o papel de Administrador.']);
        }

        if (empty($dados['password'])) {
            unset($dados['password']);
        }

        $utilizador->update($dados);

        return redirect()->route('utilizadores.show', $utilizador)
            ->with('success', 'Utilizador atualizado com sucesso!');
    }

    /**
     * Validation rules shared by store and update.
     * When $utilizador is given (update), its own email is ignored by the
     * unique rule and the password becomes optional.
     */
    private function validar(Request $request, ?User $utilizador = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('users', 'email')->ignore($utilizador?->id_utilizador, 'id_utilizador'),
            ],
            'password' => [$utilizador ? 'nullable' : 'required', 'string', 'min:8'],
            'telefone' => 'nullable|string|max:30',
            'role' => ['required', Rule::in(['Utilizador', 'Gestor', 'Administrador'])],
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $utilizador = User::findOrFail($id);

        if ($utilizador->id_utilizador === auth()->id()) {
            return redirect()->route('utilizadores.show', $id)
                ->with('error', 'Não pode apagar a sua própria conta aqui.');
        }

        $utilizador->delete();

        return redirect()->route('utilizadores.index')
            ->with('success', 'Utilizador eliminado com sucesso!');
    }
}
