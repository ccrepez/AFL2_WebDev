@extends('layouts.app')
@section('title', 'Daftar | Divija')

@section('content')
    <section class="section">
        <div class="wrap">
            <div class="auth-card">
                <h1 class="display">Daftar</h1>
                <p class="lead">Buat akun Divija baru.</p>

                <form action="{{ route('register') }}" method="POST" class="form">
                    @csrf

                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required>
                    @error('name') <p class="error">{{ $message }}</p> @enderror

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                    @error('email') <p class="error">{{ $message }}</p> @enderror

                    <label for="password">Password</label>
                    <div class="password-field">
                        <input type="password" id="password" name="password" autocomplete="new-password" required>
                        <button type="button" class="password-toggle" aria-label="Tampilkan password" aria-pressed="false">@include('partials.icon', ['name' => 'eye'])@include('partials.icon', ['name' => 'eye-off'])</button>
                    </div>
                    <small>Minimal 8 karakter.</small>
                    @error('password') <p class="error">{{ $message }}</p> @enderror

                    <label for="password_confirmation">Ulangi password</label>
                    <div class="password-field">
                        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                        <button type="button" class="password-toggle" aria-label="Tampilkan password" aria-pressed="false">@include('partials.icon', ['name' => 'eye'])@include('partials.icon', ['name' => 'eye-off'])</button>
                    </div>

                    <button type="submit" class="btn">Daftar</button>
                </form>

                <p class="auth-card__switch">Sudah punya akun? <a href="{{ route('login') }}" class="text-link">Masuk</a></p>
            </div>
        </div>
    </section>
@endsection
