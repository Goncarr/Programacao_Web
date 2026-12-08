<?php

namespace App\Http\Controllers;

use App\Models\Emprestimo;
use App\Models\Equipamento;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ReservaController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with(['utilizador', 'emprestimo', 'equipamentos'])
            ->orderBy('data_inicio')
            ->get();

        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {
        return view('reservas.create', $this->dadosFormulario(new Reserva()));
    }

    public function store(Request $request)
    {
        $dados = $request->validate($this->regras());
        $this->verificarDisponibilidade($dados);

        $reserva = Reserva::create($dados);
        $reserva->equipamentos()->sync($dados['equipamentos']);

        return redirect()->route('reservas.index')->with('sucesso', 'Reserva criada.');
    }

    public function edit(Reserva $reserva)
    {
        return view('reservas.edit', $this->dadosFormulario($reserva));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $dados = $request->validate($this->regras());
        $this->verificarDisponibilidade($dados, $reserva);

        $reserva->update($dados);
        $reserva->equipamentos()->sync($dados['equipamentos']);

        return redirect()->route('reservas.index')->with('sucesso', 'Reserva atualizada.');
    }

    public function destroy(Reserva $reserva)
    {
        $reserva->equipamentos()->detach();
        $reserva->delete();

        return redirect()->route('reservas.index')->with('sucesso', 'Reserva apagada.');
    }

    /**
     * Impede que um equipamento tenha duas reservas com datas sobrepostas.
     * No editar, ignora a própria reserva que está a ser alterada.
     */
    private function verificarDisponibilidade(array $dados, ?Reserva $atual = null): void
    {
        $ids = $dados['equipamentos'];

        $reservasEmConflito = Reserva::query()
            ->where('data_inicio', '<=', $dados['data_fim'])
            ->where('data_fim', '>=', $dados['data_inicio'])
            ->when($atual, fn ($q) => $q->where('id_reserva', '!=', $atual->id_reserva))
            ->whereHas('equipamentos', fn ($q) => $q->whereIn('equipamentos.id_equipamento', $ids))
            ->with(['equipamentos' => fn ($q) => $q->whereIn('equipamentos.id_equipamento', $ids)])
            ->get();

        if ($reservasEmConflito->isEmpty()) {
            return;
        }

        $mensagens = $reservasEmConflito->flatMap(function ($r) {
            return $r->equipamentos->map(fn ($eq) =>
            "{$eq->nome} já está reservado de {$r->data_inicio->format('d/m/Y')} a {$r->data_fim->format('d/m/Y')}."
            );
        })->unique()->values()->all();

        throw ValidationException::withMessages(['equipamentos' => $mensagens]);
    }

    private function dadosFormulario(Reserva $reserva): array
    {
        return [
            'reserva'      => $reserva,
            'utilizadores' => User::all(),
            'emprestimos'  => Emprestimo::all(),
            'equipamentos' => Equipamento::all(),
        ];
    }

    private function regras(): array
    {
        return [
            'data_inicio'    => ['required', 'date'],
            'data_fim'       => ['required', 'date', 'after_or_equal:data_inicio'],
            'user_id'        => ['required', 'exists:users,id_utilizador'],
            'id_emprestimo'  => ['required', 'exists:emprestimos,id_emprestimo'],
            'equipamentos'   => ['required', 'array', 'min:1'],
            'equipamentos.*' => ['exists:equipamentos,id_equipamento'],
        ];
    }
}
