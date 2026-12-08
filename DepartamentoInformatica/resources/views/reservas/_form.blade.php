<div class="form-row">
    <div class="form-group">
        <label for="data_inicio">Data início</label>
        <input type="date" id="data_inicio" name="data_inicio" class="form-control"
               value="{{ old('data_inicio', $reserva->data_inicio?->format('Y-m-d')) }}">
        @error('data_inicio')
        <small class="erro">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="data_fim">Data fim</label>
        <input type="date" id="data_fim" name="data_fim" class="form-control"
               value="{{ old('data_fim', $reserva->data_fim?->format('Y-m-d')) }}">
        @error('data_fim')
        <small class="erro">{{ $message }}</small>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="user_id">Utilizador</label>
    <select id="user_id" name="user_id" class="form-control">
        <option value="">-- escolher --</option>
        @foreach ($utilizadores as $u)
            <option value="{{ $u->id_utilizador }}"
                @selected(old('user_id', $reserva->user_id) == $u->id_utilizador)>
                {{ $u->name }}
            </option>
        @endforeach
    </select>
    @error('user_id')
    <small class="erro">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="equipamento">Equipamento</label>
    @php
        $selecionado = old('equipamentos.0', $reserva->equipamentos->first()?->id_equipamento);
    @endphp
    <select id="equipamento" name="equipamentos[]" class="form-control">
        <option value="">-- escolher --</option>
        @foreach ($equipamentos as $eq)
            <option value="{{ $eq->id_equipamento }}" @selected($selecionado == $eq->id_equipamento)>
                {{ $eq->nome }}
            </option>
        @endforeach
    </select>
    @foreach ($errors->get('equipamentos') as $erro)
        <small class="erro">{{ $erro }}</small>
    @endforeach
    @error('equipamentos.*')
    <small class="erro">{{ $message }}</small>
    @enderror
</div>

<div class="form-group">
    <label for="id_emprestimo">Empréstimo</label>
    <select id="id_emprestimo" name="id_emprestimo" class="form-control">
        <option value="">-- escolher --</option>
        @foreach ($emprestimos as $e)
            <option value="{{ $e->id_emprestimo }}"
                @selected(old('id_emprestimo', $reserva->id_emprestimo) == $e->id_emprestimo)>
                #{{ $e->id_emprestimo }}
                @if ($e->data_levantamento)
                    ({{ $e->data_levantamento }} → {{ $e->data_devolucao ?? '?' }})
                @else
                    (sem datas)
                @endif
            </option>
        @endforeach
    </select>
    @error('id_emprestimo')
    <small class="erro">{{ $message }}</small>
    @enderror
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ route('reservas.index') }}" class="btn btn-secondary">Cancelar</a>
</div>
