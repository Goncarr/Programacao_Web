@extends('layout.main')

@section('title', 'Empréstimo #' . $emprestimo->id_emprestimo)

@section('content')
    <a href="{{ route('emprestimos.index') }}" class="link-voltar">&larr; Voltar aos empréstimos</a>

    @if (session('success'))
        <p class="alerta alerta-sucesso">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="alerta alerta-erro">{{ session('error') }}</p>
    @endif


    <div class="detalhe">
        <div class="detalhe-cabecalho">
            <h1>Empréstimo #{{ $emprestimo->id_emprestimo }}</h1>

            @if ($emprestimo->data_devolucao)
                <span class="estado estado-concluido">Devolvido</span>
            @elseif ($emprestimo->data_levantamento)
                <span class="estado estado-ativo">Em curso</span>
            @else
                <span class="estado estado-pendente">Por levantar</span>
            @endif
        </div>

        <dl class="detalhe-lista">
            <div class="detalhe-item">
                <dt>Data de levantamento</dt>
                <dd>{{ $emprestimo->data_levantamento ?? '—' }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Data de devolução</dt>
                <dd>{{ $emprestimo->data_devolucao ?? '—' }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Reserva associada</dt>
                <dd>{{ $emprestimo->reserva ? '#' . $emprestimo->reserva->id_reserva : '—' }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Criado em</dt>
                <dd>{{ $emprestimo->created_at?->format('d/m/Y H:i') ?? '—' }}</dd>
            </div>
        </dl>

        <div class="detalhe-acoes">
            <a href="{{ route('emprestimos.edit', $emprestimo) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('emprestimos.index') }}" class="btn btn-secundario">Voltar</a>
            <form action="{{ route('emprestimos.destroy', $emprestimo->id_emprestimo) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-secundario">Apagar</button>
            </form>
        </div>
    </div>
@endsection
