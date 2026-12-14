@extends('layout.main')

@section('title', 'Indisponibilidades')

@section('content')
    <h1>Indisponibilidades</h1>

    @if (session('success'))
        <p class="alerta alerta-sucesso">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="alerta alerta-erro">{{ session('error') }}</p>
    @endif

    <p><a href="{{ route('indisponibilidades.create') }}" class="btn btn-primary">Criar Indisponibilidade</a></p>

    <div class="card-grid">
        @forelse ($indisponibilidades as $indisponibilidade)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $indisponibilidade->equipamento->nome ?? 'Equipamento removido' }}</h5>
                    <p class="card-text">
                        {{-- Estado calculado a partir das datas: Agendada (ainda não começou), Em curso ou Terminada --}}
                        @php($hoje = today())
                        @if ($indisponibilidade->data_fim && $indisponibilidade->data_fim->lt($hoje))
                            <span class="estado estado-concluido">Terminada</span>
                        @elseif ($indisponibilidade->data_inicio && $indisponibilidade->data_inicio->gt($hoje))
                            <span class="estado estado-pendente">Agendada</span>
                        @else
                            <span class="estado estado-ativo">Em curso</span>
                        @endif
                    </p>
                    <p class="card-text">De {{ $indisponibilidade->data_inicio?->format('d/m/Y') ?? '—' }}
                        a {{ $indisponibilidade->data_fim?->format('d/m/Y') ?? '—' }}</p>
                    <p class="card-text">Motivo: {{ $indisponibilidade->motivo ?: '—' }}</p>

                    <div class="card-acoes">
                        <a href="{{ route('indisponibilidades.show', $indisponibilidade->id_indisponibilidade) }}" class="btn btn-primary">Ver detalhes</a>
                    </div>
                </div>
            </div>
        @empty
            <p>Ainda não há indisponibilidades.</p>
        @endforelse
    </div>
@endsection
