@extends('layout.main')

@section('title', 'Reservas')

@section('content')
    <h1>Reservas</h1>
    <p>Aqui vão aparecer as reservas feitas pelo utilizador.</p>

    @can('gerir-equipamentos')
        <p>Reservas Disponiveis</p>
    @endcan

    @foreach($reservas as $reserva)

    @endforeach

@endsection
