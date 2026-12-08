@extends('layout.main')

@section('title', 'Nova reserva')

@section('content')
    <div class="card form-card">
        <h1>Nova reserva</h1>

        <form action="{{ route('reservas.store') }}" method="POST">
            @csrf
            @include('reservas._form')
        </form>
    </div>
@endsection
