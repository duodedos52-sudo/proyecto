@php
    $activaActual = old('tarjeta_credito_activa', $cliente->tarjeta_credito_activa ?? false);
@endphp
<div class="form-grid">
    <div class="field">
        <label for="nombre">Nombre *</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $cliente->nombre ?? '') }}" required>
        @error('nombre') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="telefono">Teléfono</label>
        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $cliente->telefono ?? '') }}">
    </div>

    @if (!empty($cliente) && $cliente->email)
        <div class="field full">
            <label>Cuenta propia</label>
            <div class="pill pill-verde" style="width:fit-content;">{{ $cliente->email }} — {{ $cliente->correoVerificado() ? 'correo verificado' : 'correo sin verificar' }}</div>
        </div>
    @endif

    <div class="field full" style="border-top:1px solid var(--borde);padding-top:16px;">
        <label class="flex gap" style="text-transform:none;font-size:14px;color:var(--texto);">
            <input type="hidden" name="tarjeta_credito_activa" value="0">
            <input type="checkbox" id="tarjeta_credito_activa" name="tarjeta_credito_activa" value="1"
                   style="width:auto;" @checked($activaActual) onchange="alCambiarTarjeta(this.checked)">
            Tarjeta de crédito activa <span class="hint">(solo el administrador puede activarla)</span>
        </label>
    </div>

    <div class="field full" id="campo-nivel-credito" style="{{ $activaActual ? '' : 'display:none;' }}">
        <label for="limite_credito">Nivel de crédito</label>
        <select id="limite_credito" name="limite_credito">
            @foreach (\App\Models\Usuario::NIVELES_CREDITO as $nivel)
                <option value="{{ $nivel }}" @selected(old('limite_credito', $cliente->limite_credito ?? 10000) == $nivel)>
                    ${{ number_format($nivel, 0) }}
                </option>
            @endforeach
        </select>
        <span class="hint">Cuánto puede deber como máximo en su tarjeta de crédito (bolsa separada del saldo de débito).</span>
        @error('limite_credito') <span class="err">{{ $message }}</span> @enderror
    </div>
</div>

@push('scripts')
<script>
    function alCambiarTarjeta(activa) {
        document.getElementById('campo-nivel-credito').style.display = activa ? 'block' : 'none';
    }
</script>
@endpush
