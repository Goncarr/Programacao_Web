@extends('layout.main')

@section('title', 'Nova Categoria')

@section('content')
    <h1>Nova Categoria</h1>

    <form method="POST" action="{{ route('categorias.store') }}">
        @csrf
        @include('categorias._form')

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('categorias.index') }}" class="btn btn-primary">Cancelar</a>
        </div>
    </form>
@endsection
