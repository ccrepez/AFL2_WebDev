<footer class="site-footer">
    <div class="wrap">
        <div class="footer-cta">
            <div>
                <p class="eyebrow">Siap pesan?</p>
                <h2 class="display">Chat kami, botolnya kami siapkan</h2>
            </div>
            <a href="https://wa.me/6289525773195?text=Halo%20Divija%2C%20saya%20ingin%20memesan%20produk%20Anda." class="btn" target="_blank" rel="noopener">
                Pesan via WhatsApp @include('partials.icon', ['name' => 'arrow'])
            </a>
        </div>

        <div class="site-footer__inner">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="footer-logo" aria-label="Logo Divija, kembali ke beranda">
                    <img src="{{ asset('images/brand/logo-divija-light.png') }}" alt="Divija">
                </a>
                <p class="script">Homemade for you</p>
            </div>

            <nav class="footer-nav" aria-label="Navigasi footer">
                <a href="{{ route('products.index') }}">Menu</a>
                <a href="{{ route('gallery') }}">Galeri</a>
                <a href="{{ route('contact') }}">Cara Pesan</a>
                <a href="{{ route('about') }}">Tentang Kami</a>
            </nav>

            <ul class="footer-links">
                <li>
                    <a href="https://wa.me/6289525773195" target="_blank" rel="noopener">
                        @include('partials.icon', ['name' => 'chat']) 0895-2577-3195
                    </a>
                </li>
                <li>
                    <a href="https://instagram.com/divija.collection" target="_blank" rel="noopener">
                        @include('partials.icon', ['name' => 'instagram']) @divija.collection
                    </a>
                </li>
            </ul>
        </div>

        <p class="footer-copy">&copy; {{ date('Y') }} Divija. Minuman botol rumahan.</p>
    </div>
</footer>
