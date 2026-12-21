@props([
    'title',
    'value',
    'icon' => 'box',
    'color' => 'primary',
    'subtitle' => null,
    'href' => null,
    'featured' => false,
])

@php
    $iconClass = in_array($color, ['primary', 'warning', 'success', 'neutral']) ? $color : 'primary';
@endphp

@if ($href)
    <a href="{{ $href }}" class="wabi-stat-link">
@endif

<article {{ $attributes->merge(['class' => 'stat-cards-item' . ($featured ? ' wabi-stat-featured' : '')]) }}>
    <div class="stat-cards-icon {{ $iconClass }}">
        <i data-feather="{{ $icon }}" aria-hidden="true"></i>
    </div>
    <div class="stat-cards-info">
        <p class="stat-cards-info__title">{{ $title }}</p>
        <p class="stat-cards-info__num">{{ $value }}</p>
        @if ($subtitle || trim($slot) !== '')
            <p class="stat-cards-info__progress">
                {{ $subtitle ?? $slot }}
            </p>
        @endif
    </div>
</article>

@if ($href)
    </a>
@endif
