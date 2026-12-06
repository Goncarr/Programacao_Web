@extends('layout.main')

@section('title', 'Empréstimos')

@section('content')
    <h1>Empréstimos</h1>

    @if (session('success'))
        <p class="alerta alerta-sucesso">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="alerta alerta-erro">{{ session('error') }}</p>
    @endif

    <p><a href="{{ route('emprestimos.create') }}" class="btn btn-primary">Criar Empréstimo</a></p>

    <div class="card-grid">
        @forelse ($emprestimos as $emprestimo)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Empréstimo #{{ $emprestimo->id_emprestimo }}</h5>
                    <p class="card-text">Data de levantamento: {{ $emprestimo->data_levantamento ?? '—' }}</p>
                    <p class="card-text">Data de devolução: {{ $emprestimo->data_devolucao ?? '—' }}</p>

                    <div class="card-acoes">
                        <a href="{{ route('emprestimos.show', $emprestimo->id_emprestimo) }}" class="btn btn-primary">Ver detalhes</a>
                    </div>
                </div>
            </div>
        @empty
            <p>Ainda não há empréstimos.</p>
        @endforelse
    </div>
@endsection
