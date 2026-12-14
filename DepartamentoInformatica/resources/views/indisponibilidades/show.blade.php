@extends('layout.main')

@section('title', 'Indisponibilidade #' . $indisponibilidade->id_indisponibilidade)

@section('content')
    <a href="{{ route('indisponibilidades.index') }}" class="link-voltar">&larr; Voltar às indisponibilidades</a>

    @if (session('success'))
        <p class="alerta alerta-sucesso">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="alerta alerta-erro">{{ session('error') }}</p>
    @endif

    <div class="detalhe">
        <div class="detalhe-cabecalho">
            <h1>Indisponibilidade #{{ $indisponibilidade->id_indisponibilidade }}</h1>
            {{-- Estado calculado a partir das datas: Agendada (ainda não começou), Em curso ou Terminada --}}
            @php($hoje = today())
            @if ($indisponibilidade->data_fim && $indisponibilidade->data_fim->lt($hoje))
                <span class="estado estado-concluido">Terminada</span>
            @elseif ($indisponibilidade->data_inicio && $indisponibilidade->data_inicio->gt($hoje))
                <span class="estado estado-pendente">Agendada</span>
            @else
                <span class="estado estado-ativo">Em curso</span>
            @endif
        </div>

        <dl class="detalhe-lista">
            <div class="detalhe-item">
                <dt>Equipamento</dt>
                <dd>
                    @if ($indisponibilidade->equipamento)
                        <a href="{{ route('equipamentos.show', $indisponibilidade->equipamento) }}">
                            {{ $indisponibilidade->equipamento->codigo }} — {{ $indisponibilidade->equipamento->nome }}
                        </a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div class="detalhe-item">
                <dt>Data de início</dt>
                <dd>{{ $indisponibilidade->data_inicio?->format('d/m/Y') ?? '—' }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Data de fim</dt>
                <dd>{{ $indisponibilidade->data_fim?->format('d/m/Y') ?? '—' }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Motivo</dt>
                <dd>{{ $indisponibilidade->motivo ?: '—' }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Criada em</dt>
                <dd>{{ $indisponibilidade->created_at?->format('d/m/Y H:i') ?? '—' }}</dd>
            </div>
        </dl>

        <div class="detalhe-acoes">
            <a href="{{ route('indisponibilidades.edit', $indisponibilidade->id_indisponibilidade) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('indisponibilidades.index') }}" class="btn btn-secundario">Voltar</a>
            <form action="{{ route('indisponibilidades.destroy', $indisponibilidade->id_indisponibilidade) }}" method="POST"
                  onsubmit="return confirm('Apagar esta indisponibilidade?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Apagar</button>
            </form>
        </div>
    </div>
@endsection
