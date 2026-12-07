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

    <form method="GET" action="{{ route('equipamentos.index') }}" class="form-pesquisa">
        <div class="form-grupo">
            <label for="q">Pesquisar</label>
            <input type="text" id="q" name="q" value="{{ $pesquisa }}" placeholder="Nome, código ou localização">
        </div>

        <div class="form-grupo">
            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria">
                <option value="">Todas</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id_categoria }}"
                        @selected((string) $idCategoria === (string) $categoria->id_categoria)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-grupo">
            <label for="estado">Estado</label>
            <select id="estado" name="estado">
                <option value="">Todos</option>
                @foreach ($estados as $opcao)
                    <option value="{{ $opcao }}" @selected($estado === $opcao)>{{ $opcao }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Pesquisar</button>
            @if ($pesquisa || $idCategoria || $estado)
                <a href="{{ route('equipamentos.index') }}" class="btn btn-secundario">Limpar</a>
            @endif
        </div>
    </form>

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
            <p>{{ ($pesquisa || $idCategoria || $estado) ? 'Nenhum equipamento corresponde à pesquisa.' : 'Ainda não há equipamentos.' }}</p>
        @endforelse
    </div>
@endsection
