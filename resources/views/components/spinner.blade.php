@props([
    'variant' => 'primary',
    'type' => 'border', // border, grow
    'size' => null, // sm
])

<div {{ $attributes->merge(['class' => 'spinner-' . $type . ($size ? ' spinner-' . $type . '-' . $size : '') . ' text-' . $variant]) }}
    role="status">
    <span class="visually-hidden">Loading...</span>
</div>
