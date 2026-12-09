<div class="admin-ingredient-form__grid">
    <div class="form-group">
        <label class="label" for="ingredient-name">Nama bahan baku</label>
        <input
            class="input"
            id="ingredient-name"
            name="name"
            type="text"
            value="{{ old('name', isset($ingredient) ? $ingredient->name : '') }}"
            maxlength="120"
            required
        >
        @error('name') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label class="label" for="ingredient-category">Kategori (tag)</label>
        <input
            class="input"
            id="ingredient-category"
            name="category"
            type="text"
            list="ingredient-category-options"
            value="{{ old('category', isset($ingredient) ? $ingredient->category : '') }}"
            maxlength="50"
            placeholder="Contoh: Sayur"
        >
        <datalist id="ingredient-category-options">
            @foreach($categories as $category)
                <option value="{{ $category }}">
            @endforeach
        </datalist>
        @error('category') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label class="label" for="ingredient-unit">Satuan jual</label>
        <input
            class="input"
            id="ingredient-unit"
            name="unit"
            type="text"
            value="{{ old('unit', isset($ingredient) ? $ingredient->unit : '') }}"
            maxlength="30"
            placeholder="Contoh: ikat, kg, bungkus"
            required
        >
        @error('unit') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label class="label" for="ingredient-price">Harga per satuan (Rp)</label>
        <input
            class="input"
            id="ingredient-price"
            name="price"
            type="number"
            min="0"
            max="4294967295"
            step="1"
            value="{{ old('price', isset($ingredient) ? $ingredient->price : '') }}"
            required
        >
        @error('price') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label class="label" for="ingredient-stock">Jumlah stok</label>
        <input
            class="input"
            id="ingredient-stock"
            name="stock"
            type="number"
            min="0"
            max="4294967295"
            step="1"
            value="{{ old('stock', isset($ingredient) ? $ingredient->stock : 0) }}"
            required
        >
        @error('stock') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="form-group">
        <label class="label" for="ingredient-active">Status bahan baku</label>
        <select class="input" id="ingredient-active" name="is_active" required>
            <option value="1" @selected((string) old('is_active', isset($ingredient) ? (int) $ingredient->is_active : 1) === '1')>Aktif</option>
            <option value="0" @selected((string) old('is_active', isset($ingredient) ? (int) $ingredient->is_active : 1) === '0')>Tidak aktif</option>
        </select>
        @error('is_active') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="form-group admin-ingredient-form__image">
        <label class="label" for="ingredient-image">Foto bahan baku</label>
        <input
            class="input"
            id="ingredient-image"
            name="image"
            type="file"
            accept=".jpg,.jpeg,.png,.webp"
        >
        <span class="muted">JPG, PNG, atau WebP. Maksimal 2 MB.</span>
        @if(isset($ingredient))
            <img
                class="admin-ingredient-form__preview"
                src="{{ $ingredient->image_url }}"
                alt="Foto {{ $ingredient->name }}"
                width="96"
                height="96"
            >
        @endif
        @error('image') <p class="field-error">{{ $message }}</p> @enderror
    </div>
</div>
