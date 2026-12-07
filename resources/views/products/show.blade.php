@extends('layouts.app')
@section('title', $product->name . ' | Divija')

@section('content')
    <section class="section section--tight-top">
        <div class="wrap product tone-{{ $product->accent }}">
            <figure class="product__photo">
                <img src="{{ asset($product->image) }}" alt="Produk {{ $product->name }}" width="1000" height="1491">
                <span class="sticker">Homemade</span>
            </figure>

            <div class="product__info">
                <a href="{{ route('products.index') }}" class="text-link text-link--back">Kembali ke menu</a>
                <h1 class="display">{{ $product->name }}</h1>
                <p class="script script--large">{{ $product->tagline }}</p>
                <p class="lead">{{ $product->description }}</p>

                @if ($product->flavors->isNotEmpty())
                    <h2 class="small-heading">Pilihan rasa</h2>
                    <ul class="chips">
                        @foreach ($product->flavors as $flavor)
                            <li>{{ $flavor->name }}</li>
                        @endforeach
                    </ul>
                @endif

                <h2 class="small-heading">Ukuran dan harga</h2>
                <ul class="size-boxes">
                    @foreach ($product->sizes as $size)
                        <li>
                            <span class="size-boxes__label">{{ $size->label }}</span>
                            <span class="size-boxes__ml">{{ $size->volume_ml }} ml</span>
                            <strong>{{ $size->formattedPrice() }}</strong>
                        </li>
                    @endforeach
                </ul>

                <a href="https://wa.me/6289525773195?text={{ rawurlencode('Halo Divija, saya ingin memesan ' . $product->name . '.') }}" class="btn" target="_blank" rel="noopener">
                    @include('partials.icon', ['name' => 'chat']) Pesan via WhatsApp
                </a>
            </div>
        </div>
    </section>

    <section class="wrap section--features">
        @include('partials.features')
    </section>

    @if ($product->galleries->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Galeri</p>
                        <h2 class="display">Foto {{ $product->name }}</h2>
                    </div>
                </div>
                <div class="gallery">
                    @foreach ($product->galleries as $photo)
                        <figure>
                            <img src="{{ str_starts_with($photo->image, 'images/') ? asset($photo->image) : asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}" loading="lazy">
                            <figcaption>{{ $photo->title }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="wrap section--bottom">
        <div class="panel panel--yellow">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Coba juga</p>
                    <h2 class="display">Produk lainnya</h2>
                </div>
            </div>
            <ul class="other-list">
                @foreach ($others as $other)
                    <li class="tone-{{ $other->accent }}">
                        <a href="{{ route('products.show', $other->slug) }}">
                            <img src="{{ asset($other->image) }}" alt="" loading="lazy">
                            <span>
                                <span class="other-list__name">{{ $other->name }}</span>
                                <span class="other-list__tagline">{{ $other->tagline }}</span>
                                <span class="other-list__price">mulai {{ $other->startingPrice() }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection
