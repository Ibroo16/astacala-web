@extends('layouts.app')

@section('title', 'Edit ' . $card->name)

@section('content')
<div class="container container--narrow">
    <div class="panel">
        <h1 class="panel__title">Edit Kartu</h1>

        <form method="POST" action="{{ route('cards.update', $card) }}" enctype="multipart/form-data" class="form">
            @csrf
            @method('PUT')
            @include('cards._form')

            <div class="actions">
                <button type="submit" class="btn btn--gold">Simpan Perubahan</button>
                <a href="{{ route('cards.show', $card) }}" class="btn btn--ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
