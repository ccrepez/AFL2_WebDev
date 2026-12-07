<svg class="icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('leaf')
            <path d="M5 20c0-9 5.5-15 15-15 0 9.5-6 15-15 15z"/><path d="M5 20c3-4 6-7 10-10"/><path d="M10 14.5h4"/><path d="M12.5 12V9"/>
            @break
        @case('shield')
            <path d="M12 3l7 3v5c0 5-3 8-7 10-4-2-7-5-7-10V6z"/><path d="M9.5 9.5l5 5"/><path d="M14.5 9.5l-5 5"/>
            @break
        @case('sugar')
            <path d="M4 14l4-2 4 2v5l-4 2-4-2z"/><path d="M4 14l4 2 4-2"/><path d="M8 16v5"/><path d="M12 14l4-2 4 2v5l-4 2-4-2"/><path d="M12 14l4 2 4-2"/><path d="M16 16v5"/><path d="M8 8l4-2 4 2v4"/><path d="M8 8l4 2 4-2"/><path d="M8 8v4"/><path d="M12 10v2"/>
            @break
        @case('heart')
            <path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"/>
            @break
        @case('bottle')
            <path d="M9.5 3h4v3l2 3v11a1 1 0 0 1-1 1h-6a1 1 0 0 1-1-1V9l2-3z"/><path d="M7.5 12h8"/><path d="M19 3.5v3"/><path d="M17.5 5h3"/>
            @break
        @case('home')
            <path d="M4 11l8-7 8 7v9H4z"/><path d="M12 17.5s-3-1.8-3-3.8a1.6 1.6 0 0 1 3-.8 1.6 1.6 0 0 1 3 .8c0 2-3 3.8-3 3.8z"/>
            @break
        @case('cold')
            <path d="M5 4h10l-1.3 16a1 1 0 0 1-1 .9H7.3a1 1 0 0 1-1-.9z"/><path d="M5.6 10h8.8"/><rect x="7.5" y="12.5" width="3" height="3" rx=".6"/><path d="M19 3v7"/><path d="M16 6.5h6"/><path d="M17 4.5l4 4"/><path d="M21 4.5l-4 4"/>
            @break
        @case('eye')
            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>
            @break
        @case('eye-off')
            <path d="M3 3l18 18"/><path d="M10.6 5.1A10 10 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4.1"/><path d="M6.6 6.6A17 17 0 0 0 2 12s3.6 7 10 7a9.700 9.700 0 0 0 5.4-1.6"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
            @break
        @case('chevron-left')
            <path d="M15 5l-7 7 7 7"/>
            @break
        @case('chevron-right')
            <path d="M9 5l7 7-7 7"/>
            @break
        @case('logout')
            <path d="M10 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h5"/><path d="M10 12h10"/><path d="M16 8l4 4-4 4"/>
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
