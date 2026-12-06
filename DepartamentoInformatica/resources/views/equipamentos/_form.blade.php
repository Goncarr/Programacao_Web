<div class="form-grupo">
    <label for="codigo">Código</label>
    <input type="text" id="codigo" name="codigo" value="{{ old('codigo', $equipamento->codigo ?? '') }}">
    @error('codigo') <small class="erro">{{ $message }}</small> @enderror
</div>

<div class="form-grupo">
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" value="{{ old('nome', $equipamento->nome ?? '') }}">
    @error('nome') <small class="erro">{{ $message }}</small> @enderror
</div>

<div class="form-grupo">
    <label for="descricao">Descrição</label>
    <textarea id="descricao" name="descricao" rows="4">{{ old('descricao', $equipamento->descricao ?? '') }}</textarea>
    @error('descricao') <small class="erro">{{ $message }}</small> @enderror
</div>

<div class="form-grupo">
    <label for="estado">Estado</label>
    <select id="estado" name="estado">
        <option value="">— Escolher —</option>
        @foreach ($estados as $estado)
            <option value="{{ $estado }}" @selected(old('estado', $equipamento->estado ?? '') === $estado)>
                {{ $estado }}
            </option>
        @endforeach
    </select>
    @error('estado') <small class="erro">{{ $message }}</small> @enderror
</div>

<div class="form-grupo">
    <label for="localizacao">Localização</label>
    <input type="text" id="localizacao" name="localizacao" value="{{ old('localizacao', $equipamento->localizacao ?? '') }}">
    @error('localizacao') <small class="erro">{{ $message }}</small> @enderror
</div>

<div class="form-grupo">
    <label for="id_categoria">Categoria</label>
    <select id="id_categoria" name="id_categoria">
        <option value="">— Escolher —</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id_categoria }}"
                @selected((string) old('id_categoria', $equipamento->id_categoria ?? '') === (string) $categoria->id_categoria)>
                {{ $categoria->nome }}
            </option>
        @endforeach
    </select>
    @error('id_categoria') <small class="erro">{{ $message }}</small> @enderror
</div>
