@extends('layout.main')

@section('title', 'Equipamentos')

@section('content')
    <h1>Equipamentos</h1>

    @if (session('success'))
        <p class="alerta alerta-sucesso">{{ session('success') }}</p>
    @endif
    @if (session('error'))
        <p class="alerta alerta-erro">{{ session('error') }}</p>
    @endif

    @can('gerir-equipamentos')
        <p><a href="{{ route('equipamentos.create') }}" class="btn btn-primary">Novo Equipamento</a></p>
    @endcan

    <div class="card-grid">
        @forelse ($equipamentos as $equipamento)
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $equipamento->nome }}</h5>
                    <p class="card-text">{{ \Illuminate\Support\Str::limit($equipamento->descricao, 100) }}</p>
                    <p class="card-text text-muted">Código: {{ $equipamento->codigo }}</p>
                    <p class="card-text text-muted">Categoria: {{ $equipamento->categoria->nome ?? '—' }}</p>
                    <p class="card-text text-muted">Estado: {{ $equipamento->estado }}</p>

                    <div class="card-acoes">
                        <a href="{{ route('equipamentos.show', $equipamento) }}" class="btn btn-primary">Ver</a>

                        @can('gerir-equipamentos')
                            <a href="{{ route('equipamentos.edit', $equipamento) }}" class="btn btn-primary">Editar</a>
                        @endcan

                        @can('administrar')
                            <form method="POST" action="{{ route('equipamentos.destroy', $equipamento) }}"
                                  onsubmit="return confirm('Eliminar este equipamento?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        @empty
            <p>Ainda não há equipamentos.</p>
        @endforelse
    </div>
@endsection
