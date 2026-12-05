@extends('layouts.app')
@section('title', 'Galeri | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="eyebrow">Galeri</p>
            <h1 class="display">Intip botol-botol Divija</h1>
            <p class="lead">Dokumentasi produk dan daftar menu resmi Divija.</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <form action="{{ route('gallery') }}" method="GET" class="search-form" role="search">
                @include('partials.icon', ['name' => 'search'])
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari foto, contoh: strawberry" aria-label="Cari foto">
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
                <p class="empty-state">Foto dengan kata "{{ $search }}" tidak ditemukan.</p>
            @endif

            {{ $galleries->links('pagination::bootstrap-4') }}
        </div>
    </section>

    @if ($poster)
        <section class="wrap section--bottom">
            <div class="panel panel--yellow poster">
                <div class="poster__text">
                    <p class="eyebrow">Poster menu</p>
                    <h2 class="display">Daftar menu &amp; harga resmi</h2>
                    <p>Simpan atau bagikan poster ini ke teman dan keluarga.</p>
                    <a href="{{ asset($poster->image) }}" class="btn" target="_blank" rel="noopener">Buka ukuran penuh</a>
                </div>
                <img src="{{ asset($poster->image) }}" alt="{{ $poster->title }}" loading="lazy">
            </div>
        </section>
    @endif
@endsection
