@props([
    'label' => null,
    'icon' => null,
    'variant' => 'outline-gray-500',
    'size' => null,
])

@php
    $attributes = $attributes->class(['btn', 'btn-' . $variant, 'btn-' . $size => $size]);

    $tagName = $attributes->has('href') ? 'a' : 'button';

    // Set default type="button" if it's a button and no type is provided
if ($tagName === 'button' && !$attributes->has('type')) {
    $attributes = $attributes->merge(['type' => 'button']);
    }
@endphp

<{{ $tagName }} {{ $attributes }}>
    @if ($icon)
        <i class="{{ $icon }} {{ $label || !$slot->isEmpty() ? 'me-1' : '' }}"></i>
    @endif

    {{ $label ?? $slot }}
    </{{ $tagName }}>
