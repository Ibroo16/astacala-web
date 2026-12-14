@php($currentType = old('type', $card->type ?: 'item'))

@if ($errors->any())
    <div class="alert alert--error">Periksa lagi isian yang ditandai merah.</div>
@endif

<div class="form-grid">
    <div class="form-col">
        <div class="field">
            <span>Jenis Kartu</span>
            <div class="type-picker">
                @foreach (\App\Models\Card::TYPES as $key => $label)
                    <label class="type-picker__opt type-picker__opt--{{ $key }}">
                        <input type="radio" name="type" value="{{ $key }}" {{ $currentType === $key ? 'checked' : '' }}>
                        <span>{{ ucfirst($key) }}</span>
                    </label>
                @endforeach
            </div>
            @error('type') <small class="error">{{ $message }}</small> @enderror
        </div>

        <label class="field">
            <span>Nama Kartu</span>
            <input type="text" name="name" value="{{ old('name', $card->name) }}" required maxlength="100"
                   placeholder="contoh: Sepatu Gunung Kilat">
            @error('name') <small class="error">{{ $message }}</small> @enderror
        </label>

        <label class="field" data-show="item place">
            <span>Rarity (bintang)</span>
            <select name="rarity">
                <option value="">— tanpa bintang —</option>
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ (string) old('rarity', $card->rarity) === (string) $i ? 'selected' : '' }}>
                        {{ str_repeat('★', $i) }} ({{ $i }})
                    </option>
                @endfor
            </select>
            @error('rarity') <small class="error">{{ $message }}</small> @enderror
        </label>

        <label class="field">
            <span data-label-character="Guide (penjelasan karakter)" data-label-default="Penjelasan">Penjelasan</span>
            <textarea name="description" rows="3" required maxlength="2000"
                      placeholder="Deskripsi singkat kartu">{{ old('description', $card->description) }}</textarea>
            @error('description') <small class="error">{{ $message }}</small> @enderror
        </label>

        <label class="field" data-show="character">
            <span>Nama Special Ability</span>
            <input type="text" name="ability" value="{{ old('ability', $card->ability) }}" maxlength="100"
                   placeholder="contoh: Navigator Jalur Curam">
            @error('ability') <small class="error">{{ $message }}</small> @enderror
        </label>

        <label class="field">
            <span data-label-character="Isi Special Ability" data-label-default="Efek">Efek</span>
            <textarea name="effect" rows="3" maxlength="2000"
                      placeholder="contoh: Maju 1 langkah.">{{ old('effect', $card->effect) }}</textarea>
            @error('effect') <small class="error">{{ $message }}</small> @enderror
        </label>

        <label class="field" data-show="action">
            <span>Biaya Stamina</span>
            <input type="number" name="stamina_cost" min="0" max="10" value="{{ old('stamina_cost', $card->stamina_cost) }}"
                   placeholder="contoh: 1">
            @error('stamina_cost') <small class="error">{{ $message }}</small> @enderror
        </label>
    </div>

    <div class="form-col form-col--img">
        <div class="field">
            <span>Gambar Kartu <em class="muted">(jpg/png/webp, maks 2 MB)</em></span>
            <div class="img-preview">
                <img id="img-preview" src="{{ $card->image_url }}" alt="Pratinjau gambar">
            </div>
            <input type="file" name="image" id="image-input" accept="image/jpeg,image/png,image/webp">
            @error('image') <small class="error">{{ $message }}</small> @enderror

            @if ($card->exists && $card->image)
                <label class="check">
                    <input type="checkbox" name="remove_image" value="1">
                    <span>Hapus gambar saat ini</span>
                </label>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Tampilkan field sesuai jenis kartu yang dipilih
    (function () {
        const radios = document.querySelectorAll('input[name="type"]');
        function refresh() {
            const type = document.querySelector('input[name="type"]:checked')?.value || 'item';
            document.querySelectorAll('[data-show]').forEach(el => {
                el.style.display = el.dataset.show.split(' ').includes(type) ? '' : 'none';
            });
            document.querySelectorAll('[data-label-default]').forEach(el => {
                el.textContent = (type === 'character' && el.dataset.labelCharacter) || el.dataset.labelDefault;
            });
        }
        radios.forEach(r => r.addEventListener('change', refresh));
        refresh();

        // Pratinjau gambar sebelum upload
        const input = document.getElementById('image-input');
        const preview = document.getElementById('img-preview');
        input?.addEventListener('change', () => {
            const file = input.files[0];
            if (file) preview.src = URL.createObjectURL(file);
        });
    })();
</script>
@endpush
