<ul class="features">
    @foreach ([
        ['shield', 'Tanpa pengawet'],
        ['sugar', '100% gula asli'],
        ['leaf', 'Bahan pilihan'],
        ['home', 'Homemade'],
        ['bottle', 'Botol higienis'],
        ['heart', 'Enak diminum dingin'],
    ] as [$icon, $label])
        <li>
            <span class="features__icon">@include('partials.icon', ['name' => $icon])</span>
            <span>{{ $label }}</span>
        </li>
    @endforeach
</ul>
