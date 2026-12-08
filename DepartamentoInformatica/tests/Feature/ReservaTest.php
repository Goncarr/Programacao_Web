<?php

namespace Tests\Feature;

use App\Models\Emprestimo;
use App\Models\Equipamento;
use App\Models\Reserva;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ReservaTest extends TestCase
{
    use DatabaseTransactions;   // desfaz tudo no fim de cada teste

    private User $utilizador;
    private Emprestimo $emprestimo;
    private Equipamento $equipamento;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->utilizador  = User::factory()->create();
        $this->emprestimo  = Emprestimo::factory()->create();
        $this->equipamento = Equipamento::factory()->create();
    }

    private function dados(array $alteracoes = []): array
    {
        return array_merge([
            'data_inicio'   => '2026-12-10',
            'data_fim'      => '2026-12-12',
            'user_id'       => $this->utilizador->id_utilizador,
            'id_emprestimo' => $this->emprestimo->id_emprestimo,
            'equipamentos'  => [$this->equipamento->id_equipamento],
        ], $alteracoes);
    }

    private function criarReserva(array $alteracoes = []): Reserva
    {
        $reserva = Reserva::create($this->dados($alteracoes));
        $reserva->equipamentos()->sync([$this->equipamento->id_equipamento]);

        return $reserva;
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

    /** Criar uma reserva válida */
    public function test_cria_reserva(): void
    {
        $this->post(route('reservas.store'), $this->dados())
            ->assertRedirect(route('reservas.index'))
            ->assertSessionHas('sucesso', 'Reserva criada.');

        $this->assertDatabaseHas('reservas', [
            'user_id'       => $this->utilizador->id_utilizador,
            'id_emprestimo' => $this->emprestimo->id_emprestimo,
        ]);
    }

    /** Não deixa criar com a data de fim antes da de início */
    public function test_nao_cria_com_data_fim_antes_do_inicio(): void
    {
        $this->post(route('reservas.store'), $this->dados([
            'data_inicio' => '2026-12-12',
            'data_fim'    => '2026-12-10',
        ]))->assertSessionHasErrors('data_fim');

        $this->assertDatabaseMissing('reservas', [
            'user_id' => $this->utilizador->id_utilizador,
        ]);
    }

    /** Não deixa criar com campos vazios */
    public function test_campos_obrigatorios(): void
    {
        $this->post(route('reservas.store'), [])
            ->assertSessionHasErrors(['data_inicio', 'data_fim', 'user_id', 'id_emprestimo', 'equipamentos']);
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
            ->assertSee('2026-12-10');
    }

    /** Editar uma reserva */
    public function test_atualiza_reserva(): void
    {
        $reserva = $this->criarReserva();

        $this->put(route('reservas.update', $reserva), $this->dados(['data_fim' => '2026-12-20']))
            ->assertRedirect(route('reservas.index'))
            ->assertSessionHas('sucesso', 'Reserva atualizada.');

        $this->assertEquals('2026-12-20', $reserva->refresh()->data_fim->format('Y-m-d'));
    }

    /** Apagar uma reserva */
    public function test_apaga_reserva(): void
    {
        $reserva = $this->criarReserva();

        $this->delete(route('reservas.destroy', $reserva))
            ->assertRedirect(route('reservas.index'))
            ->assertSessionHas('sucesso', 'Reserva apagada.');

        $this->assertDatabaseMissing('reservas', ['id_reserva' => $reserva->id_reserva]);
    }

    /** Editar uma reserva que não existe dá 404 */
    public function test_reserva_inexistente_da_404(): void
    {
        $this->get(route('reservas.edit', 99999999))->assertNotFound();
    }

    /** Não deixa reservar o mesmo equipamento em datas sobrepostas */
    public function test_nao_reserva_equipamento_ja_reservado(): void
    {
        $this->criarReserva(['data_inicio' => '2026-01-01', 'data_fim' => '2026-01-05']);

        $this->post(route('reservas.store'), $this->dados([
            'data_inicio' => '2026-01-03',
            'data_fim'    => '2026-01-04',
        ]))->assertSessionHasErrors('equipamentos');
    }

    /** Deixa reservar o mesmo equipamento noutras datas */
    public function test_reserva_equipamento_em_datas_livres(): void
    {
        $this->criarReserva(['data_inicio' => '2026-01-01', 'data_fim' => '2026-01-02']);

        $this->post(route('reservas.store'), $this->dados([
            'data_inicio' => '2026-01-03',
            'data_fim'    => '2026-01-04',
        ]))->assertSessionHasNoErrors();
    }

    /** Editar uma reserva sem mudar as datas não dá conflito consigo própria */
    public function test_editar_nao_conflita_consigo_propria(): void
    {
        $reserva = $this->criarReserva();

        $this->put(route('reservas.update', $reserva), $this->dados())
            ->assertSessionHasNoErrors();
    }
}
