@extends('layouts.app')
@section('title', ($gallery->exists ? 'Edit' : 'Tambah') . ' Foto | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <a href="{{ route('galleries.index') }}" class="text-link text-link--back">Kembali</a>
            <h1>{{ $gallery->exists ? 'Edit' : 'Tambah' }} Foto</h1>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <form action="{{ $gallery->exists ? route('galleries.update', $gallery) : route('galleries.store') }}" method="POST" enctype="multipart/form-data" class="form form--card">
                @csrf
                @if ($gallery->exists)
                    @method('PUT')
                @endif

                <label for="product_id">Produk Terkait</label>
                <select id="product_id" name="product_id">
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id', $gallery->product_id) == $product->id)>{{ $product->name }}</option>
                    @endforeach
                </select>
                @error('product_id') <p class="error">{{ $message }}</p> @enderror

                <label for="title">Judul Foto</label>
                <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}">
                @error('title') <p class="error">{{ $message }}</p> @enderror

                @if ($gallery->exists)
                    <label>Gambar Saat Ini</label>
                    <img src="{{ $gallery->imageUrl() }}" alt="{{ $gallery->title }}" width="150" class="admin-thumb">
                @endif

                <label for="image">{{ $gallery->exists ? 'Gambar Baru' : 'Gambar' }}</label>
                <input type="file" id="image" name="image" accept="image/*">
                @if ($gallery->exists)
                    <small>Kosongkan jika tidak ingin mengganti gambar.</small>
                @endif
                @error('image') <p class="error">{{ $message }}</p> @enderror

                <button type="submit" class="btn">Simpan</button>
            </form>
        </div>
    </section>
@endsection
