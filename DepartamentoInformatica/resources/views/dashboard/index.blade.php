@extends('layout.main')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <h1>Dashboard do Administrador</h1>
        <span class="text-muted">Dados de {{ \Carbon\Carbon::parse($hoje)->format('d/m/Y') }}</span>
    </div>

    {{-- ================= Números principais ================= --}}
    <div class="dash-numeros">
        <div class="dash-numero">
            <span class="dash-valor">{{ $totalEquipamentos }}</span>
            <span class="dash-rotulo">Equipamentos</span>
        </div>
        <div class="dash-numero">
            <span class="dash-valor">{{ $equipamentosLivres }}</span>
            <span class="dash-rotulo">Livres hoje</span>
        </div>
        <div class="dash-numero">
            <span class="dash-valor">{{ $idsEmUso->count() }}</span>
            <span class="dash-rotulo">Em uso hoje ({{ $taxaUtilizacao }}%)</span>
        </div>
        <div class="dash-numero">
            <span class="dash-valor">{{ $idsIndisponiveis->count() }}</span>
            <span class="dash-rotulo">Indisponíveis hoje</span>
        </div>
        <div class="dash-numero">
            <span class="dash-valor">{{ $reservas['total'] }}</span>
            <span class="dash-rotulo">Reservas</span>
        </div>
        <div class="dash-numero">
            <span class="dash-valor">{{ $reservas['pendentes'] }}</span>
            <span class="dash-rotulo">Reservas pendentes</span>
        </div>
        <div class="dash-numero">
            <span class="dash-valor">{{ $emprestimosAtivos }}</span>
            <span class="dash-rotulo">Empréstimos ativos</span>
        </div>
        <div class="dash-numero {{ $emprestimosAtrasados > 0 ? 'dash-alerta' : '' }}">
            <span class="dash-valor">{{ $emprestimosAtrasados }}</span>
            <span class="dash-rotulo">Empréstimos em atraso</span>
        </div>
    </div>

    {{-- ================= Recursos ================= --}}
    <h2 class="dash-titulo">Recursos disponíveis</h2>

    <div class="dash-grelha">
        {{-- Equipamentos por categoria --}}
        <div class="card dash-card">
            <div class="card-body">
                <h3 class="card-title">Equipamentos por categoria</h3>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>Categoria</th>
                            <th class="text-right">Total</th>
                            <th class="text-right">Em uso</th>
                            <th class="text-right">Indisponíveis</th>
                            <th class="text-right">Livres</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($categorias as $c)
                            <tr>
                                <td>{{ $c->nome }}</td>
                                <td class="text-right">{{ $c->equipamentos_count }}</td>
                                <td class="text-right">{{ $c->em_uso_count }}</td>
                                <td class="text-right">{{ $c->indisponiveis_count }}</td>
                                <td class="text-right">{{ max($c->equipamentos_count - $c->em_uso_count - $c->indisponiveis_count, 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty">Ainda não há categorias.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Estado de conservação (barras simples em CSS) --}}
        <div class="card dash-card">
            <div class="card-body">
                <h3 class="card-title">Estado de conservação</h3>
                @foreach ($porEstado as $estado => $quantidade)
                    @php($percentagem = $totalEquipamentos > 0 ? round($quantidade / $totalEquipamentos * 100) : 0)
                    <div class="dash-barra-linha">
                        <span>{{ $estado }}</span>
                        <span class="text-muted">{{ $quantidade }} ({{ $percentagem }}%)</span>
                    </div>
                    <div class="dash-barra"><div style="width: {{ $percentagem }}%"></div></div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ================= Utilização ================= --}}
    <h2 class="dash-titulo">Utilização</h2>

    <div class="dash-grelha">
        {{-- Equipamentos mais reservados --}}
        <div class="card dash-card">
            <div class="card-body">
                <h3 class="card-title">Equipamentos mais reservados</h3>
                @php($maximo = max($maisReservados->max('reservas_count') ?? 0, 1))
                @forelse ($maisReservados as $eq)
                    <div class="dash-barra-linha">
                        <a href="{{ route('equipamentos.show', $eq) }}">{{ $eq->nome }}</a>
                        <span class="text-muted">{{ $eq->reservas_count }} {{ $eq->reservas_count == 1 ? 'reserva' : 'reservas' }}</span>
                    </div>
                    <div class="dash-barra"><div style="width: {{ round($eq->reservas_count / $maximo * 100) }}%"></div></div>
                @empty
                    <p class="text-muted">Ainda não há equipamentos.</p>
                @endforelse
            </div>
        </div>

        {{-- Resumo das reservas --}}
        <div class="card dash-card">
            <div class="card-body">
                <h3 class="card-title">Reservas</h3>
                @php($totalReservas = max($reservas['total'], 1))
                <div class="dash-barra-linha">
                    <span>Aprovadas</span>
                    <span class="text-muted">{{ $reservas['aprovadas'] }}</span>
                </div>
                <div class="dash-barra"><div style="width: {{ round($reservas['aprovadas'] / $totalReservas * 100) }}%"></div></div>
                <div class="dash-barra-linha">
                    <span>Pendentes</span>
                    <span class="text-muted">{{ $reservas['pendentes'] }}</span>
                </div>
                <div class="dash-barra dash-barra-pendente"><div style="width: {{ round($reservas['pendentes'] / $totalReservas * 100) }}%"></div></div>
                <div class="dash-barra-linha">
                    <span>A decorrer hoje</span>
                    <span class="text-muted">{{ $reservas['a_decorrer'] }}</span>
                </div>
                <div class="dash-barra"><div style="width: {{ round($reservas['a_decorrer'] / $totalReservas * 100) }}%"></div></div>

                <h3 class="card-title dash-subtitulo">Pendentes por data de início</h3>
                @forelse ($pendentes as $r)
                    <p class="card-text">
                        #{{ $r->id_reserva }} · {{ $r->data_inicio->format('d/m/Y') }}
                        · {{ $r->utilizador?->name }}
                        · {{ $r->equipamentos->pluck('nome')->join(', ') ?: '—' }}
                    </p>
                @empty
                    <p class="text-muted">Não há reservas pendentes.</p>
                @endforelse
                <p class="dash-link"><a href="{{ route('reservas.index') }}">Ver todas as reservas &rarr;</a></p>
            </div>
        </div>
    </div>

    {{-- Indisponibilidades --}}
    <div class="card dash-card">
        <div class="card-body">
            <h3 class="card-title">Indisponibilidades atuais e futuras</h3>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                    <tr>
                        <th>Equipamento</th>
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Motivo</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($indisponibilidades as $i)
                        <tr>
                            <td>{{ $i->equipamento?->nome }}</td>
                            <td>{{ $i->data_inicio->format('d/m/Y') }}</td>
                            <td>{{ $i->data_fim->format('d/m/Y') }}</td>
                            <td>{{ $i->motivo }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Não há indisponibilidades marcadas.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ================= Utilizadores ================= --}}
    <h2 class="dash-titulo">Utilizadores</h2>

    <div class="dash-numeros">
        @foreach ($utilizadoresPorRole as $role => $quantidade)
            <div class="dash-numero">
                <span class="dash-valor">{{ $quantidade }}</span>
                <span class="dash-rotulo">{{ $role === 'Utilizador' ? 'Utilizadores' : ($role === 'Gestor' ? 'Gestores' : 'Administradores') }}</span>
            </div>
        @endforeach
    </div>

    <div class="card dash-card">
        <div class="card-body">
            <h3 class="card-title">Reservas de cada utilizador</h3>
            <p class="text-muted">Clica num utilizador para ver as suas reservas.</p>

            @forelse ($utilizadores as $u)
                {{-- <details> abre e fecha sem precisar de JavaScript --}}
                <details class="dash-utilizador">
                    <summary>
                        <span class="dash-utilizador-nome">
                            {{ $u->name }}
                            <span class="text-muted">· {{ $u->email }} · {{ $u->role }}</span>
                        </span>
                        <span class="dash-utilizador-contagens">
                            <span class="estado estado-ativo">{{ $u->reservas_count }} {{ $u->reservas_count == 1 ? 'reserva' : 'reservas' }}</span>
                            @if ($u->aprovadas_count > 0)
                                <span class="estado estado-concluido">{{ $u->aprovadas_count }} {{ $u->aprovadas_count == 1 ? 'aprovada' : 'aprovadas' }}</span>
                            @endif
                            @if ($u->pendentes_count > 0)
                                <span class="estado estado-pendente">{{ $u->pendentes_count }} {{ $u->pendentes_count == 1 ? 'pendente' : 'pendentes' }}</span>
                            @endif
                        </span>
                    </summary>

                    @if ($u->reservas->isEmpty())
                        <p class="text-muted dash-sem-reservas">Este utilizador ainda não fez reservas.</p>
                    @else
                        <div class="table-wrapper">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Início</th>
                                    <th>Fim</th>
                                    <th>Equipamentos</th>
                                    <th>Estado</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($u->reservas as $r)
                                    <tr>
                                        <td>{{ $r->id_reserva }}</td>
                                        <td>{{ $r->data_inicio->format('d/m/Y') }}</td>
                                        <td>{{ $r->data_fim->format('d/m/Y') }}</td>
                                        <td>{{ $r->equipamentos->pluck('nome')->join(', ') ?: '—' }}</td>
                                        <td>{{ $r->aprovado ? 'Aprovada' : 'Pendente' }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <p class="dash-link">
                        <a href="{{ route('utilizadores.show', $u->id_utilizador) }}">Ver perfil do utilizador &rarr;</a>
                    </p>
                </details>
            @empty
                <p class="text-muted">Ainda não há utilizadores.</p>
            @endforelse
        </div>
    </div>
@endsection
