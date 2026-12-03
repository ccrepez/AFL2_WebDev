@extends('layouts.app')
@section('title', 'Edit Foto | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <a href="{{ route('galleries.index') }}" class="text-link text-link--back">Kembali</a>
            <h1>Edit Foto</h1>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <form action="{{ route('galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="form">
                @csrf
                @method('PUT')

                <label for="product_id">Produk Terkait</label>
                <select id="product_id" name="product_id">
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id', $gallery->product_id) == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id') <p class="error">{{ $message }}</p> @enderror

                <label for="title">Judul Foto</label>
                <input type="text" id="title" name="title" value="{{ old('title', $gallery->title) }}">
                @error('title') <p class="error">{{ $message }}</p> @enderror

                <label>Gambar Saat Ini</label>
                @if ($gallery->image)
                    <img src="{{ str_starts_with($gallery->image, 'images/') ? asset($gallery->image) : asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" width="150" class="admin-thumb">
                @endif

                <label for="image">Gambar Baru</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small>Kosongkan jika tidak ingin mengganti gambar.</small>
                @error('image') <p class="error">{{ $message }}</p> @enderror

                <button type="submit" class="btn">Simpan Perubahan</button>
            </form>
        </div>
    </section>
@endsection
