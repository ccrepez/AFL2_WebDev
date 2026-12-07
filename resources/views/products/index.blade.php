@extends('layouts.app')
@section('title', 'Menu Minuman | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="eyebrow">Menu Divija</p>
            <h1 class="display">Pilih minuman favoritmu</h1>
            <p class="lead">Semua produk diolah sendiri dan dikemas dalam botol. Tersedia beberapa ukuran sesuai kebutuhanmu.</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <ul class="product-grid">
                @foreach ($products as $product)
                    <li class="product-card tone-{{ $product->accent }}">
                        <a href="{{ route('products.show', $product->slug) }}" class="product-card__photo">
                            <img src="{{ asset($product->image) }}" alt="Produk {{ $product->name }}" loading="lazy" width="1000" height="1491">
                        </a>

                        <div class="product-card__body">
                            <h2 class="display"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h2>
                            <p class="script">{{ $product->tagline }}</p>

                            @if ($product->flavors->isNotEmpty())
                                <ul class="chips chips--small">
                                    @foreach ($product->flavors as $flavor)
                                        <li>{{ $flavor->name }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            <ul class="size-list">
                                @foreach ($product->sizes as $size)
                                    <li>
                                        <span>{{ $size->label }} <small>{{ $size->volume_ml }} ml</small></span>
                                        <strong>{{ $size->formattedPrice() }}</strong>
                                    </li>
                                @endforeach
                            </ul>

                            <div class="product-card__actions">
                                <a href="{{ route('products.show', $product->slug) }}" class="btn btn--small btn--light">Detail</a>
                                <a href="https://wa.me/6289525773195?text={{ rawurlencode('Halo Divija, saya ingin memesan ' . $product->name . '.') }}" class="btn btn--small" target="_blank" rel="noopener">Pesan @include('partials.icon', ['name' => 'arrow'])</a>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="wrap section--features">
        @include('partials.features')
    </section>
@endsection
