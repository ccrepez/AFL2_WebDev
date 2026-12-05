@extends('layouts.app')
@section('title', 'Cara Pemesanan | Divija')

@section('content')
    <section class="page-head">
        <div class="wrap">
            <p class="eyebrow">Cara pesan</p>
            <h1 class="display">Pesan cuma 3 langkah</h1>
            <p class="lead">Pemesanan dilakukan melalui WhatsApp. Situs ini bersifat informatif dan tidak menerima transaksi langsung.</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="wrap">
            <ol class="steps">
                <li class="tone-yellow">
                    <span class="steps__number">1</span>
                    <h2>Pilih produk</h2>
                    <p>Tentukan produk, ukuran, dan rasa yang kamu inginkan dari daftar menu.</p>
                    <a href="{{ route('products.index') }}" class="text-link">Lihat menu @include('partials.icon', ['name' => 'arrow'])</a>
                </li>
                <li class="tone-pink">
                    <span class="steps__number">2</span>
                    <h2>Kirim pesanan via WhatsApp</h2>
                    <p>Sampaikan produk dan jumlah botol yang ingin dipesan.</p>
                </li>
                <li class="tone-sky">
                    <span class="steps__number">3</span>
                    <h2>Terima konfirmasi</h2>
                    <p>Tim Divija akan mengonfirmasi total biaya dan estimasi waktu pesanan siap.</p>
                </li>
            </ol>
        </div>
    </section>

    <section class="wrap section--bottom">
        <div class="panel panel--cream contact-card">
            <div>
                <p class="eyebrow">Hubungi Divija</p>
                <h2 class="display">Ada pertanyaan? Sapa kami!</h2>
                <dl>
                    <div>
                        <dt>WhatsApp</dt>
                        <dd><a href="https://wa.me/6289525773195" target="_blank" rel="noopener">0895-2577-3195</a></dd>
                    </div>
                    <div>
                        <dt>Instagram</dt>
                        <dd><a href="https://instagram.com/divija.collection" target="_blank" rel="noopener">@divija.collection</a></dd>
                    </div>
                </dl>
                <a href="https://wa.me/6289525773195?text=Halo%20Divija%2C%20saya%20ingin%20memesan%20produk%20Anda." class="btn" target="_blank" rel="noopener">
                    @include('partials.icon', ['name' => 'chat']) Hubungi via WhatsApp
                </a>
            </div>
            <img src="{{ asset('images/catalog/soya-milk.jpg') }}" alt="Soya Milk original dan strawberry" loading="lazy">
        </div>
    </section>
@endsection
