@props([
    'type' => null,
    'message' => null,
])

@php
    $flashSuccess = $type === 'success' ? ($message ?? $slot) : session('success');
    $flashError   = $type === 'error'   ? ($message ?? $slot) : session('error');
@endphp

@if ($type && ($message || trim($slot) !== ''))
    <div {{ $attributes->merge(['class' => $type === 'error' ? 'wabi-flash-error' : 'wabi-flash-success']) }}
         role="{{ $type === 'error' ? 'alert' : 'status' }}">
        <i data-feather="{{ $type === 'error' ? 'alert-circle' : 'check-circle' }}" aria-hidden="true" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
        <span>{{ $message ?? $slot }}</span>
    </div>
@else
    @if ($flashSuccess)
        <div {{ $attributes->merge(['class' => 'wabi-flash-success']) }} role="status">
            <i data-feather="check-circle" aria-hidden="true" style="width: 20px; height: 20px; flex-shrink: 0;"></i>
            <span>{{ $flashSuccess }}</span>
        </div>
    @endif

    @if ($flashError)
        <div {{ $attributes->merge(['class' => 'wabi-flash-error']) }} role="alert">
            <i data-feather="alert-circle" aria-hidden="true" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
            <span>{{ $flashError }}</span>
        </div>
    @endif

    @if (isset($errors) && $errors->any())
        <div {{ $attributes->merge(['class' => 'wabi-flash-error']) }} role="alert" style="flex-direction: column; align-items: flex-start; gap: 6px;">
            <div style="display: flex; align-items: center; gap: 8px; font-weight: 600;">
                <i data-feather="alert-triangle" aria-hidden="true" style="width: 18px; height: 18px;"></i>
                <span>Terdapat kesalahan pada input formulir:</span>
            </div>
            <ul style="margin: 0; padding-left: 22px; font-size: 13px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endif
