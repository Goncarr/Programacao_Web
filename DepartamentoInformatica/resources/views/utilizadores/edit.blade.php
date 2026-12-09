@extends('layout.main')

@section('title', 'Editar Utilizador')

@section('content')
    <a href="{{ route('utilizadores.index') }}" class="link-voltar">&larr; Voltar aos utilizadores</a>

    <h1>Editar Utilizador # {{$utilizador->id_utilizador}}</h1>

    @if ($errors->any())
        <div class="alerta alerta-erro">Corrija os erros assinalados abaixo.</div>
    @endif

    <form method="POST" action="{{ route('utilizadores.update', $utilizador->id_utilizador) }}">
        @csrf
        @method('PUT')
        <div class="form-grupo">
            <label for="name">Nome</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $utilizador->name) }}">
            @error('name') <span class="erro">{{ $message }}</span> @enderror
        </div>

        <div class="form-grupo">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email', $utilizador->email) }}">
            @error('email') <span class="erro">{{ $message }}</span> @enderror
        </div>

        <div class="form-grupo">
            <label for="telefone">Telefone</label>
            <input type="tel" id="telefone" name="telefone"
                   value="{{ old('telefone', $utilizador->telefone) }}">
            @error('telefone') <span class="erro">{{ $message }}</span> @enderror
        </div>

        <div class="form-grupo">
            <label for="password">Palavra passe</label>
            <input type="password" id="password" name="password"
                   value="" placeholder="Deixe em branco para manter a atual"
                   autocomplete="new-password">
            @error('password') <span class="erro">{{ $message }}</span> @enderror
        </div>

        <div class="form-grupo">
            <label for="role">Role</label>
            <select id="role" name="role">
                @foreach (['Utilizador', 'Gestor', 'Administrador'] as $role)
                    <option value="{{ $role }}" @selected(old('role', $utilizador->role) === $role)>{{ $role }}</option>
                @endforeach
            </select>
            @error('role') <span class="erro">{{ $message }}</span> @enderror
        </div>

        <div class="form-acoes">
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="{{ route('utilizadores.index') }}" class="btn btn-secundario">Cancelar</a>
        </div>
    </form>
@endsection
