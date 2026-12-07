@php
    $materialSymbols = [
        'leaf' => 'eco',
        'shield' => 'verified_user',
        'sugar' => 'grain',
        'heart' => 'favorite',
        'bottle' => 'water_bottle',
        'home' => 'home',
        'cold' => 'ac_unit',
        'eye' => 'visibility',
        'eye-off' => 'visibility_off',
        'chevron-left' => 'chevron_left',
        'chevron-right' => 'chevron_right',
        'logout' => 'logout',
        'bean' => 'spa',
        'chat' => 'chat',
        'arrow' => 'arrow_forward',
        'plus' => 'add',
        'search' => 'search',
    ];
@endphp

@if ($name === 'instagram')
    <svg class="icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.5"/><circle cx="17" cy="7" r=".6" fill="currentColor"/></svg>
@else
    <span class="icon material-symbols-rounded" aria-hidden="true">{{ $materialSymbols[$name] ?? $name }}</span>
@endif
