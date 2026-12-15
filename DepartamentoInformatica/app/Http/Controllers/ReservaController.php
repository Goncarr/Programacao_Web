<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Models\Emprestimo;
use App\Models\Equipamento;
use App\Models\Indisponibilidade;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // O gestor vê todas as reservas; o utilizador normal só vê as suas
        $reservas = Reserva::with(['utilizador', 'emprestimo', 'equipamentos'])
            ->when(! $user->eGestor(), fn ($q) => $q->where('user_id', $user->id_utilizador))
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
        $this->forcarDonoSeNaoForGestor($request);
        $dados = $request->validate($this->regras(), $this->mensagens());
        // Utilizador normal: a reserva fica sempre em nome dele
        if (! $request->user()->can('gerir-equipamentos')) {
            $dados['user_id'] = $request->user()->id_utilizador;
        }
        $dados['aprovado'] = false; // começa sempre pendente

        $this->verificarDisponibilidade($dados);

        DB::transaction(function () use ($dados) {
            // Cada reserva tem o seu próprio empréstimo, criado automaticamente
            $emprestimo = Emprestimo::create();
            $dados['id_emprestimo'] = $emprestimo->id_emprestimo;

            $reserva = Reserva::create($dados);
            $reserva->equipamentos()->sync($dados['equipamentos']);
        });

        return redirect()->route('reservas.index')->with('success', 'Reserva criada.');
    }

    public function edit(Reserva $reserva)
    {
        return view('reservas.edit', $this->dadosFormulario($reserva));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $dados = $request->validate($this->regras(criar: false), $this->mensagens());
        $this->verificarDisponibilidade($dados, $reserva);

        DB::transaction(function () use ($dados, $reserva) {
            $reserva->update($dados);
            $reserva->equipamentos()->sync($dados['equipamentos']);
        });

        return redirect()->route('reservas.index')->with('success', 'Reserva atualizada.');
    }

    public function destroy(Reserva $reserva)
    {
        DB::transaction(function () use ($reserva) {
            $emprestimo = $reserva->emprestimo;

            $reserva->equipamentos()->detach();
            $reserva->delete();

            // O empréstimo pertencia só a esta reserva, por isso também é apagado
            $emprestimo?->delete();
        });

        return redirect()->route('reservas.index')->with('success', 'Reserva apagada.');
    }

    /**
     * Verifica se os equipamentos escolhidos estão livres nas datas pedidas:
     *  1. não podem ter outra reserva com datas sobrepostas;
     *  2. não podem estar indisponíveis (reparação, manutenção, etc.) nessas datas.
     * No editar, ignora a própria reserva que está a ser alterada.
     */
    private function verificarDisponibilidade(array $dados, ?Reserva $atual = null): void
    {
        $ids = $dados['equipamentos'];
        $mensagens = [];

        // 1. Outras reservas com datas sobrepostas
        $reservasEmConflito = Reserva::query()
            ->where('data_inicio', '<=', $dados['data_fim'])
            ->where('data_fim', '>=', $dados['data_inicio'])
            ->when($atual, fn ($q) => $q->where('id_reserva', '!=', $atual->id_reserva))
            ->whereHas('equipamentos', fn ($q) => $q->whereIn('equipamentos.id_equipamento', $ids))
            ->with(['equipamentos' => fn ($q) => $q->whereIn('equipamentos.id_equipamento', $ids)])
            ->get();

        foreach ($reservasEmConflito as $r) {
            foreach ($r->equipamentos as $eq) {
                $mensagens[] = "{$eq->nome} já está reservado de {$r->data_inicio->format('d/m/Y')} a {$r->data_fim->format('d/m/Y')}.";
            }
        }

        // 2. Indisponibilidades com datas sobrepostas
        $indisponibilidades = Indisponibilidade::with('equipamento')
            ->whereIn('id_equipamento', $ids)
            ->where('data_inicio', '<=', $dados['data_fim'])
            ->where('data_fim', '>=', $dados['data_inicio'])
            ->get();

        foreach ($indisponibilidades as $i) {
            $mensagens[] = "{$i->equipamento->nome} está indisponível de {$i->data_inicio->format('d/m/Y')} a {$i->data_fim->format('d/m/Y')} ({$i->motivo}).";
        }

        if (! empty($mensagens)) {
            throw ValidationException::withMessages(['equipamentos' => array_values(array_unique($mensagens))]);
        }
    }

    /**
     * Um utilizador normal só pode fazer reservas em seu nome.
     * Mesmo que alguém altere o formulário no browser e envie outro user_id,
     * aqui é substituído pelo id de quem tem a sessão iniciada.
     */
    private function forcarDonoSeNaoForGestor(Request $request): void
    {
        $user = $request->user();

        if (! $user->eGestor()) {
            $request->merge(['user_id' => $user->id_utilizador]);
        }
    }

    private function dadosFormulario(Reserva $reserva): array
    {
        $user = auth()->user();

        return [
            'reserva'      => $reserva,
            // Só o gestor escolhe o utilizador; para os outros a lista vem vazia
            'utilizadores' => $user->eGestor() ? User::orderBy('name')->get() : collect(),
            'equipamentos' => Equipamento::all(),
        ];
    }

    /**
     * Ao criar, a reserva não pode começar no passado.
     * Ao editar, pode: a reserva pode já ter começado (ex.: só mudar a data de fim).
     */
    private function regras(bool $criar = true): array
    {
        return [
            'data_inicio'    => $criar ? ['required', 'date', 'after_or_equal:today'] : ['required', 'date'],
            'data_fim'       => ['required', 'date', 'after_or_equal:data_inicio'],
            'user_id'        => ['required', 'exists:users,id_utilizador'],
            'equipamentos'   => ['required', 'array', 'min:1'],
            'equipamentos.*' => ['exists:equipamentos,id_equipamento'],
        ];
    }

    private function mensagens(): array
    {
        return [
            'data_inicio.after_or_equal' => 'A reserva não pode começar numa data passada.',
            'data_fim.after_or_equal'    => 'A data de fim tem de ser igual ou posterior à data de início.',
        ];
    }

    public function aprovar(Reserva $reserva)
    {
        $reserva->update(['aprovado' => true]);

        return redirect()->route('reservas.index')->with('success', 'Reserva aprovada.');
    }
}
