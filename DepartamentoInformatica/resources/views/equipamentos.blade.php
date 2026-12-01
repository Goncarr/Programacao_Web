@extends('layout.main')

@section('title', 'Equipamentos')

@section('content')
    <h1>Equipamentos</h1>

    <div class="card-grid">
        @forelse ($equipamentos as $equipamento)
            <div class="card">
                <div class="equipamento-img"></div>
                <div class="card-body">
                    <h5 class="card-title">{{ $equipamento->nome }}</h5>
                    <p class="card-text">{{ $equipamento->descricao }}</p>
                    <p class="card-text">Categoria: {{ $equipamento->categoria->nome ?? '-' }}</p>
                    <p class="card-text">Estado: {{ $equipamento->estado }}</p>
                    <a href="#" class="btn btn-primary">Informações do Equipamento</a>
                </div>
            </div>
        @empty
            <p>Ainda não há equipamentos.</p>
        @endforelse
    </div>
@endsection
