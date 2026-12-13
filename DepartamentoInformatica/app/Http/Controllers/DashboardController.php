<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Emprestimo;
use App\Models\Equipamento;
use App\Models\Indisponibilidade;
use App\Models\Reserva;
use App\Models\User;

/**
 * Dashboard do Administrador.
 * Só é acessível com o Gate "administrar" (ver routes/web.php).
 * Junta numa só página a informação sobre os recursos (equipamentos e categorias),
 * a sua utilização (reservas, empréstimos e indisponibilidades) e os utilizadores
 * com as reservas de cada um.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $hoje = now()->toDateString();

        // ---------- Recursos ----------
        $totalEquipamentos = Equipamento::count();

        // Equipamentos com uma reserva aprovada que inclui o dia de hoje (estão em uso)
        $idsEmUso = Equipamento::whereHas('reservas', function ($q) use ($hoje) {
            $q->where('aprovado', true)
                ->where('data_inicio', '<=', $hoje)
                ->where('data_fim', '>=', $hoje);
        })->pluck('id_equipamento');

        // Equipamentos indisponíveis hoje (reparação, manutenção, etc.)
        $idsIndisponiveis = Indisponibilidade::where('data_inicio', '<=', $hoje)
            ->where('data_fim', '>=', $hoje)
            ->pluck('id_equipamento')
            ->unique();

        // Livres = não estão em uso nem indisponíveis
        $equipamentosLivres = $totalEquipamentos - $idsEmUso->merge($idsIndisponiveis)->unique()->count();

        // Taxa de utilização hoje: equipamentos em uso / total de equipamentos
        $taxaUtilizacao = $totalEquipamentos > 0
            ? round($idsEmUso->count() / $totalEquipamentos * 100)
            : 0;

        // Equipamentos por categoria, com quantos estão em uso e indisponíveis hoje
        // (withCount, tal como na lista de categorias)
        $categorias = Categoria::withCount([
            'equipamentos',
            'equipamentos as em_uso_count' => function ($q) use ($idsEmUso) {
                $q->whereIn('id_equipamento', $idsEmUso);
            },
            'equipamentos as indisponiveis_count' => function ($q) use ($idsIndisponiveis) {
                $q->whereIn('id_equipamento', $idsIndisponiveis);
            },
        ])->orderBy('nome')->get();

        // Equipamentos por estado de conservação (Bom, Razoável, Usado)
        $porEstado = [];
        foreach (Equipamento::ESTADOS as $estado) {
            $porEstado[$estado] = Equipamento::where('estado', $estado)->count();
        }

        // Os 5 equipamentos mais reservados
        $maisReservados = Equipamento::withCount('reservas')
            ->orderByDesc('reservas_count')
            ->orderBy('nome')
            ->take(5)
            ->get();

        // Indisponibilidades atuais e futuras
        $indisponibilidades = Indisponibilidade::with('equipamento')
            ->where('data_fim', '>=', $hoje)
            ->orderBy('data_inicio')
            ->get();

        // ---------- Utilização ----------
        $reservas = [
            'total'     => Reserva::count(),
            'aprovadas' => Reserva::where('aprovado', true)->count(),
            'pendentes' => Reserva::where('aprovado', false)->count(),
            'a_decorrer' => Reserva::where('aprovado', true)
                ->where('data_inicio', '<=', $hoje)
                ->where('data_fim', '>=', $hoje)
                ->count(),
        ];

        // Empréstimos: levantados e ainda não devolvidos
        $emprestimosAtivos = Emprestimo::whereNotNull('data_levantamento')
            ->whereNull('data_devolucao')
            ->count();

        // Em atraso: levantados, não devolvidos e a reserva já terminou
        $emprestimosAtrasados = Emprestimo::whereNotNull('data_levantamento')
            ->whereNull('data_devolucao')
            ->whereHas('reserva', fn ($q) => $q->where('data_fim', '<', $hoje))
            ->count();

        // Reservas pendentes mais antigas (para o administrador decidir)
        $pendentes = Reserva::with(['utilizador', 'equipamentos'])
            ->where('aprovado', false)
            ->orderBy('data_inicio')
            ->take(5)
            ->get();

        // ---------- Utilizadores ----------
        $utilizadoresPorRole = [
            'Utilizador'    => User::where('role', 'Utilizador')->count(),
            'Gestor'        => User::where('role', 'Gestor')->count(),
            'Administrador' => User::where('role', 'Administrador')->count(),
        ];

        // Cada utilizador com as suas reservas e contagens
        $utilizadores = User::with(['reservas' => fn ($q) => $q->with('equipamentos')->orderByDesc('data_inicio')])
            ->withCount([
                'reservas',
                'reservas as aprovadas_count' => fn ($q) => $q->where('aprovado', true),
                'reservas as pendentes_count' => fn ($q) => $q->where('aprovado', false),
            ])
            ->orderByDesc('reservas_count')
            ->orderBy('name')
            ->get();

        return view('dashboard.index', compact(
            'hoje',
            'totalEquipamentos',
            'idsEmUso',
            'idsIndisponiveis',
            'equipamentosLivres',
            'taxaUtilizacao',
            'categorias',
            'porEstado',
            'maisReservados',
            'indisponibilidades',
            'reservas',
            'emprestimosAtivos',
            'emprestimosAtrasados',
            'pendentes',
            'utilizadoresPorRole',
            'utilizadores',
        ));
    }
}
