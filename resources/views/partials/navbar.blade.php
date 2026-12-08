<header class="site-header">
    <div class="wrap site-header__inner">
        <a href="{{ route('home') }}" class="brand-logo" aria-label="Logo Divija, kembali ke beranda">
            <img src="{{ asset('images/brand/logo-divija.png') }}" alt="Divija">
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle">
        <label for="nav-toggle" class="nav-burger" aria-label="Buka menu">
            <span></span><span></span><span></span>
        </label>

        <nav class="site-nav" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Beranda</a>
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'is-active' : '' }}">Menu</a>
            <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'is-active' : '' }}">Galeri</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'is-active' : '' }}">Cara Pesan</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'is-active' : '' }}">Tentang Kami</a>
            @auth
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->is('admin*') ? 'is-active' : '' }}">Admin</a>
                @endif
            @endauth
        </nav>

        <a href="https://wa.me/6289525773195?text=Halo%20Divija%2C%20saya%20ingin%20memesan%20produk%20Anda." class="btn btn--small header-cta" target="_blank" rel="noopener" aria-label="Pesan via WhatsApp">
            @include('partials.icon', ['name' => 'chat'])
            <span>Pesan</span>
        </a>

        <div class="header-account">
            @auth
                <details class="account-menu">
                    <summary class="account-chip" title="{{ auth()->user()->name }}">
                        <span class="account-chip__avatar" aria-hidden="true">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="account-chip__name">{{ auth()->user()->name }}</span>
                    </summary>
                    <div class="account-menu__panel">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="account-menu__item">@include('partials.icon', ['name' => 'logout']) Keluar</button>
                        </form>
                    </div>
                </details>
            @else
                <a href="{{ route('login') }}" class="btn btn--ghost btn--small {{ request()->routeIs('login', 'register') ? 'is-current' : '' }}">Masuk</a>
            @endauth
        </div>
    </div>
</header>
