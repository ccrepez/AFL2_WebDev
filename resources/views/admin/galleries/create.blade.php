@extends('layouts.app')
@section('title', 'Tambah Foto | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <a href="{{ route('galleries.index') }}" class="text-link text-link--back">Kembali</a>
            <h1>Tambah Foto</h1>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <form action="{{ route('galleries.store') }}" method="POST" enctype="multipart/form-data" class="form form--card">
                @csrf

                <label for="product_id">Produk Terkait</label>
                <select id="product_id" name="product_id">
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id') <p class="error">{{ $message }}</p> @enderror

                <label for="title">Judul Foto</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}">
                @error('title') <p class="error">{{ $message }}</p> @enderror

                <label for="image">Gambar</label>
                <input type="file" id="image" name="image" accept="image/*">
                @error('image') <p class="error">{{ $message }}</p> @enderror

                <button type="submit" class="btn">Simpan</button>
            </form>
        </div>
    </section>
@endsection
