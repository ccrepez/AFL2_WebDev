{{-- Ikon garis sederhana. Pakai: @include('partials.icon', ['name' => 'leaf']) --}}
<svg class="icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('leaf')
            <path d="M5 19c0-8 6-14 14-14 0 8-6 14-14 14z"/><path d="M5 19l8-8"/>
            @break
        @case('shield')
            <path d="M12 3l7 3v5c0 5-3 8-7 10-4-2-7-5-7-10V6z"/><path d="M9 12l2 2 4-4"/>
            @break
        @case('sugar')
            <rect x="4" y="9" width="11" height="11" rx="2"/><path d="M9 9V6a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2h-3"/>
            @break
        @case('heart')
            <path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"/>
            @break
        @case('bottle')
            <path d="M10 3h4v3l2 3v11a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1V9l2-3z"/><path d="M8 13h8"/>
            @break
        @case('home')
            <path d="M4 11l8-7 8 7v9H4z"/><path d="M10 20v-5h4v5"/>
            @break
        @case('bean')
            <ellipse cx="9" cy="10" rx="4" ry="5.5" transform="rotate(-25 9 10)"/><ellipse cx="16" cy="15" rx="3.5" ry="5" transform="rotate(30 16 15)"/>
            @break
        @case('chat')
            <path d="M4 20l1.4-4A8 8 0 1 1 8.2 18.7z"/><path d="M9 10.5c.5 2 2 3.5 4.5 4"/>
            @break
        @case('arrow')
            <path d="M5 12h14"/><path d="M13 6l6 6-6 6"/>
            @break
        @case('plus')
            <path d="M12 5v14"/><path d="M5 12h14"/>
            @break
        @case('search')
            <circle cx="11" cy="11" r="6"/><path d="M20 20l-4.5-4.5"/>
            @break
        @case('instagram')
            <rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.5"/><circle cx="17" cy="7" r=".6" fill="currentColor"/>
            @break
    @endswitch
</svg>
