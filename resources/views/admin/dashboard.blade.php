@extends('layouts.app')
@section('title', 'Admin | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="eyebrow">Halaman admin</p>
            <h1 class="display">Halo, {{ auth()->user()->name }}!</h1>
            <p class="lead">Kelola data Divija dari sini.</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <ul class="admin-cards">
                <li class="tone-yellow">
                    <h2>Rasa produk</h2>
                    <p>Tambah, ubah, atau hapus pilihan rasa tiap produk.</p>
                    <a href="{{ route('flavors.index') }}" class="btn btn--small">Kelola Rasa @include('partials.icon', ['name' => 'arrow'])</a>
                </li>
                <li class="tone-pink">
                    <h2>Galeri</h2>
                    <p>Unggah dan atur foto produk yang tampil di galeri.</p>
                    <a href="{{ route('galleries.index') }}" class="btn btn--small">Kelola Galeri @include('partials.icon', ['name' => 'arrow'])</a>
                </li>
            </ul>

            <form action="/logout" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn btn--ghost btn--small">Logout</button>
            </form>
        </div>
    </section>
@endsection
