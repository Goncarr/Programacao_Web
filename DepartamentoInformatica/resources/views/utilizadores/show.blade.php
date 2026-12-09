@extends('layout.main')

@section('title', 'Utilizador #' . $utilizador->id_utilizador)

@section('content')
    <a href="{{ route('utilizadores.index') }}" class="link-voltar">&larr; Voltar aos utilizadores</a>

    @if (session('success'))
        <p class="alerta alerta-sucesso">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="alerta alerta-erro">{{ session('error') }}</p>
    @endif


    <div class="detalhe">
        <div class="detalhe-cabecalho">
            <h1>Utilizador #{{ $utilizador->id_utilizador }}</h1>
        </div>

        <dl class="detalhe-lista">
            <div class="detalhe-item">
                <dt>Nome</dt>
                <dd>{{ $utilizador->name ?? '—' }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Email</dt>
                <dd>{{ $utilizador->email ?? '—' }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Telefone</dt>
                <dd>{{ $utilizador->telefone ?? '—' }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Role</dt>
                <dd>{{ $utilizador->role ?? '—' }}</dd>
            </div>
        </dl>

        <div class="detalhe-acoes">
            <a href="{{ route('utilizadores.edit', $utilizador->id_utilizador) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('utilizadores.index') }}" class="btn btn-secundario">Voltar</a>
            @if (auth()->id() !== $utilizador->id_utilizador)
                <form action="{{ route('utilizadores.destroy', $utilizador->id_utilizador) }}" method="POST"
                      onsubmit="return confirm('Apagar este utilizador? As reservas dele também serão apagadas.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Apagar</button>
                </form>
            @endif
        </div>
    </div>
@endsection
