@extends('layout.main')

@section('title', 'Novo Equipamento')

@section('content')
    <h1>Novo Equipamento</h1>

    <form method="POST" action="{{ route('equipamentos.store') }}">
        @csrf
        @include('equipamentos._form')

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('equipamentos.index') }}" class="btn btn-primary">Cancelar</a>
        </div>
    </form>
@endsection
