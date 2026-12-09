<form class="admin-recipe-form card card-pad" action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="alert alert-error" role="alert">
            <p>Periksa beberapa bagian sebelum menyimpan:</p>
            <ul class="admin-recipe-form__error-list">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="admin-recipe-form__grid">
        <div class="form-group admin-recipe-form__full">
            <label class="label" for="title">Nama resep</label>
            <input
                class="input"
                id="title"
                name="title"
                type="text"
                value="{{ old('title', $recipe->title) }}"
                maxlength="150"
                autocomplete="off"
                required
            >
            @error('title') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="label" for="category">Kategori <span class="muted">(opsional)</span></label>
            <input
                class="input"
                id="category"
                name="category"
                type="text"
                value="{{ old('category', $recipe->category) }}"
                maxlength="50"
                placeholder="Contoh: Ayam, Sayur, Berkuah"
            >
            @error('category') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="label" for="servings">Jumlah porsi</label>
            <input
                class="input"
                id="servings"
                name="servings"
                type="number"
                value="{{ old('servings', $recipe->servings ?: 2) }}"
                min="1"
                max="255"
                required
            >
            @error('servings') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group admin-recipe-form__full">
            <label class="label" for="description">Cerita resep <span class="muted">(opsional)</span></label>
            <textarea
                class="input"
                id="description"
                name="description"
                rows="4"
                maxlength="10000"
                placeholder="Ceritakan rasa atau hal menarik dari resep ini."
            >{{ old('description', $recipe->description) }}</textarea>
            @error('description') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="label" for="cook_time_minutes">Waktu memasak <span class="muted">(menit, opsional)</span></label>
            <input
                class="input"
                id="cook_time_minutes"
                name="cook_time_minutes"
                type="number"
                value="{{ old('cook_time_minutes', $recipe->cook_time_minutes) }}"
                min="1"
                max="65535"
            >
            @error('cook_time_minutes') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label class="label" for="image">Foto resep <span class="muted">(opsional, maks. 5 MB)</span></label>
            <input
                class="input"
                id="image"
                name="image"
                type="file"
                accept="image/jpeg,image/png,image/webp"
            >
            @error('image') <p class="field-error">{{ $message }}</p> @enderror
            @if ($recipe->image)
                <img
                    class="admin-recipe-form__current-image"
                    src="{{ $recipe->image_url }}"
                    alt="Foto resep saat ini"
                    width="240"
                    height="180"
                >
                <label class="admin-recipe-form__remove-image">
                    <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))>
                    <span>Hapus foto saat ini</span>
                </label>
            @endif
        </div>

        <div class="form-group admin-recipe-form__full">
            <p class="label">Langkah memasak</p>
            <div
                class="admin-recipe-form__steps"
                x-data='{
                    steps: @json($steps),
                    nextKey: @json(count($steps)),
                    init() {
                        const initialSteps = Array.isArray(this.steps) ? this.steps : [];
                        this.steps = initialSteps.map((step, index) => ({
                            key: index,
                            title: step && typeof step.title === "string" ? step.title : "",
                            body: step && typeof step.body === "string" ? step.body : "",
                            duration_minutes: step && step.duration_minutes ? step.duration_minutes : "",
                        }));
                        if (this.steps.length === 0) {
                            this.addStep();
                        }
                        this.nextKey = this.steps.length;
                    },
                    addStep() {
                        this.steps.push({
                            key: this.nextKey++,
                            title: "",
                            body: "",
                            duration_minutes: "",
                        });
                    },
                    removeStep(index) {
                        if (this.steps.length > 1) {
                            this.steps.splice(index, 1);
                        }
                    },
                }'
            >
                <template x-for="(step, index) in steps" :key="step.key">
                    <fieldset class="admin-recipe-form__step">
                        <legend x-text="'Langkah ' + (index + 1)"></legend>
                        <div class="admin-recipe-form__step-grid">
                            <div class="form-group">
                                <label class="label" :for="'step-title-' + step.key">Judul langkah <span class="muted">(opsional)</span></label>
                                <input
                                    class="input"
                                    type="text"
                                    :id="'step-title-' + step.key"
                                    :name="'steps[' + index + '][title]'"
                                    x-model="step.title"
                                    maxlength="150"
                                    placeholder="Contoh: Tumis bumbu"
                                >
                            </div>
                            <div class="form-group">
                                <label class="label" :for="'step-duration-' + step.key">Durasi <span class="muted">(menit, opsional)</span></label>
                                <input
                                    class="input"
                                    type="number"
                                    :id="'step-duration-' + step.key"
                                    :name="'steps[' + index + '][duration_minutes]'"
                                    x-model="step.duration_minutes"
                                    min="1"
                                    max="65535"
                                >
                            </div>
                            <div class="form-group admin-recipe-form__full">
                                <label class="label" :for="'step-body-' + step.key">Instruksi</label>
                                <textarea
                                    class="input"
                                    :id="'step-body-' + step.key"
                                    :name="'steps[' + index + '][body]'"
                                    x-model="step.body"
                                    rows="3"
                                    maxlength="5000"
                                    required
                                    placeholder="Jelaskan apa yang perlu dilakukan."
                                ></textarea>
                            </div>
                        </div>
                        <button
                            class="btn btn-text btn-sm admin-recipe-form__remove-step"
                            type="button"
                            @click="removeStep(index)"
                            :disabled="steps.length === 1"
                        >Hapus langkah</button>
                    </fieldset>
                </template>
                <button class="btn btn-outline btn-sm" type="button" @click="addStep()">Tambah langkah</button>
            </div>
            @error('steps') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group admin-recipe-form__full">
            <label class="admin-recipe-form__publish">
                <input
                    type="checkbox"
                    name="is_published"
                    value="1"
                    @checked((bool) old('is_published', $recipe->exists ? $recipe->is_published : true))
                >
                <span>Tampilkan resep ke publik</span>
            </label>
            <p class="admin-recipe-form__hint">Matikan centang untuk menyimpan sebagai draf.</p>
        </div>
    </div>

    <div class="admin-recipe-form__actions">
        <a class="btn btn-text" href="{{ route('admin.recipes.index') }}">Batal</a>
        <button class="btn btn-primary" type="submit">{{ $isEditing ? 'Simpan perubahan' : 'Simpan resep' }}</button>
    </div>
</form>
