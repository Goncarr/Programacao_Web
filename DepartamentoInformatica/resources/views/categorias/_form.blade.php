<div class="form-grupo">
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" value="{{ old('nome', $categoria->nome ?? '') }}">
    @error('nome') <small class="erro">{{ $message }}</small> @enderror
</div>

<div class="form-grupo">
    <label for="descricao">Descrição</label>
    <input type="text" id="descricao" name="descricao" value="{{ old('descricao', $categoria->descricao ?? '') }}">
    @error('descricao') <small class="erro">{{ $message }}</small> @enderror
</div>
