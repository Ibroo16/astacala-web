@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="container">
    <div class="auth">
        <div class="panel auth__panel">
            <h1 class="panel__title">Masuk</h1>
            <p class="muted center">Lanjutkan petualanganmu.</p>

            <form method="POST" action="{{ route('login') }}" class="form">
                @csrf

                <label class="field">
                    <span>Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                    @error('email') <small class="error">{{ $message }}</small> @enderror
                </label>

                <label class="field">
                    <span>Password</span>
                    <input type="password" name="password" required autocomplete="current-password">
                    @error('password') <small class="error">{{ $message }}</small> @enderror
                </label>

                <label class="check">
                    <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="btn btn--gold btn--block">Masuk</button>
            </form>

            <p class="center auth__switch">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
