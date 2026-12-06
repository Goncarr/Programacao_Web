@extends('layout.main')

@section('title', $equipamento->nome)

@section('content')
    <a href="{{ route('equipamentos.index') }}" class="link-voltar">&larr; Voltar aos equipamentos</a>

    <div class="detalhe detalhe-largo">
        <div class="detalhe-cabecalho">
            <h1>{{ $equipamento->nome }}</h1>
        </div>

        <dl class="detalhe-lista">
            <div class="detalhe-item">
                <dt>Código</dt>
                <dd>{{ $equipamento->codigo }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Categoria</dt>
                <dd>{{ $equipamento->categoria->nome ?? '—' }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Estado</dt>
                <dd>{{ $equipamento->estado }}</dd>
            </div>
            <div class="detalhe-item">
                <dt>Localização</dt>
                <dd>{{ $equipamento->localizacao }}</dd>
            </div>
            <div class="detalhe-item detalhe-item-largo">
                <dt>Descrição</dt>
                <dd>{{ $equipamento->descricao }}</dd>
            </div>
        </dl>

        <div class="detalhe-acoes">
            @can('gerir-equipamentos')
                <a href="{{ route('equipamentos.edit', $equipamento) }}" class="btn btn-primary">Editar</a>
            @endcan
            <a href="{{ route('equipamentos.index') }}" class="btn btn-secundario">Voltar</a>
        </div>
    </div>
@endsection
