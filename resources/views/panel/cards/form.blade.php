@extends('layouts.app')

@section('title', $id ? 'Edit Kartu' : 'Tambah Kartu')

@section('content')
<div class="container container--narrow" data-page="card-form" data-id="{{ $id }}" data-back="{{ route('panel.cards') }}">
    @include('panel._nav')

    <div class="panel">
        <h1 class="panel__title">{{ $id ? 'Edit Kartu' : 'Tambah Kartu' }}</h1>

        <form class="form" novalidate>
            <div class="alert alert--error" data-form-alert hidden></div>

            <div class="form-grid">
                <div class="form-col">
                    <div class="field">
                        <span>Jenis Kartu</span>
                        <div class="type-picker">
                            @foreach (\App\Models\Card::TYPES as $key => $label)
                                <label class="type-picker__opt type-picker__opt--{{ $key }}">
                                    <input type="radio" name="type" value="{{ $key }}" {{ $key === 'item' ? 'checked' : '' }}>
                                    <span>{{ ucfirst($key) }}</span>
                                </label>
                            @endforeach
                        </div>
                        <small class="error" data-error-for="type"></small>
                    </div>

                    <label class="field">
                        <span>Nama Kartu</span>
                        <input type="text" name="name" maxlength="100" required placeholder="contoh: Sepatu Gunung Kilat">
                        <small class="error" data-error-for="name"></small>
                    </label>

                    <label class="field" data-show="item place">
                        <span>Rarity (bintang)</span>
                        <select name="rarity">
                            <option value="">— tanpa bintang —</option>
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}">{{ str_repeat('★', $i) }} ({{ $i }})</option>
                            @endfor
                        </select>
                        <small class="error" data-error-for="rarity"></small>
                    </label>

                    <label class="field">
                        <span data-label-character="Guide (penjelasan karakter)" data-label-clue="Isi cerita / petunjuk" data-label-default="Penjelasan">Penjelasan</span>
                        <textarea name="description" rows="3" maxlength="2000" required placeholder="Deskripsi singkat kartu"></textarea>
                        <small class="error" data-error-for="description"></small>
                    </label>

                    <label class="field" data-show="character">
                        <span>Nama Special Ability</span>
                        <input type="text" name="ability" maxlength="100" placeholder="contoh: Navigator Jalur Curam">
                        <small class="error" data-error-for="ability"></small>
                    </label>

                    <label class="field">
                        <span data-label-character="Isi Special Ability" data-label-default="Efek">Efek</span>
                        <textarea name="effect" rows="3" maxlength="2000" placeholder="contoh: Maju 1 langkah."></textarea>
                        <small class="error" data-error-for="effect"></small>
                    </label>

                    <label class="field" data-show="clue">
                        <span>Urutan Clue</span>
                        <select name="clue_number">
                            <option value="">— pilih —</option>
                            @for ($i = 1; $i <= 3; $i++)
                                <option value="{{ $i }}">Clue {{ $i }} dari 3</option>
                            @endfor
                        </select>
                        <small class="error" data-error-for="clue_number"></small>
                    </label>

                    <label class="field" data-show="action">
                        <span>Biaya Stamina</span>
                        <input type="number" name="stamina_cost" min="0" max="10" placeholder="contoh: 1">
                        <small class="error" data-error-for="stamina_cost"></small>
                    </label>
                </div>

                <div class="form-col form-col--img">
                    <div class="field">
                        <span>Gambar Kartu <em class="muted">(jpg/png/webp, maks 2 MB)</em></span>
                        <div class="img-preview">
                            <img data-preview src="{{ asset('images/cards/card-back.jpg') }}" alt="Pratinjau gambar">
                        </div>
                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                        <small class="error" data-error-for="image"></small>
                        <label class="check" data-remove-image hidden>
                            <input type="checkbox" name="remove_image" value="1">
                            <span>Hapus gambar saat ini</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn--gold" data-submit>{{ $id ? 'Simpan Perubahan' : 'Simpan Kartu' }}</button>
                <a href="{{ route('panel.cards') }}" class="btn btn--ghost">Batal</a>
                @if ($id)
                    <button type="button" class="btn btn--red push-right" data-delete="/cards/{{ $id }}" data-redirect="{{ route('panel.cards') }}">Hapus Kartu</button>
                @endif
            </div>
            <p class="muted small api-note">Disimpan lewat <code>{{ $id ? 'PUT /api/cards/'.$id : 'POST /api/cards' }}</code></p>
        </form>
    </div>
</div>
@include('panel._scripts')
@endsection
