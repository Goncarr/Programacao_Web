<?php

namespace Tests\Feature;

use App\Models\Emprestimo;
use App\Models\Equipamento;
use App\Models\Indisponibilidade;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ReservaTest extends TestCase
{
    use DatabaseTransactions;   // desfaz tudo no fim de cada teste

    private User $utilizador;   // perfil "Utilizador" (dono das reservas dos testes)
    private User $gestor;       // perfil "Gestor" (CRUD completo)
    private Equipamento $equipamento;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->utilizador  = User::factory()->create(['role' => 'Utilizador']);
        $this->gestor      = User::factory()->create(['role' => 'Gestor']);
        $this->equipamento = Equipamento::factory()->create();

        // Por defeito os testes correm com o gestor autenticado (pode fazer tudo).
        // Os testes de permissões no fim do ficheiro mudam de utilizador com actingAs().
        $this->actingAs($this->gestor);
    }

    /** Devolve a data daqui a $dias dias (negativo = no passado), no formato Y-m-d */
    private function dia(int $dias): string
    {
        return now()->addDays($dias)->format('Y-m-d');
    }

    /** Dados que o formulário envia (sem empréstimo) */
    private function dados(array $alteracoes = []): array
    {
        return array_merge([
            'data_inicio'  => $this->dia(10),
            'data_fim'     => $this->dia(12),
            'user_id'      => $this->utilizador->id_utilizador,
            'equipamentos' => [$this->equipamento->id_equipamento],
        ], $alteracoes);
    }

    /** Cria uma reserva diretamente na base de dados, com o seu empréstimo */
    private function criarReserva(array $alteracoes = []): Reserva
    {
        $emprestimo = Emprestimo::create();

        $reserva = Reserva::create(array_merge(
            $this->dados($alteracoes),
            ['id_emprestimo' => $emprestimo->id_emprestimo]
        ));
        $reserva->equipamentos()->sync([$this->equipamento->id_equipamento]);

        return $reserva;
    }

    private function criarIndisponibilidade(string $inicio, string $fim): Indisponibilidade
    {
        return Indisponibilidade::create([
            'data_inicio'    => $inicio,
            'data_fim'       => $fim,
            'motivo'         => 'Reparação',
            'id_equipamento' => $this->equipamento->id_equipamento,
        ]);
    }

    /** A lista abre e mostra as reservas */
    public function test_lista_mostra_reservas(): void
    {
        $reserva = $this->criarReserva();

        $this->get(route('reservas.index'))
            ->assertOk()
            ->assertSee('Reservas')
            ->assertSee(route('reservas.edit', $reserva));
    }

    /** O formulário de criar abre */
    public function test_pagina_criar_abre(): void
    {
        $this->get(route('reservas.create'))
            ->assertOk()
            ->assertSee('Nova reserva');
    }

    /** Criar uma reserva válida (e o respetivo empréstimo) */
    public function test_cria_reserva(): void
    {
        $this->post(route('reservas.store'), $this->dados())
            ->assertRedirect(route('reservas.index'))
            ->assertSessionHas('success', 'Reserva criada.');

        $reserva = Reserva::where('user_id', $this->utilizador->id_utilizador)->first();

        $this->assertNotNull($reserva);
        $this->assertNotNull($reserva->id_emprestimo);
        $this->assertDatabaseHas('emprestimos', ['id_emprestimo' => $reserva->id_emprestimo]);
    }

    /** Cada reserva nova tem um empréstimo diferente */
    public function test_cada_reserva_tem_o_seu_emprestimo(): void
    {
        $outroEquipamento = Equipamento::factory()->create();

        $this->post(route('reservas.store'), $this->dados());
        $this->post(route('reservas.store'), $this->dados([
            'equipamentos' => [$outroEquipamento->id_equipamento],
        ]));

        $emprestimos = Reserva::where('user_id', $this->utilizador->id_utilizador)->pluck('id_emprestimo');

        $this->assertCount(2, $emprestimos);
        $this->assertCount(2, $emprestimos->unique());
    }

    /** Não deixa reservar com início numa data passada */
    public function test_nao_reserva_no_passado(): void
    {
        $this->post(route('reservas.store'), $this->dados([
            'data_inicio' => $this->dia(-1),
            'data_fim'    => $this->dia(2),
        ]))->assertSessionHasErrors('data_inicio');

        $this->assertDatabaseMissing('reservas', [
            'user_id' => $this->utilizador->id_utilizador,
        ]);
    }

    /** Deixa reservar a começar hoje */
    public function test_reserva_a_comecar_hoje(): void
    {
        $this->post(route('reservas.store'), $this->dados([
            'data_inicio' => $this->dia(0),
            'data_fim'    => $this->dia(1),
        ]))->assertSessionHasNoErrors();
    }

    /** Não deixa criar com a data de fim antes da de início */
    public function test_nao_cria_com_data_fim_antes_do_inicio(): void
    {
        $this->post(route('reservas.store'), $this->dados([
            'data_inicio' => $this->dia(12),
            'data_fim'    => $this->dia(10),
        ]))->assertSessionHasErrors('data_fim');

        $this->assertDatabaseMissing('reservas', [
            'user_id' => $this->utilizador->id_utilizador,
        ]);
    }

    /** Não deixa criar com campos vazios */
    public function test_campos_obrigatorios(): void
    {
        $this->post(route('reservas.store'), [])
            ->assertSessionHasErrors(['data_inicio', 'data_fim', 'user_id', 'equipamentos']);
    }

    /** Não deixa criar com um utilizador que não existe */
    public function test_utilizador_tem_de_existir(): void
    {
        $this->post(route('reservas.store'), $this->dados(['user_id' => 99999999]))
            ->assertSessionHasErrors('user_id');
    }

    /** O formulário de editar abre com os dados */
    public function test_pagina_editar_abre(): void
    {
        $reserva = $this->criarReserva();

        $this->get(route('reservas.edit', $reserva))
            ->assertOk()
            ->assertSee('Editar reserva #' . $reserva->id_reserva)
            ->assertSee($this->dia(10));
    }

    /** Editar uma reserva mantém o mesmo empréstimo */
    public function test_atualiza_reserva(): void
    {
        $reserva = $this->criarReserva();
        $emprestimoOriginal = $reserva->id_emprestimo;

        $this->put(route('reservas.update', $reserva), $this->dados(['data_fim' => $this->dia(20)]))
            ->assertRedirect(route('reservas.index'))
            ->assertSessionHas('success', 'Reserva atualizada.');

        $reserva->refresh();
        $this->assertEquals($this->dia(20), $reserva->data_fim->format('Y-m-d'));
        $this->assertEquals($emprestimoOriginal, $reserva->id_emprestimo);
    }

    /** Uma reserva que já começou pode ser editada (ex.: prolongar a data de fim) */
    public function test_edita_reserva_ja_comecada(): void
    {
        $reserva = $this->criarReserva(['data_inicio' => $this->dia(-2), 'data_fim' => $this->dia(1)]);

        $this->put(route('reservas.update', $reserva), $this->dados([
            'data_inicio' => $this->dia(-2),
            'data_fim'    => $this->dia(5),
        ]))->assertSessionHasNoErrors();

        $this->assertEquals($this->dia(5), $reserva->refresh()->data_fim->format('Y-m-d'));
    }

    /** Apagar uma reserva apaga também o seu empréstimo */
    public function test_apaga_reserva(): void
    {
        $reserva = $this->criarReserva();
        $idEmprestimo = $reserva->id_emprestimo;

        $this->delete(route('reservas.destroy', $reserva))
            ->assertRedirect(route('reservas.index'))
            ->assertSessionHas('success', 'Reserva apagada.');

        $this->assertDatabaseMissing('reservas', ['id_reserva' => $reserva->id_reserva]);
        $this->assertDatabaseMissing('emprestimos', ['id_emprestimo' => $idEmprestimo]);
    }

    /** Editar uma reserva que não existe dá 404 */
    public function test_reserva_inexistente_da_404(): void
    {
        $this->get(route('reservas.edit', 99999999))->assertNotFound();
    }

    /** Não deixa reservar o mesmo equipamento em datas sobrepostas */
    public function test_nao_reserva_equipamento_ja_reservado(): void
    {
        $this->criarReserva(['data_inicio' => $this->dia(1), 'data_fim' => $this->dia(5)]);

        $this->post(route('reservas.store'), $this->dados([
            'data_inicio' => $this->dia(3),
            'data_fim'    => $this->dia(4),
        ]))->assertSessionHasErrors('equipamentos');
    }

    /** Deixa reservar o mesmo equipamento noutras datas */
    public function test_reserva_equipamento_em_datas_livres(): void
    {
        $this->criarReserva(['data_inicio' => $this->dia(1), 'data_fim' => $this->dia(2)]);

        $this->post(route('reservas.store'), $this->dados([
            'data_inicio' => $this->dia(3),
            'data_fim'    => $this->dia(4),
        ]))->assertSessionHasNoErrors();
    }

    /** Editar uma reserva sem mudar as datas não dá conflito consigo própria */
    public function test_editar_nao_conflita_consigo_propria(): void
    {
        $reserva = $this->criarReserva();

        $this->put(route('reservas.update', $reserva), $this->dados())
            ->assertSessionHasNoErrors();
    }

    /** Não deixa reservar um equipamento indisponível nessas datas */
    public function test_nao_reserva_equipamento_indisponivel(): void
    {
        $this->criarIndisponibilidade($this->dia(10), $this->dia(11));

        $this->post(route('reservas.store'), $this->dados([
            'data_inicio' => $this->dia(9),
            'data_fim'    => $this->dia(10),
        ]))->assertSessionHasErrors('equipamentos');

        $this->assertDatabaseMissing('reservas', [
            'user_id' => $this->utilizador->id_utilizador,
        ]);
    }

    /** Deixa reservar o equipamento fora do período de indisponibilidade */
    public function test_reserva_equipamento_fora_da_indisponibilidade(): void
    {
        $this->criarIndisponibilidade($this->dia(10), $this->dia(11));

        $this->post(route('reservas.store'), $this->dados([
            'data_inicio' => $this->dia(12),
            'data_fim'    => $this->dia(13),
        ]))->assertSessionHasNoErrors();
    }

    /* =====================================================================
     *  Permissões por perfil (Gates em AppServiceProvider)
     * ===================================================================== */

    /** Sem login, as páginas das reservas mandam para o login */
    public function test_sem_login_vai_para_o_login(): void
    {
        auth()->logout();

        $this->get(route('reservas.index'))->assertRedirect(route('login'));
        $this->get(route('reservas.create'))->assertRedirect(route('login'));
        $this->post(route('reservas.store'), $this->dados())->assertRedirect(route('login'));
    }

    /** O utilizador normal só vê as suas reservas na lista */
    public function test_utilizador_so_ve_as_suas_reservas(): void
    {
        $minha = $this->criarReserva();

        $outro = User::factory()->create(['role' => 'Utilizador']);
        $doOutro = $this->criarReserva([
            'user_id'     => $outro->id_utilizador,
            'data_inicio' => $this->dia(30),
            'data_fim'    => $this->dia(31),
        ]);

        $this->actingAs($this->utilizador)
            ->get(route('reservas.index'))
            ->assertOk()
            ->assertSee($minha->data_inicio->format('d/m/Y'))
            ->assertDontSee($doOutro->data_inicio->format('d/m/Y'))
            ->assertDontSee('Apagar');
    }

    /** O utilizador normal cria reservas, mas sempre em seu nome */
    public function test_utilizador_cria_reserva_sempre_para_si(): void
    {
        $outro = User::factory()->create(['role' => 'Utilizador']);

        // Tenta fazer a reserva em nome de outra pessoa
        $this->actingAs($this->utilizador)
            ->post(route('reservas.store'), $this->dados(['user_id' => $outro->id_utilizador]))
            ->assertRedirect(route('reservas.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('reservas', ['user_id' => $this->utilizador->id_utilizador]);
        $this->assertDatabaseMissing('reservas', ['user_id' => $outro->id_utilizador]);
    }

    /** O utilizador normal edita as suas reservas */
    /** Editar reservas é só para gestores/administradores (o utilizador pede ao gestor) */
    public function test_utilizador_nao_edita_a_sua_reserva(): void
    {
        $reserva = $this->criarReserva();

        $this->actingAs($this->utilizador)
            ->get(route('reservas.edit', $reserva))
            ->assertForbidden();

        $this->actingAs($this->utilizador)
            ->put(route('reservas.update', $reserva), $this->dados(['data_fim' => $this->dia(15)]))
            ->assertForbidden();
    }

    /** O utilizador normal NÃO edita reservas de outras pessoas */
    public function test_utilizador_nao_edita_reserva_de_outro(): void
    {
        $outro = User::factory()->create(['role' => 'Utilizador']);
        $reserva = $this->criarReserva(['user_id' => $outro->id_utilizador]);

        $this->actingAs($this->utilizador)
            ->get(route('reservas.edit', $reserva))
            ->assertForbidden();

        $this->actingAs($this->utilizador)
            ->put(route('reservas.update', $reserva), $this->dados(['data_fim' => $this->dia(15)]))
            ->assertForbidden();
    }

    /** O utilizador normal NÃO apaga reservas (nem as suas) */
    public function test_utilizador_nao_apaga_reserva(): void
    {
        $reserva = $this->criarReserva();

        $this->actingAs($this->utilizador)
            ->delete(route('reservas.destroy', $reserva))
            ->assertForbidden();

        $this->assertDatabaseHas('reservas', ['id_reserva' => $reserva->id_reserva]);
    }

    /** O gestor vê todas as reservas, incluindo as de outros utilizadores */
    public function test_gestor_ve_todas_as_reservas(): void
    {
        $reserva = $this->criarReserva();   // pertence a $this->utilizador

        $this->actingAs($this->gestor)
            ->get(route('reservas.index'))
            ->assertOk()
            ->assertSee(route('reservas.edit', $reserva))
            ->assertSee('Apagar');
    }

    /* =====================================================================
     *  Login na página inicial
     * ===================================================================== */

    /** A página inicial já não tem formulário de login: o login e o registo ficam só no header */
    public function test_pagina_inicial_sem_formulario_de_login(): void
    {
        auth()->logout();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Iniciar sessão')
            ->assertDontSee('action="' . route('login') . '"', false)
            ->assertSee('href="' . route('login') . '"', false);
    }

    /** Fazer login a partir da página inicial volta à página inicial, já com sessão */
    public function test_login_na_pagina_inicial(): void
    {
        auth()->logout();

        $this->from('/')
            ->post(route('login'), [
                'email'    => $this->utilizador->email,
                'password' => 'password',
            ])
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($this->utilizador);

        $this->get('/')->assertSee('O que podes fazer como');
    }
}
