<?php

namespace Tests\Feature;

use App\Models\Emprestimo;
use App\Models\Equipamento;
use App\Models\Indisponibilidade;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use DatabaseTransactions;   // desfaz tudo no fim de cada teste

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /** Cria uma reserva (com o seu empréstimo) para um utilizador e um equipamento */
    private function criarReserva(User $user, Equipamento $equipamento, int $inicio, int $fim, bool $aprovado): Reserva
    {
        $emprestimo = Emprestimo::create();

        $reserva = Reserva::create([
            'user_id'       => $user->id_utilizador,
            'id_emprestimo' => $emprestimo->id_emprestimo,
            'data_inicio'   => now()->addDays($inicio)->format('Y-m-d'),
            'data_fim'      => now()->addDays($fim)->format('Y-m-d'),
            'aprovado'      => $aprovado,
        ]);
        $reserva->equipamentos()->attach($equipamento->id_equipamento);

        return $reserva;
    }

    public function test_administrador_ve_a_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'Administrador']);

        $this->actingAs($admin)
            ->get(route('dashboard.index'))
            ->assertOk()
            ->assertSee('Dashboard do Administrador')
            ->assertSee('Recursos disponíveis')
            ->assertSee('Reservas de cada utilizador');
    }

    public function test_gestor_e_utilizador_nao_podem_ver_a_dashboard(): void
    {
        $gestor     = User::factory()->create(['role' => 'Gestor']);
        $utilizador = User::factory()->create(['role' => 'Utilizador']);

        $this->actingAs($gestor)->get(route('dashboard.index'))->assertForbidden();
        $this->actingAs($utilizador)->get(route('dashboard.index'))->assertForbidden();
    }

    public function test_visitante_e_enviado_para_o_login(): void
    {
        $this->get(route('dashboard.index'))->assertRedirect(route('login'));
    }

    public function test_mostra_as_reservas_de_cada_utilizador(): void
    {
        $admin       = User::factory()->create(['role' => 'Administrador']);
        $utilizador  = User::factory()->create(['role' => 'Utilizador', 'name' => 'Ana Teste Dashboard']);
        $equipamento = Equipamento::factory()->create(['nome' => 'Portátil Dashboard']);

        $this->criarReserva($utilizador, $equipamento, 5, 6, false);
        $this->criarReserva($utilizador, $equipamento, 10, 11, true);

        $resposta = $this->actingAs($admin)->get(route('dashboard.index'))->assertOk();

        $resposta->assertSee('Ana Teste Dashboard')
            ->assertSee('Portátil Dashboard')
            ->assertSee('1 aprovada')
            ->assertSee('1 pendente');

        // As contagens de reservas do utilizador estão certas
        $u = $resposta->viewData('utilizadores')->firstWhere('id_utilizador', $utilizador->id_utilizador);
        $this->assertSame(2, $u->reservas_count);
        $this->assertSame(1, $u->aprovadas_count);
        $this->assertSame(1, $u->pendentes_count);
    }

    public function test_conta_equipamentos_em_uso_e_indisponiveis_hoje(): void
    {
        $admin      = User::factory()->create(['role' => 'Administrador']);
        $utilizador = User::factory()->create(['role' => 'Utilizador']);

        $emUso        = Equipamento::factory()->create();
        $indisponivel = Equipamento::factory()->create();
        $pendente     = Equipamento::factory()->create();

        // Reserva aprovada que inclui hoje -> em uso
        $this->criarReserva($utilizador, $emUso, -1, 1, true);
        // Reserva pendente que inclui hoje -> não conta como em uso
        $this->criarReserva($utilizador, $pendente, -1, 1, false);
        // Em reparação hoje -> indisponível
        Indisponibilidade::create([
            'id_equipamento' => $indisponivel->id_equipamento,
            'data_inicio'    => now()->subDay()->format('Y-m-d'),
            'data_fim'       => now()->addDay()->format('Y-m-d'),
            'motivo'         => 'Reparação',
        ]);

        $resposta = $this->actingAs($admin)->get(route('dashboard.index'))->assertOk();

        $emUsoIds        = $resposta->viewData('idsEmUso');
        $indisponiveisIds = $resposta->viewData('idsIndisponiveis');

        $this->assertTrue($emUsoIds->contains($emUso->id_equipamento));
        $this->assertFalse($emUsoIds->contains($pendente->id_equipamento));
        $this->assertTrue($indisponiveisIds->contains($indisponivel->id_equipamento));
        // A tabela por categoria conta o equipamento em uso na sua categoria
        $categoria = $resposta->viewData('categorias')->firstWhere('id_categoria', $emUso->id_categoria);
        $this->assertGreaterThanOrEqual(1, $categoria->em_uso_count);

        $this->assertSame(
            Equipamento::count() - $emUsoIds->merge($indisponiveisIds)->unique()->count(),
            $resposta->viewData('equipamentosLivres')
        );
    }

    public function test_link_da_dashboard_so_aparece_ao_administrador(): void
    {
        $admin  = User::factory()->create(['role' => 'Administrador']);
        $gestor = User::factory()->create(['role' => 'Gestor']);

        $this->actingAs($admin)->get(route('inicio'))->assertSee(route('dashboard.index'));
        $this->actingAs($gestor)->get(route('inicio'))->assertDontSee(route('dashboard.index'));
    }
}
