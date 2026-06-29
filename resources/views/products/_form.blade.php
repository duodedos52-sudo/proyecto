<div class="form-grid">
    <div class="field">
        <label for="code">Código / SKU *</label>
        <input type="text" id="code" name="code" value="{{ old('code', $product->code ?? '') }}" required>
        @error('code') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="name">Nombre del producto *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required>
        @error('name') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="price">Precio *</label>
        <input type="number" step="0.01" min="0" id="price" name="price" value="{{ old('price', $product->price ?? '') }}" required>
        @error('price') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field">
        <label for="stock">Stock inicial *</label>
        <input type="number" min="0" id="stock" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required>
        @error('stock') <span class="err">{{ $message }}</span> @enderror
    </div>
    <div class="field full">
        <label for="category_id">Categoría</label>
        <select id="category_id" name="category_id">
            <option value="">Sin categoría</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="field full">
        <label for="description">Descripción</label>
        <textarea id="description" name="description" placeholder="Detalles del producto…">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
    <div class="field full">
        <label>Imagen del producto</label>
        <label class="dropzone" for="image" id="dropzone">
            <div class="ph-icon">🖼️</div>
            <div id="dz-text">Haz clic para subir una imagen (JPG, PNG, WEBP · máx 4 MB)</div>
            <img id="preview" class="preview" alt="">
        </label>
        <input type="file" id="image" name="image" accept="image/*" style="display:none;">
        @error('image') <span class="err">{{ $message }}</span> @enderror
    </div>
</div>

@push('scripts')
<script>
    const input = document.getElementById('image');
    const preview = document.getElementById('preview');
    const dzText = document.getElementById('dz-text');
    @if(!empty($product->image))
        preview.src = "{{ $product->image_url }}";
        preview.style.display = 'inline-block';
        dzText.textContent = 'Imagen actual — haz clic para cambiarla';
    @endif
    input.addEventListener('change', e => {
        const file = e.target.files[0];
        if (!file) return;
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'inline-block';
        dzText.textContent = file.name;
    });
</script>
@endpush
