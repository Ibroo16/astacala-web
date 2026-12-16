@extends('layouts.app')

@section('title', $id ? 'Edit Misi' : 'Tambah Misi')

@section('content')
<div class="container container--narrow" data-page="mission-form" data-id="{{ $id }}" data-back="{{ route('panel.missions') }}">
    @include('panel._nav')

    <div class="panel">
        <h1 class="panel__title">{{ $id ? 'Edit Misi' : 'Tambah Misi' }}</h1>

        <form class="form" novalidate>
            <div class="alert alert--error" data-form-alert hidden></div>

            <div class="form-row">
                <label class="field field--sm">
                    <span>Pos</span>
                    <input type="number" name="pos" min="0" max="50" required placeholder="1">
                    <small class="error" data-error-for="pos"></small>
                </label>
                <label class="field field--grow">
                    <span>Judul Misi</span>
                    <input type="text" name="title" maxlength="100" required placeholder="contoh: Kabut Pekat">
                    <small class="error" data-error-for="title"></small>
                </label>
            </div>

            <div class="form-row">
                <label class="field field--grow">
                    <span>Kategori</span>
                    <select name="category" required data-options="mission_categories"></select>
                    <small class="error" data-error-for="category"></small>
                </label>
                <label class="field field--grow">
                    <span>Interaksi AR</span>
                    <select name="ar_type" data-options="ar_types" data-empty="— tanpa AR —"></select>
                    <small class="error" data-error-for="ar_type"></small>
                </label>
            </div>

            <label class="field">
                <span>Cerita / Penjelasan</span>
                <textarea name="description" rows="3" maxlength="2000" required></textarea>
                <small class="error" data-error-for="description"></small>
            </label>

            <label class="field">
                <span>Cara Menyelesaikan</span>
                <textarea name="objective" rows="2" maxlength="2000" placeholder="contoh: Pindai kode QR dan pecahkan teka-tekinya."></textarea>
                <small class="error" data-error-for="objective"></small>
            </label>

            <label class="field">
                <span>Hadiah / Akibat</span>
                <textarea name="reward" rows="2" maxlength="1000" placeholder="contoh: Story/Clue Card kedua."></textarea>
                <small class="error" data-error-for="reward"></small>
            </label>

            <div class="form-row">
                <label class="field field--sm">
                    <span>Biaya Stamina</span>
                    <input type="number" name="stamina_cost" min="0" max="10" placeholder="0">
                    <small class="error" data-error-for="stamina_cost"></small>
                </label>
                <label class="field field--grow">
                    <span>Kartu Terkait</span>
                    <select name="card_id" data-options="cards" data-empty="— tidak ada —"></select>
                    <small class="error" data-error-for="card_id"></small>
                </label>
            </div>

            <label class="field">
                <span>Story/Clue Card yang didapat <em class="muted">(kalau misi berhasil)</em></span>
                <select name="clue_card_id" data-options="clue_cards" data-empty="— tidak memberi clue card —"></select>
                <small class="error" data-error-for="clue_card_id"></small>
            </label>

            <div class="form-row form-row--checks">
                <label class="check"><input type="checkbox" name="gives_clue" value="1"><span>Memberi Story/Clue Card</span></label>
                <label class="check"><input type="checkbox" name="is_active" value="1" checked><span>Aktif (tampil di aplikasi mobile)</span></label>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn--gold" data-submit>{{ $id ? 'Simpan Perubahan' : 'Simpan Misi' }}</button>
                <a href="{{ route('panel.missions') }}" class="btn btn--ghost">Batal</a>
                @if ($id)
                    <button type="button" class="btn btn--red push-right" data-delete="/missions/{{ $id }}" data-redirect="{{ route('panel.missions') }}">Hapus Misi</button>
                @endif
            </div>
            <p class="muted small api-note">Disimpan lewat <code>{{ $id ? 'PUT /api/missions/'.$id : 'POST /api/missions' }}</code></p>
        </form>
    </div>
</div>
@include('panel._scripts')
@endsection
