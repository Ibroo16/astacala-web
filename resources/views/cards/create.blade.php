@extends('layouts.app')

@section('title', 'Tambah Kartu')

@section('content')
<div class="container container--narrow">
    <div class="panel">
        <h1 class="panel__title">Tambah Kartu</h1>

        <form method="POST" action="{{ route('cards.store') }}" enctype="multipart/form-data" class="form">
            @csrf
            @include('cards._form')

            <div class="actions">
                <button type="submit" class="btn btn--gold">Simpan Kartu</button>
                <a href="{{ route('cards.index') }}" class="btn btn--ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
