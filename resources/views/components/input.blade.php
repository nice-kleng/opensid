@props([
    'label' => null,
    'name',
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'help' => null,
    'icon' => null,
    'iconRight' => false,
])

@php
    $invalid = $errors->has($name) ? 'is-invalid' : '';
@endphp

<div class="mb-3">
    @if ($label)
        <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    @endif

    <div class="{{ $icon ? 'input-group' : '' }}">
        @if ($icon && !$iconRight)
            <span class="input-group-text" id="{{ $name }}-addon-left">
                @if (str_contains($icon, '<svg'))
                    {!! $icon !!}
                @else
                    <i class="{{ $icon }}"></i>
                @endif
            </span>
        @endif

        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
            value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}"
            {{ $attributes->merge(['class' => 'form-control ' . $invalid]) }}
            @if ($icon) aria-describedby="{{ $name }}-addon-{{ $iconRight ? 'right' : 'left' }}" @endif>

        @if ($icon && $iconRight)
            <span class="input-group-text" id="{{ $name }}-addon-right">
                @if (str_contains($icon, '<svg'))
                    {!! $icon !!}
                @else
                    <i class="{{ $icon }}"></i>
                @endif
            </span>
        @endif

        @error($name)
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    @if ($help)
        <div class="form-text text-muted">{{ $help }}</div>
    @endif
</div>
