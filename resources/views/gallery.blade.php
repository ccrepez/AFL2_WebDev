@extends('layouts.app')
@section('title', 'Galeri | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <h1>Galeri</h1>
            <p class="lead">Dokumentasi produk dan daftar menu resmi Divija.</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <figure class="poster">
                <img src="{{ asset($poster->image) }}" alt="{{ $poster->title }}">
                <figcaption>Poster Menu</figcaption>
            </figure>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <h2>Foto Produk</h2>

            <form action="{{ route('gallery') }}" method="GET" class="search-form">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari foto, contoh: strawberry">
                <button type="submit" class="btn btn--small">Cari</button>
            </form>

            <div class="gallery">
                @foreach ($galleries as $photo)
                    <figure>
                        <img src="{{ str_starts_with($photo->image, 'images/') ? asset($photo->image) : asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}" loading="lazy">
                        <figcaption>{{ $photo->title }}</figcaption>
                    </figure>
                @endforeach
            </div>

            @if ($galleries->isEmpty())
                <p>Foto dengan kata "{{ $search }}" tidak ditemukan.</p>
            @endif

            {{ $galleries->links('pagination::bootstrap-4') }}
        </div>
    </section>
@endsection
