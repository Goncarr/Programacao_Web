@extends('layout.main')

@section('title', 'Reservas')

@section('content')
    <div class="page-header">
        <h1>Reservas</h1>
        <a href="{{ route('reservas.create') }}" class="btn btn-primary">+ Nova reserva</a>
    </div>

    @if (session('sucesso'))
        <div class="alert alert-success">{{ session('sucesso') }}</div>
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
                    <td class="text-right actions">
                        <a href="{{ route('reservas.edit', $r) }}" class="btn btn-secondary btn-sm">Editar</a>

                        <form action="{{ route('reservas.destroy', $r) }}" method="POST"
                              onsubmit="return confirm('Apagar esta reserva?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Apagar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">Ainda não há reservas.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection
