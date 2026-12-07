@extends('layouts.app')
@section('title', 'Edit Rasa | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <a href="{{ route('flavors.index') }}" class="text-link text-link--back">Kembali</a>
            <h1>Edit Rasa</h1>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <form action="{{ route('flavors.update', $flavor) }}" method="POST" class="form form--card">
                @csrf
                @method('PUT')

                <label for="product_id">Produk</label>
                <select id="product_id" name="product_id">
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id', $flavor->product_id) == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
                @error('product_id') <p class="error">{{ $message }}</p> @enderror

                <label for="name">Nama Rasa</label>
                <input type="text" id="name" name="name" value="{{ old('name', $flavor->name) }}">
                @error('name') <p class="error">{{ $message }}</p> @enderror

                <button type="submit" class="btn">Simpan Perubahan</button>
            </form>
        </div>
    </section>
@endsection
