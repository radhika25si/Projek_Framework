@props([
    'status',
    'variant' => null,
])

@php
    $normalized = strtolower(trim((string) $status));

    $resolvedVariant = $variant ?? match ($normalized) {
        'aktif', 'publish', 'pelanggan', 'selesai', 'tersedia' => 'success',
        'admin' => 'brand',
        'nonaktif', 'draft', 'habis' => 'neutral',
        default => 'neutral',
    };
@endphp

@if ($resolvedVariant === 'success')
    <span {{ $attributes->merge(['class' => 'badge-active']) }}>{{ $status }}</span>
@elseif ($resolvedVariant === 'brand')
    <span {{ $attributes->merge(['class' => 'wabi-cat-pill']) }}>{{ $status }}</span>
@else
    <span {{ $attributes->merge(['style' => 'display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; color: #63584F; background: #EFECE6;']) }}>
        {{ $status }}
    </span>
@endif
