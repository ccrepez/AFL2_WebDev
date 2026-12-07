@extends('layouts.app')
@section('title', 'Tambah Rasa | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <a href="{{ route('flavors.index') }}" class="text-link text-link--back">Kembali</a>
            <h1>Tambah Rasa</h1>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <form action="{{ route('flavors.store') }}" method="POST" class="form form--card">
                @csrf

                <label for="product_id">Produk</label>
                <select id="product_id" name="product_id">
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id') <p class="error">{{ $message }}</p> @enderror

                <label for="name">Nama Rasa</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">
                @error('name') <p class="error">{{ $message }}</p> @enderror

                <button type="submit" class="btn">Simpan</button>
            </form>
        </div>
    </section>
@endsection
