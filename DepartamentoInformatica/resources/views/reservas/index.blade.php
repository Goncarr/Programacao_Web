@extends('layout.main')

@section('title', 'Reservas')

@section('content')
    <div class="page-header">
        <h1>Reservas</h1>

        {{-- Só quem tem login pode pedir uma reserva --}}
        @auth
            <a href="{{ route('reservas.create') }}" class="btn btn-primary">+ Nova reserva</a>
        @endauth
    </div>

    @if (session('success'))
        <p class="alerta alerta-sucesso">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="alerta alerta-erro">{{ session('error') }}</p>
    @endif

    <div class="table-wrapper">
        <table class="table">
            <thead>
            <tr>
                <th>#</th>
                <th>Início</th>
                <th>Fim</th>
                <th>Utilizador</th>
                <th>Equipamentos</th>
                <th>Estado</th>
                <th class="text-right">Ações</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($reservas as $r)
                <tr>
                    <td>{{ $r->id_reserva }}</td>
                    <td>{{ $r->data_inicio->format('d/m/Y') }}</td>
                    <td>{{ $r->data_fim->format('d/m/Y') }}</td>
                    <td>{{ $r->utilizador?->name }}</td>
                    <td>{{ $r->equipamentos->pluck('nome')->join(', ') ?: '—' }}</td>
                    <td>{{ $r->aprovado ? 'Aprovada' : 'Pendente' }}</td>
                    <td class="text-right actions">
                        {{-- Aprovar: só Gestor ou Administrador, e só nas reservas pendentes --}}
                        @can('gerir-equipamentos')
                            @unless ($r->aprovado)
                                <form action="{{ route('reservas.aprovar', $r) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-primary btn-sm">Aprovar</button>
                                </form>
                            @endunless
                        @endcan

                        {{-- Editar/Apagar: regras da ReservaPolicy (Gestor/Admin todas; utilizador só as suas) --}}
                        @can('update', $r)
                            <a href="{{ route('reservas.edit', $r) }}" class="btn btn-secondary btn-sm">Editar</a>
                        @endcan

                        @can('delete', $r)
                            <form action="{{ route('reservas.destroy', $r) }}" method="POST"
                                  onsubmit="return confirm('Apagar esta reserva?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Apagar</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty">Ainda não há reservas.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
