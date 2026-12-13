<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Emprestimo;
use App\Models\Indisponibilidade;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReservaController extends Controller
{
    // GET /api/reservas
    public function index(Request $request)
    {
        $user = $request->user();

        // O gestor vê todas; o utilizador normal só as suas
        $reservas = Reserva::with(['utilizador', 'emprestimo', 'equipamentos'])
            ->when(! $user->can('gerir-equipamentos'), fn ($q) => $q->where('user_id', $user->id_utilizador))
            ->orderBy('data_inicio')
            ->get();

        return response()->json($reservas);
    }

    // GET /api/reservas/{id}
    public function show(Request $request, $id)
    {
        $reserva = Reserva::with(['utilizador', 'emprestimo', 'equipamentos'])->find($id);
        if (!$reserva) {
            return response()->json(['message' => 'Reserva não encontrada'], 404);
        }
        if (! $this->podeMexer($request, $reserva)) {
            return response()->json(['message' => 'Sem permissão'], 403);
        }

        return response()->json($reserva);
    }

    // POST /api/reservas
    public function store(Request $request)
    {
        $this->forcarDonoSeNaoForGestor($request);

        $validator = Validator::make($request->all(), $this->regras(), $this->mensagens());
        if ($validator->fails()) {
            return response()->json(['message' => 'Dados inválidos', 'errors' => $validator->errors()], 422);
        }
        $validated = $validator->validated();

        $conflitos = $this->verificarDisponibilidade($validated);
        if (!empty($conflitos)) {
            return response()->json(['message' => 'Equipamento indisponível', 'errors' => ['equipamentos' => $conflitos]], 422);
        }

        $reserva = DB::transaction(function () use ($validated) {
            // Cada reserva tem o seu próprio empréstimo, criado automaticamente
            $emprestimo = Emprestimo::create();
            $validated['id_emprestimo'] = $emprestimo->id_emprestimo;

            $reserva = Reserva::create($validated);
            $reserva->equipamentos()->sync($validated['equipamentos']);

            return $reserva;
        });

        return response()->json($reserva->load(['utilizador', 'emprestimo', 'equipamentos']), 201);
    }

    // PUT /api/reservas/{id}
    public function update(Request $request, $id)
    {
        $reserva = Reserva::find($id);
        if (!$reserva) {
            return response()->json(['message' => 'Reserva não encontrada'], 404);
        }
        if (! $this->podeMexer($request, $reserva)) {
            return response()->json(['message' => 'Sem permissão'], 403);
        }
        $this->forcarDonoSeNaoForGestor($request);

        // Os campos que não vierem no pedido mantêm o valor atual
        // (por exemplo, pode enviar só {"data_fim": "2026-12-23"})
        $dados = array_merge([
            'data_inicio'  => $reserva->data_inicio->format('Y-m-d'),
            'data_fim'     => $reserva->data_fim->format('Y-m-d'),
            'user_id'      => $reserva->user_id,
            'equipamentos' => $reserva->equipamentos->pluck('id_equipamento')->all(),
        ], $request->only(['data_inicio', 'data_fim', 'user_id', 'equipamentos']));

        $validator = Validator::make($dados, $this->regras(), $this->mensagens());
        if ($validator->fails()) {
            return response()->json(['message' => 'Dados inválidos', 'errors' => $validator->errors()], 422);
        }
        $validated = $validator->validated();

        $conflitos = $this->verificarDisponibilidade($validated, $reserva);
        if (!empty($conflitos)) {
            return response()->json(['message' => 'Equipamento indisponível', 'errors' => ['equipamentos' => $conflitos]], 422);
        }

        DB::transaction(function () use ($reserva, $validated) {
            $reserva->update($validated);
            $reserva->equipamentos()->sync($validated['equipamentos']);
        });

        return response()->json($reserva->load(['utilizador', 'emprestimo', 'equipamentos']));
    }

    // DELETE /api/reservas/{id}
    public function destroy($id)
    {
        $reserva = Reserva::find($id);
        if (!$reserva) {
            return response()->json(['message' => 'Reserva não encontrada'], 404);
        }

        DB::transaction(function () use ($reserva) {
            $emprestimo = $reserva->emprestimo;

            $reserva->equipamentos()->detach();
            $reserva->delete();

            // Apaga o empréstimo só se nenhuma outra reserva o usar
            if ($emprestimo && !Reserva::where('id_emprestimo', $emprestimo->id_emprestimo)->exists()) {
                $emprestimo->delete();
            }
        });

        return response()->json(null, 204);
    }

    /**
     * Devolve a lista de conflitos (vazia se os equipamentos estiverem livres):
     *  1. outras reservas do mesmo equipamento com datas sobrepostas;
     *  2. indisponibilidades do equipamento nessas datas.
     * No update, ignora a própria reserva.
     */
    private function verificarDisponibilidade(array $dados, ?Reserva $atual = null): array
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

        return array_values(array_unique($mensagens));
    }

    /** O utilizador normal só cria/edita reservas em seu nome (ignora o user_id enviado). */
    private function forcarDonoSeNaoForGestor(Request $request): void
    {
        $user = $request->user();

        if (! $user->can('gerir-equipamentos')) {
            $request->merge(['user_id' => $user->id_utilizador]);
        }
    }

    /** O gestor/administrador mexe em todas as reservas; o utilizador normal só nas suas. */
    private function podeMexer(Request $request, Reserva $reserva): bool
    {
        $user = $request->user();

        return $user->can('gerir-equipamentos') || (int) $reserva->user_id === (int) $user->id_utilizador;
    }

    private function regras(): array
    {
        return [
            'data_inicio'    => 'required|date|after_or_equal:today',
            'data_fim'       => 'required|date|after_or_equal:data_inicio',
            'user_id'        => 'required|exists:users,id_utilizador',
            'equipamentos'   => 'required|array|min:1',
            'equipamentos.*' => 'exists:equipamentos,id_equipamento',
        ];
    }

    private function mensagens(): array
    {
        return [
            'data_inicio.after_or_equal' => 'A reserva não pode começar numa data passada.',
            'data_fim.after_or_equal'    => 'A data de fim tem de ser igual ou posterior à data de início.',
        ];
    }
}
