@extends('layouts.app')
@section('title', ($flavor->exists ? 'Edit' : 'Tambah') . ' Rasa | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <a href="{{ route('flavors.index') }}" class="text-link text-link--back">Kembali</a>
            <h1>{{ $flavor->exists ? 'Edit' : 'Tambah' }} Rasa</h1>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <form action="{{ $flavor->exists ? route('flavors.update', $flavor) : route('flavors.store') }}" method="POST" class="form form--card">
                @csrf
                @if ($flavor->exists)
                    @method('PUT')
                @endif

                <label for="product_id">Produk</label>
                <select id="product_id" name="product_id">
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id', $flavor->product_id) == $product->id)>{{ $product->name }}</option>
                    @endforeach
                </select>
                @error('product_id') <p class="error">{{ $message }}</p> @enderror

                <label for="name">Nama Rasa</label>
                <input type="text" id="name" name="name" value="{{ old('name', $flavor->name) }}">
                @error('name') <p class="error">{{ $message }}</p> @enderror

                <button type="submit" class="btn">Simpan</button>
            </form>
        </div>
    </section>
@endsection
