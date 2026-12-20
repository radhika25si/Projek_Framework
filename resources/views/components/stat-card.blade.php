@props([
    'title',
    'value',
    'icon' => 'box',
    'color' => 'primary',
    'subtitle' => null,
    'href' => null,
    'accent' => null,
])

@php
    $iconClass = in_array($color, ['primary', 'warning', 'success', 'purple']) ? $color : '';
    $customIconStyle = match ($color) {
        'green' => 'background: #EAF2ED; color: #385B47;',
        'amber' => 'background: #FBF3E8; color: #9A5612;',
        default => '',
    };
    $accentStyle = $accent ? "border-left: 5px solid {$accent} !important;" : '';
@endphp

@if ($href)
    <a href="{{ $href }}" style="text-decoration: none; color: inherit; display: block;">
@endif

<article {{ $attributes->merge(['class' => 'stat-cards-item']) }} @if($accentStyle) style="{{ $accentStyle }}" @endif>
    <div class="stat-cards-icon {{ $iconClass }}" @if($customIconStyle) style="{{ $customIconStyle }}" @endif>
        <i data-feather="{{ $icon }}" aria-hidden="true"></i>
    </div>
    <div class="stat-cards-info">
        <p class="stat-cards-info__num">{{ $value }}</p>
        <p class="stat-cards-info__title">{{ $title }}</p>
        @if ($subtitle || trim($slot) !== '')
            <p class="stat-cards-info__progress" @if($accent) style="color: {{ $accent }}; font-weight: 600;" @endif>
                {{ $subtitle ?? $slot }}
            </p>
        @endif
    </div>
</article>

@if ($href)
    </a>
@endif
