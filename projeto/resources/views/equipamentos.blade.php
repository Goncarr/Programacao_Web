@extends('layout.main')

@section('title', 'Equipamentos')

@section('content')
    @php
        $equipamentos = [
            ['nome' => 'Portátil Dell', 'descricao' => 'Portátil para trabalhos e apresentações.', 'categoria' => 'Computadores', 'quantidade' => 5, 'estado' => 'Disponível'],
            ['nome' => 'Câmara Canon', 'descricao' => 'Câmara fotográfica com tripé incluído.', 'categoria' => 'Fotografia', 'quantidade' => 2, 'estado' => 'Disponível'],
            ['nome' => 'Projetor Epson', 'descricao' => 'Projetor portátil com cabo HDMI.', 'categoria' => 'Projeção', 'quantidade' => 3, 'estado' => 'Indisponível'],
            ['nome' => 'Microfone USB', 'descricao' => 'Microfone para gravações e aulas online.', 'categoria' => 'Áudio', 'quantidade' => 4, 'estado' => 'Disponível'],
        ];
    @endphp

    <h1>Equipamentos</h1>

    <div class="card-grid">
        @foreach ($equipamentos as $equipamento)
            <div class="card">
                <div class="equipamento-img"></div>
                <div class="card-body">
                    <h5 class="card-title">{{ $equipamento['nome'] }}</h5>
                    <p class="card-text">{{ $equipamento['descricao'] }}</p>
                    <p class="card-text">Categoria: {{ $equipamento['categoria'] }}</p>
                    <p class="card-text">Estado: {{ $equipamento['estado'] }}</p>
                    <p class="card-text text-muted">Quantidade: {{ $equipamento['quantidade'] }}</p>
                    <a href="#" class="btn btn-primary">Informações do Equipamento</a>
                </div>
            </div>
        @endforeach
    </div>
@endsection

