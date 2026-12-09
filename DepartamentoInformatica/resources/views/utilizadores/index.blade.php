@extends('layout.main')

@section('title', 'Utilizadores')

@section('content')
    <h1>Utilizadores</h1>

    @if (session('success'))
        <p class="alerta alerta-sucesso">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="alerta alerta-erro">{{ session('error') }}</p>
    @endif

    <p><a href="{{ route('utilizadores.create') }}" class="btn btn-primary">Criar utilizador</a></p>

    <div class="card-grid">
        @forelse ($utilizadores as $utilizador)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Utilizador #{{ $utilizador->id_utilizador }}</h5>
                    <p class="card-text">Nome: {{ $utilizador->name ?? '—' }}</p>
                    <p class="card-text">Email: {{ $utilizador->email ?? '—' }}</p>
                    <p class="card-text">Role: {{ $utilizador->role ?? '—' }}</p>

                    <div class="card-acoes">
                        <a href="{{ route('utilizadores.show', $utilizador->id_utilizador) }}" class="btn btn-primary">Ver detalhes</a>
                    </div>
                </div>
            </div>
        @empty
            <p>Ainda não há utilizadores.</p>
        @endforelse
    </div>
@endsection
