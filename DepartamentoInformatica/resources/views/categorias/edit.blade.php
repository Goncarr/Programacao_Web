@extends('layout.main')

@section('title', 'Editar Categoria')

@section('content')
    <h1>Editar Categoria</h1>

    <form method="POST" action="{{ route('categorias.update', $categoria) }}">
        @csrf
        @method('PUT')
        @include('categorias._form')

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('categorias.index') }}" class="btn btn-primary">Cancelar</a>
        </div>
    </form>
@endsection
