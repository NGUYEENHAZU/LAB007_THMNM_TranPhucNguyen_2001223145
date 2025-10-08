@props(['variant' => 'primary'])

@php
    $colors = [
        'primary' => 'background:#3B82F6;color:white;',
        'danger' => 'background:#DC2626;color:white;',
    ];
@endphp

<button
    style="{{ $colors[$variant] ?? $colors['primary'] }} padding:8px 12px; border:none; border-radius:6px; cursor:pointer;">
    {{ $slot }}
</button>