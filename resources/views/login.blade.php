@extends('layouts.app')
@section('title', 'Login Admin | Divija')

@section('content')
    <section class="section">
        <div class="wrap">
            <div class="auth-card">
                <p class="eyebrow">Khusus admin</p>
                <h1 class="display">Login Admin</h1>
                <p class="lead">Masuk untuk mengelola data Divija.</p>

                <form action="/login" method="POST" class="form">
                    @csrf

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username">
                    @error('email') <p class="error">{{ $message }}</p> @enderror

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="current-password">
                    @error('password') <p class="error">{{ $message }}</p> @enderror

                    <button type="submit" class="btn">Login</button>
                </form>
            </div>
        </div>
    </section>
@endsection
