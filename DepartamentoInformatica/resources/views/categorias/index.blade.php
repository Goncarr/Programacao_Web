@extends('layout.main')

@section('title', 'Categorias')

@section('content')
    <h1>Categorias</h1>

    @if (session('success'))
        <p class="alerta alerta-sucesso">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="alerta alerta-erro">{{ session('error') }}</p>
    @endif

    {{-- Criar: só Gestor ou Administrador --}}
    @can('gerir-equipamentos')
        <p><a href="{{ route('categorias.create') }}" class="btn btn-primary">Nova Categoria</a></p>
    @endcan

    <div class="card-grid">
        @forelse ($categorias as $categoria)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $categoria->nome }}</h5>
                    <p class="card-text">{{ $categoria->descricao }}</p>
                    <p class="card-text text-muted">Equipamentos: {{ $categoria->equipamentos_count }}</p>

                    {{-- Editar/Eliminar: só Gestor ou Administrador --}}
                    @can('gerir-equipamentos')
                        <div class="card-acoes">
                            <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-primary">Editar</a>

                            <form method="POST" action="{{ route('categorias.destroy', $categoria) }}"
                                  onsubmit="return confirm('Eliminar esta categoria?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>
        @empty
            <p>Ainda não há categorias.</p>
        @endforelse
    </div>
@endsection
