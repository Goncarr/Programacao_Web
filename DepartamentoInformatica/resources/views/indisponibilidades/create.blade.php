@extends('layout.main')

@section('title', 'Criar Indisponibilidade')

@section('content')
    <a href="{{ route('indisponibilidades.index') }}" class="link-voltar">&larr; Voltar às indisponibilidades</a>

    <h1>Criar Indisponibilidade</h1>

    <form method="POST" action="{{ route('indisponibilidades.store') }}">
        @csrf
        <div class="form-grupo">
            <label for="id_equipamento">Equipamento</label>
            <select id="id_equipamento" name="id_equipamento">
                <option value="">— Escolher —</option>
                @foreach ($equipamentos as $equipamento)
                    <option value="{{ $equipamento->id_equipamento }}"
                        @selected((string) old('id_equipamento', $indisponibilidade->id_equipamento) === (string) $equipamento->id_equipamento)>
                        {{ $equipamento->codigo }} — {{ $equipamento->nome }}
                    </option>
                @endforeach
            </select>
            @error('id_equipamento') <small class="erro">{{ $message }}</small> @enderror
        </div>

        <div class="form-grupo">
            <label for="data_inicio">Data de início</label>
            <input type="date" id="data_inicio" name="data_inicio"
                   value="{{ old('data_inicio', $indisponibilidade->data_inicio?->format('Y-m-d')) }}">
            @error('data_inicio') <small class="erro">{{ $message }}</small> @enderror
        </div>

        <div class="form-grupo">
            <label for="data_fim">Data de fim</label>
            <input type="date" id="data_fim" name="data_fim"
                   value="{{ old('data_fim', $indisponibilidade->data_fim?->format('Y-m-d')) }}">
            @error('data_fim') <small class="erro">{{ $message }}</small> @enderror
        </div>

        <div class="form-grupo">
            <label for="motivo">Motivo</label>
            <input type="text" id="motivo" name="motivo" maxlength="255"
                   placeholder="Ex.: manutenção, avaria, calibração"
                   value="{{ old('motivo', $indisponibilidade->motivo) }}">
            @error('motivo') <small class="erro">{{ $message }}</small> @enderror
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Criar</button>
            <a href="{{ route('indisponibilidades.index') }}" class="btn btn-secundario">Cancelar</a>
        </div>
    </form>
@endsection
