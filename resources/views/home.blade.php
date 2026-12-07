@extends('layouts.app')

@section('content')
    {{-- Hero --}}
    <section class="wrap">
        <div class="hero">
            <div class="hero__text">
                <p class="eyebrow">Minuman rumahan. Segar setiap hari.</p>
                <h1 class="display hero__title">Minum sehat,</h1>
                <p class="hero__script">hari makin ceria</p>
                <p class="lead">Susu kedelai, sari kacang hijau almond, dan jelly milk yang diolah sendiri dari bahan pilihan. Tanpa pengawet, pakai gula asli, dikemas higienis dalam botol.</p>
                <div class="actions">
                    <a href="#favorit" class="btn">Lihat menu @include('partials.icon', ['name' => 'arrow'])</a>
                    <a href="https://wa.me/6289525773195?text=Halo%20Divija%2C%20saya%20ingin%20memesan%20produk%20Anda." class="btn btn--light" target="_blank" rel="noopener">Pesan via WhatsApp</a>
                </div>
            </div>

            <div class="hero__visual">
                <img src="{{ asset('images/catalog/hero-lineup.png') }}" alt="Botol Aluna, Soya Milk, dan Jemi Jelly Milk" width="1239" height="1025">
                <span class="sticker sticker--hero">Tanpa<br>pengawet!</span>
            </div>
        </div>
    </section>

    {{-- Keunggulan --}}
    <section class="wrap section--features">
        @include('partials.features')
    </section>

    {{-- Favorit --}}
    <section id="favorit" class="wrap">
        <div class="panel panel--yellow">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Favorit kami</p>
                    <h2 class="display">Minuman yang<br>bikin nagih</h2>
                </div>
                <a href="{{ route('products.index') }}" class="text-link">Lihat semua @include('partials.icon', ['name' => 'arrow'])</a>
            </div>

            <ul class="card-grid">
                @foreach ($favorites as $card)
                    <li class="flavor-card tone-{{ $card['tone'] }}">
                        <a href="{{ route('products.show', $card['product']->slug) }}" class="flavor-card__photo">
                            <img src="{{ asset($card['image']) }}" alt="{{ $card['name'] }}" loading="lazy" width="1000" height="1491">
                            <span class="badge">{{ $card['badge'] }}</span>
                        </a>
                        <div class="flavor-card__body">
                            <h3><a href="{{ route('products.show', $card['product']->slug) }}">{{ $card['name'] }}</a></h3>
                            <p>{{ $card['note'] }}</p>
                            <div class="flavor-card__foot">
                                <span class="price"><small>mulai</small> {{ $card['product']->startingPrice() }}</span>
                                <a href="https://wa.me/6289525773195?text={{ rawurlencode('Halo Divija, saya ingin memesan ' . $card['name'] . '.') }}" class="btn btn--tiny" target="_blank" rel="noopener" aria-label="Pesan {{ $card['name'] }}">
                                    pesan @include('partials.icon', ['name' => 'plus'])
                                </a>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Bahan --}}
    <section class="section">
        <div class="wrap ingredients">
            <h2 class="display ingredients__title">Bahan pilihan.<br>Rasa juara.<span class="swoosh" aria-hidden="true"></span></h2>

            <ul class="ingredients__list">
                <li>
                    <span class="blob tone-cream">@include('partials.icon', ['name' => 'bean'])</span>
                    <h3>Kedelai &amp; kacang hijau</h3>
                    <p>Diseleksi satu per satu, lalu direndam dan dimasak sendiri.</p>
                </li>
                <li>
                    <span class="blob tone-yellow">@include('partials.icon', ['name' => 'sugar'])</span>
                    <h3>Gula asli</h3>
                    <p>Manisnya pas, tanpa pemanis buatan dan tanpa pengawet.</p>
                </li>
                <li>
                    <span class="blob tone-olive">@include('partials.icon', ['name' => 'leaf'])</span>
                    <h3>Dibuat segar</h3>
                    <p>Diolah dalam jumlah kecil supaya selalu fresh saat sampai.</p>
                </li>
            </ul>
        </div>
    </section>

    {{-- Daftar harga --}}
    <section id="menu" class="wrap">
        <div class="panel panel--cream">
            <div class="section-head section-head--center">
                <p class="eyebrow">Menu &amp; harga</p>
                <h2 class="display">Pilih ukuran botolmu</h2>
            </div>
            @include('partials.menu-board', ['products' => $products])
        </div>
    </section>

    {{-- Banner --}}
    <section class="section">
        <div class="wrap">
            <div class="promo">
                <img src="{{ asset('images/catalog/banner-strawberry.jpg') }}" alt="Soya Milk Strawberry tiga ukuran" class="promo__photo" loading="lazy" width="1000" height="1491">
                <div class="promo__text">
                    <p class="eyebrow">Rasa favorit</p>
                    <h2 class="display">Pink, creamy,<br>bikin segar!</h2>
                    <p>Soya Milk Strawberry: susu kedelai lembut dengan manis stroberi. Tersedia 250 ml, 500 ml, dan 1 liter.</p>
                    <a href="{{ route('products.show', 'soya-milk') }}" class="btn">Lihat Soya Milk @include('partials.icon', ['name' => 'arrow'])</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Galeri --}}
    @if ($galleries->isNotEmpty())
        <section class="section section--flush-top">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <p class="eyebrow">Galeri</p>
                        <h2 class="display">Botol-botol Divija</h2>
                    </div>
                    <a href="{{ route('gallery') }}" class="text-link">Lihat galeri @include('partials.icon', ['name' => 'arrow'])</a>
                </div>
                <div class="photo-strip">
                    @foreach ($galleries as $photo)
                        <img src="{{ str_starts_with($photo->image, 'images/') ? asset($photo->image) : asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}" loading="lazy">
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
