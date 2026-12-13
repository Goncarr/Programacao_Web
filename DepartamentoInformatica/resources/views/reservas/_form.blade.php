@php
    $hoje = now()->format('Y-m-d');
@endphp

<div class="form-row">
    <div class="form-group">
        <label for="data_inicio">Data início</label>
        <input type="date" id="data_inicio" name="data_inicio" class="form-control"
               min="{{ $hoje }}"
               value="{{ old('data_inicio', $reserva->data_inicio?->format('Y-m-d')) }}">
        @error('data_inicio')
        <small class="erro">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label for="data_fim">Data fim</label>
        <input type="date" id="data_fim" name="data_fim" class="form-control"
               min="{{ old('data_inicio', $reserva->data_inicio?->format('Y-m-d')) ?: $hoje }}"
               value="{{ old('data_fim', $reserva->data_fim?->format('Y-m-d')) }}">
        @error('data_fim')
        <small class="erro">{{ $message }}</small>
        @enderror
    </div>
</div>

{{-- Só o gestor escolhe para quem é a reserva. O utilizador normal reserva sempre
     em seu nome (o controller põe o user_id dele, mesmo que alguém altere o HTML). --}}
@if (auth()->user()->eGestor())
<div class="form-group">
    <label for="user_id">Utilizador</label>

    @can('gerir-equipamentos')
        {{-- Gestor/Administrador: pode escolher qualquer utilizador --}}
        <select id="user_id" name="user_id" class="form-control">
            <option value="">-- escolher --</option>
            @foreach ($utilizadores as $u)
                <option value="{{ $u->id_utilizador }}"
                    @selected(old('user_id', $reserva->user_id) == $u->id_utilizador)>
                    {{ $u->name }}
                </option>
            @endforeach
        </select>
    @else
        {{-- Utilizador normal: a reserva fica sempre em nome dele --}}
        <input type="text" id="user_id" class="form-control" value="{{ auth()->user()->name }}" disabled>
        <input type="hidden" name="user_id" value="{{ auth()->user()->id_utilizador }}">
    @endcan

    @error('user_id')
    <small class="erro">{{ $message }}</small>
    @enderror
</div>
@else
<div class="form-group">
    <label>Utilizador</label>
    <p class="form-control">{{ auth()->user()->name }}</p>
</div>
@endif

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

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Guardar</button>
    <a href="{{ route('reservas.index') }}" class="btn btn-secondary">Cancelar</a>
</div>

<script>
    // Ao escolher a data de início, a data de fim não pode ser anterior a ela
    document.getElementById('data_inicio').addEventListener('change', function () {
        const fim = document.getElementById('data_fim');
        fim.min = this.value;
        if (fim.value && fim.value < this.value) {
            fim.value = this.value;
        }
    });
</script>
