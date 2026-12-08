@extends('layouts.app')
@section('body_class', 'is-home')

@section('content')
    @php
        $slides = [
            ['video' => 'soya-original', 'slug' => 'soya-milk', 'name' => 'Soya Milk Original', 'note' => 'Gurih, lembut, rasa kedelai asli', 'tone' => 'cream'],
            ['video' => 'soya-strawberry', 'slug' => 'soya-milk', 'name' => 'Soya Milk Strawberry', 'note' => 'Manis segar dengan aroma stroberi', 'tone' => 'pink'],
            ['video' => 'aluna', 'slug' => 'aluna', 'name' => 'Aluna', 'note' => 'Sari kacang hijau dan almond', 'tone' => 'olive'],
        ];
    @endphp
    <section class="showreel" aria-roledescription="carousel" aria-label="Video produk Divija">
        @foreach ($slides as $i => $slide)
            <div class="showreel__slide tone-{{ $slide['tone'] }} {{ $i === 0 ? 'is-active' : '' }}" aria-roledescription="slide" aria-label="{{ $i + 1 }} dari {{ count($slides) }}: {{ $slide['name'] }}" @if ($i !== 0) hidden @endif>
                <video class="showreel__video" muted playsinline preload="{{ $i === 0 ? 'auto' : 'none' }}" poster="{{ asset('videos/' . $slide['video'] . '.jpg') }}" @if ($i === 0) autoplay @endif>
                    <source src="{{ asset('videos/' . $slide['video'] . '.mp4') }}" type="video/mp4">
                </video>
                <div class="wrap showreel__caption">
                    <h2 class="display">{{ $slide['name'] }}</h2>
                    <p>{{ $slide['note'] }}</p>
                    <a href="{{ route('products.show', $slide['slug']) }}" class="btn btn--light btn--small">Lihat produk @include('partials.icon', ['name' => 'arrow'])</a>
                </div>
            </div>
        @endforeach

        <div class="wrap showreel__controls">
            <div class="showreel__dots" role="tablist" aria-label="Pilih video">
                @foreach ($slides as $i => $slide)
                    <button type="button" class="showreel__dot {{ $i === 0 ? 'is-active' : '' }}" data-slide="{{ $i }}" aria-label="{{ $slide['name'] }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" role="tab"></button>
                @endforeach
            </div>
        </div>

        <button type="button" class="showreel__arrow showreel__arrow--prev" aria-label="Video sebelumnya">@include('partials.icon', ['name' => 'chevron-left'])</button>
        <button type="button" class="showreel__arrow showreel__arrow--next" aria-label="Video berikutnya">@include('partials.icon', ['name' => 'chevron-right'])</button>

        <a href="#hero" class="showreel__scroll">Scroll</a>
    </section>

    <section id="hero" class="stack-card">
        <div class="wrap">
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

            <div class="hero__visual hero__visual--photo">
                <img src="{{ asset('images/catalog/soya-milk.jpg') }}" alt="Soya Milk dalam tiga ukuran botol" width="1000" height="1491">
                <span class="sticker sticker--hero">Tanpa<br>pengawet!</span>
            </div>
        </div>
        </div>
    </section>

    <section class="wrap section--features">
        @include('partials.features')
    </section>

    <section id="favorit" class="wrap">
        <div class="panel panel--yellow">
            <div class="section-head">
                <div>
                    <p class="eyebrow">Favorit kami</p>
                    <h2 class="display">Minuman yang<br>bikin nagih</h2>
                </div>
                <a href="{{ route('products.index') }}" class="text-link">Lihat semua @include('partials.icon', ['name' => 'arrow'])</a>
            </div>

            @php
                $favorites = [
                    ['slug' => 'soya-milk', 'name' => 'Soya Milk Original', 'note' => 'Gurih, lembut, rasa kedelai asli', 'image' => 'images/catalog/soya-original.jpg', 'tone' => 'cream', 'badge' => 'Terlaris'],
                    ['slug' => 'soya-milk', 'name' => 'Soya Milk Strawberry', 'note' => 'Manis segar dengan aroma stroberi', 'image' => 'images/catalog/soya-strawberry.jpg', 'tone' => 'pink', 'badge' => 'Favorit'],
                    ['slug' => 'aluna', 'name' => 'Aluna', 'note' => 'Sari kacang hijau dan almond', 'image' => 'images/catalog/aluna.jpg', 'tone' => 'olive', 'badge' => 'Bergizi'],
                    ['slug' => 'jemi', 'name' => 'Jemi Jelly Milk', 'note' => 'Susu segar dengan jelly lembut', 'image' => 'images/catalog/jemi.jpg', 'tone' => 'sky', 'badge' => 'Isi jelly'],
                ];
            @endphp
            <ul class="card-grid">
                @foreach ($favorites as $card)
                    @php($product = $products->firstWhere('slug', $card['slug']))
                    <li class="flavor-card tone-{{ $card['tone'] }}">
                        <a href="{{ route('products.show', $product->slug) }}" class="flavor-card__photo">
                            <img src="{{ asset($card['image']) }}" alt="{{ $card['name'] }}" loading="lazy" width="1000" height="1491">
                            <span class="badge">{{ $card['badge'] }}</span>
                        </a>
                        <div class="flavor-card__body">
                            <h3><a href="{{ route('products.show', $product->slug) }}">{{ $card['name'] }}</a></h3>
                            <p>{{ $card['note'] }}</p>
                            <div class="flavor-card__foot">
                                <span class="price"><small>mulai</small> {{ $product->startingPrice() }}</span>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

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

    <section id="menu" class="wrap">
        <div class="panel panel--cream">
            <div class="section-head section-head--center">
                <p class="eyebrow">Menu &amp; harga</p>
                <h2 class="display">Pilih ukuran botolmu</h2>
            </div>
            @include('partials.menu-board', ['products' => $products])
        </div>
    </section>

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
                        <img src="{{ $photo->imageUrl() }}" alt="{{ $photo->title }}" loading="lazy">
                    @endforeach
                </div>
            </div>
        </section>
    @endif


    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
        <script src="{{ asset('js/home.js') }}?v={{ filemtime(public_path('js/home.js')) }}"></script>
    @endpush
@endsection
