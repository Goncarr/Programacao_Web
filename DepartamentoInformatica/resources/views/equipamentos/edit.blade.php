@extends('layout.main')

@section('title', 'Editar Equipamento')

@section('content')
    <h1>Editar Equipamento</h1>

    <form method="POST" action="{{ route('equipamentos.update', $equipamento) }}">
        @csrf
        @method('PUT')
        @include('equipamentos._form')

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('equipamentos.index') }}" class="btn btn-primary">Cancelar</a>
        </div>
    </form>
@endsection
