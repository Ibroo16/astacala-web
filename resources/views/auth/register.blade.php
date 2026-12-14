@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="container">
    <div class="auth">
        <div class="panel auth__panel">
            <h1 class="panel__title">Daftar Akun</h1>
            <p class="muted center">Bergabung dan kelola kartu boardgame.</p>

            <form method="POST" action="{{ route('register') }}" class="form">
                @csrf

                <label class="field">
                    <span>Nama</span>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                    @error('name') <small class="error">{{ $message }}</small> @enderror
                </label>

                <label class="field">
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                    @error('email') <small class="error">{{ $message }}</small> @enderror
                </label>

                <label class="field">
                    <span>Password <em class="muted">(min. 8 karakter)</em></span>
                    <input type="password" name="password" required autocomplete="new-password">
                    @error('password') <small class="error">{{ $message }}</small> @enderror
                </label>

                <label class="field">
                    <span>Ulangi Password</span>
                    <input type="password" name="password_confirmation" required autocomplete="new-password">
                </label>

                <button type="submit" class="btn btn--gold btn--block">Daftar</button>
            </form>

            <p class="center auth__switch">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
