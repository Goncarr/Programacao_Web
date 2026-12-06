@extends('layout.main')

@section('title', 'Criar Empréstimo')

@section('content')
    <a href="{{ route('emprestimos.index') }}" class="link-voltar">&larr; Voltar aos empréstimos</a>

    <h1>Criar Empréstimo</h1>

    <form method="POST" action="{{ route('emprestimos.store') }}">
        @csrf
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

        <div class="form-grupo">
            <label for="id_reserva">Data de devolução</label>
            <input type="number" id="id_reserva" name="id_reserva"
                   value="{{ old('id_reserva', $emprestimo->data_devolucao) }}">
            @error('data_devolucao') <small class="erro">{{ $message }}</small> @enderror
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Criar</button>
            <a href="{{ route('emprestimos.index') }}" class="btn btn-secundario">Cancelar</a>
        </div>
    </form>
@endsection
