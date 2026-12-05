{{-- Papan harga: satu baris per produk, ukuran tampil sebagai kotak harga --}}
<ul class="menu-board">
    @foreach ($products as $product)
        <li class="menu-row tone-{{ $product->accent }}">
            <a href="{{ route('products.show', $product->slug) }}" class="menu-row__photo">
                <img src="{{ asset($product->image) }}" alt="Produk {{ $product->name }}" loading="lazy">
            </a>

            <div class="menu-row__name">
                <h3><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                <p class="script">{{ $product->tagline }}</p>
                @if ($product->flavors->isNotEmpty())
                    <ul class="chips chips--small">
                        @foreach ($product->flavors as $flavor)
                            <li>{{ $flavor->name }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <ul class="menu-row__sizes">
                @foreach ($product->sizes as $size)
                    <li>
                        <span class="size-label">{{ $size->label }}<small>{{ $size->volume_ml }} ml</small></span>
                        <span class="price-pill">{{ $size->shortPrice() }}</span>
                    </li>
                @endforeach
            </ul>
        </li>
    @endforeach
</ul>
