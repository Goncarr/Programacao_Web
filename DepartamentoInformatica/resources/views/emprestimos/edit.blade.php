@extends('layout.main')

@section('title', 'Editar Empréstimo')

@section('content')
    <a href="{{ route('emprestimos.show', $emprestimo) }}" class="link-voltar">&larr; Voltar ao empréstimo</a>

    <h1>Editar Empréstimo #{{ $emprestimo->id_emprestimo }}</h1>

    <form method="POST" action="{{ route('emprestimos.update', $emprestimo) }}">
        @csrf
        @method('PUT')
        <div class="form-grupo">
            <label for="data_levantamento">Data de levantamento</label>
            <input type="date" id="data_levantamento" name="data_levantamento"
                   value="{{ old('data_levantamento', $emprestimo->data_levantamento) }}">
            @error('data_levantamento') <small class="erro">{{ $message }}</small> @enderror
        </div>

        <div class="form-grupo">
            <label for="data_devolucao">Data de devolução</label>
            <input type="date" id="data_devolucao" name="data_devolucao"
                   value="{{ old('data_devolucao', $emprestimo->data_devolucao) }}">
            @error('data_devolucao') <small class="erro">{{ $message }}</small> @enderror
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('emprestimos.show', $emprestimo) }}" class="btn btn-secundario">Cancelar</a>
        </div>
    </form>
@endsection
