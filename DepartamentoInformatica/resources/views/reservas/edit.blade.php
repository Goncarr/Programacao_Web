@extends('layout.main')

@section('title', 'Editar reserva')

@section('content')
    <div class="card form-card">
        <h1>Editar reserva #{{ $reserva->id_reserva }}</h1>

        <form action="{{ route('reservas.update', $reserva) }}" method="POST">
            @csrf
            @method('PUT')
            @include('reservas._form')
        </form>
    </div>
@endsection
