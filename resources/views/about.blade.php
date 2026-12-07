@extends('layouts.app')
@section('title', 'Tentang Kami | Divija')

@section('content')
    <section class="wrap">
        <div class="hero hero--about">
            <div class="hero__text">
                <p class="eyebrow">Tentang Divija</p>
                <h1 class="display hero__title">Dari dapur kami,</h1>
                <p class="hero__script">homemade for you</p>
                <p class="lead">Divija adalah usaha minuman botol rumahan yang berkomitmen menyajikan minuman bergizi dan menyegarkan. Setiap botol diolah sendiri dari bahan pilihan, tanpa pengawet, dan menggunakan gula asli.</p>
            </div>
            <div class="hero__visual hero__visual--photo">
                <img src="{{ asset('images/catalog/gallery/strawberry-250ml-and-500ml.jpg') }}" alt="Soya Milk Strawberry ukuran 250 ml dan 500 ml" width="1000" height="1491">
            </div>
        </div>
    </section>

    <section class="wrap section--features">
        @include('partials.features')
    </section>

    <section class="section">
        <div class="wrap about">
            <div class="about__story">
                <h2 class="display">Cerita kami</h2>
                <p>Kami percaya minuman sehat tidak harus membosankan. Karena itu tiap resep kami racik sendiri: kedelai dan kacang direndam, dimasak, disaring, lalu diberi rasa dengan gula asli.</p>
                <p>Kami melayani pemesanan melalui WhatsApp dan Instagram, sehingga kamu bisa memesan dengan mudah kapan saja.</p>
                <a href="{{ route('contact') }}" class="btn">Cara pemesanan @include('partials.icon', ['name' => 'arrow'])</a>
            </div>

            <aside class="about__aside">
                <h2 class="small-heading">Produk kami</h2>
                <ul class="other-list other-list--stack">
                    @foreach ($products as $product)
                        <li class="tone-{{ $product->accent }}">
                            <a href="{{ route('products.show', $product->slug) }}">
                                <img src="{{ asset($product->image) }}" alt="" loading="lazy">
                                <span>
                                    <span class="other-list__name">{{ $product->name }}</span>
                                    <span class="other-list__tagline">{{ $product->tagline }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </section>
@endsection
