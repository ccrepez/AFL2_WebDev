@extends('layouts.app')
@section('title', 'Masuk | Divija')

@section('content')
    <section class="section">
        <div class="wrap">
            <div class="auth-card">
                <h1 class="display">Masuk</h1>
                <p class="lead">Masuk ke akun Divija kamu.</p>

                <form action="{{ route('login') }}" method="POST" class="form" data-login-form>
                    @csrf

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
                    @error('email') <p class="error">{{ $message }}</p> @enderror

                    <label for="password">Password</label>
                    <div class="password-field">
                        <input type="password" id="password" name="password" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" aria-label="Tampilkan password" aria-pressed="false">@include('partials.icon', ['name' => 'eye'])@include('partials.icon', ['name' => 'eye-off'])</button>
                    </div>
                    @error('password') <p class="error">{{ $message }}</p> @enderror

                    <button type="submit" class="btn">Masuk</button>
                </form>

                <p class="auth-card__switch">Belum punya akun? <a href="{{ route('register') }}" class="text-link">Daftar di sini</a></p>
            </div>
        </div>
    </section>

    <div class="login-loading" role="status" hidden>
        <span class="login-loading__spinner" aria-hidden="true"></span>
        <p>Sedang masuk...</p>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const form = document.querySelector('[data-login-form]');
            const loading = document.querySelector('.login-loading');

            form.addEventListener('submit', (event) => {
                event.preventDefault();
                loading.hidden = false;
                setTimeout(() => form.submit(), 900);
            });

            window.addEventListener('pageshow', () => loading.hidden = true);
        })();
    </script>
@endpush
