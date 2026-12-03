@extends('layouts.app')
@section('title', 'Login Admin | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <h1>Login Admin</h1>
            <p class="lead">Masuk untuk mengelola data Divija.</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <form action="/login" method="POST" class="form">
                @csrf

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}">
                @error('email') <p class="error">{{ $message }}</p> @enderror

                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                @error('password') <p class="error">{{ $message }}</p> @enderror

                <button type="submit" class="btn">Login</button>
            </form>
        </div>
    </section>
@endsection
