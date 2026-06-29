<div class="form-grid">
    <div class="field">
        <label for="codigo">Código / SKU *</label>
        <input type="text" id="codigo" name="codigo" value="{{ old('codigo', $producto->codigo ?? '') }}" required>
        @error('codigo') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="nombre">Nombre del producto *</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre ?? '') }}" required>
        @error('nombre') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="precio">Precio *</label>
        <input type="number" step="0.01" min="0" id="precio" name="precio" value="{{ old('precio', $producto->precio ?? '') }}" required>
        @error('precio') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="existencias">Existencias iniciales *</label>
        <input type="number" min="0" id="existencias" name="existencias" value="{{ old('existencias', $producto->existencias ?? 0) }}" required>
        @error('existencias') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field full">
        <label for="categoria_id">Categoría</label>
        <select id="categoria_id" name="categoria_id">
            <option value="">Sin categoría</option>
            @foreach ($categorias as $cat)
                <option value="{{ $cat->id }}" @selected(old('categoria_id', $producto->categoria_id ?? '') == $cat->id)>{{ $cat->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="field full">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" placeholder="Detalles del producto…">{{ old('descripcion', $producto->descripcion ?? '') }}</textarea>
    </div>
    <div class="field full">
        <label>Imagen del producto</label>
        <label class="dropzone" for="imagen" id="dropzone">
            <div class="ph-icon">🖼️</div>
            <div id="dz-texto">Haz clic para subir una imagen (JPG, PNG, WEBP · máx 4 MB)</div>
            <img id="vista-previa" class="preview" alt="">
        </label>
        <input type="file" id="imagen" name="imagen" accept="image/*" style="display:none;">
        @error('imagen') <span class="err">{{ $message }}</span> @enderror
    </div>
</div>

@push('scripts')
<script>
    const entrada = document.getElementById('imagen');
    const vistaPrevia = document.getElementById('vista-previa');
    const dzTexto = document.getElementById('dz-texto');
    @if(!empty($producto->imagen))
        vistaPrevia.src = "{{ $producto->url_imagen }}";
        vistaPrevia.style.display = 'inline-block';
        dzTexto.textContent = 'Imagen actual — haz clic para cambiarla';
    @endif
    entrada.addEventListener('change', e => {
        const archivo = e.target.files[0];
        if (!archivo) return;
        vistaPrevia.src = URL.createObjectURL(archivo);
        vistaPrevia.style.display = 'inline-block';
        dzTexto.textContent = archivo.name;
    });
</script>
@endpush
