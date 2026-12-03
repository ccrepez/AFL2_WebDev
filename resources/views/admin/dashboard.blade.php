@extends('layouts.app')
@section('title', 'Admin | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <h1>Halaman Admin</h1>
            <p class="lead">Selamat datang, {{ auth()->user()->name }}.</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <div class="actions">
                <a href="{{ route('flavors.index') }}" class="btn">Kelola Rasa Produk</a>
                <a href="{{ route('galleries.index') }}" class="btn">Kelola Galeri</a>

                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn btn--ghost">Logout</button>
                </form>
            </div>
        </div>
    </section>
@endsection
