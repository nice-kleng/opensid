@props([
    'label' => 'Dropdown',
    'icon' => null,
    'variant' => 'secondary',
    'id' => null,
])

@php
    $dropdownId = $id ?? 'dropdown-' . Str::random(10);
@endphp

<div class="dropdown">
    <button {{ $attributes->merge(['class' => 'btn btn-' . $variant . ' dropdown-toggle']) }} type="button"
        id="{{ $dropdownId }}" data-bs-toggle="dropdown" aria-expanded="false">
        @if ($icon)
            <i class="{{ $icon }} me-1"></i>
        @endif
        {{ $label }}
    </button>
    <ul class="dropdown-menu" aria-labelledby="{{ $dropdownId }}">
        {{ $slot }}
    </ul>
</div>
