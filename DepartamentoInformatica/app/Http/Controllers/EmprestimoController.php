<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use Illuminate\Http\Request;

/**
 * Empréstimos (só Gestor ou Administrador, ver routes/web.php).
 * Um empréstimo regista quando o equipamento foi levantado e devolvido.
 */
class EmprestimoController extends Controller
{
    public function index()
    {
        $emprestimos = Emprestimo::with('reserva')->orderByDesc('id_emprestimo')->get();

        return view('emprestimos.index', compact('emprestimos'));
    }

    public function create()
    {
        return view('emprestimos.create', ['emprestimo' => new Emprestimo()]);
    }

    public function store(Request $request)
    {
        Emprestimo::create($this->validar($request));

        return redirect()->route('emprestimos.index')->with('success', 'Empréstimo criado com sucesso.');
    }

    public function show($id)
    {
        $emprestimo = Emprestimo::with('reserva')->findOrFail($id);

        return view('emprestimos.show', compact('emprestimo'));
    }

    public function edit($id)
    {
        $emprestimo = Emprestimo::findOrFail($id);

        return view('emprestimos.edit', compact('emprestimo'));
    }

    public function update(Request $request, $id)
    {
        $emprestimo = Emprestimo::findOrFail($id);
        $emprestimo->update($this->validar($request));

        return redirect()->route('emprestimos.show', $emprestimo->id_emprestimo)
            ->with('success', 'Empréstimo atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $emprestimo = Emprestimo::with('reserva')->findOrFail($id);

        // Não se apaga um empréstimo que ainda está ligado a uma reserva
        if ($emprestimo->reserva) {
            return redirect()->route('emprestimos.show', $emprestimo->id_emprestimo)
                ->with('error', 'Este empréstimo está associado à reserva #' . $emprestimo->reserva->id_reserva . '. Apague primeiro a reserva.');
        }

        $emprestimo->delete();

        return redirect()->route('emprestimos.index')->with('success', 'Empréstimo eliminado com sucesso.');
    }

    /** As mesmas regras da API: a devolução não pode ser antes do levantamento */
    private function validar(Request $request): array
    {
        return $request->validate([
            'data_levantamento' => 'nullable|date|required_with:data_devolucao',
            'data_devolucao'    => 'nullable|date|after_or_equal:data_levantamento',
        ], [
            'data_levantamento.required_with' => 'Indique a data de levantamento antes da data de devolução.',
            'data_devolucao.after_or_equal'   => 'A data de devolução tem de ser igual ou posterior à de levantamento.',
        ]);
    }
}
