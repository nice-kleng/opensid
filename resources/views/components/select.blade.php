@props([
    'label' => null,
    'name',
    'options' => [],
    'selected' => null,
    'help' => null,
    'placeholder' => 'Open this select menu',
])

@php
    $invalid = $errors->has($name) ? 'is-invalid' : '';
@endphp

<div class="mb-3">
    @if ($label)
        <label for="{{ $name }}" class="form-label">{{ $label }}</label>
    @endif

    <select name="{{ $name }}" id="{{ $name }}"
        {{ $attributes->merge(['class' => 'form-select ' . $invalid]) }}>
        @if ($placeholder)
            <option value="" disabled {{ empty(old($name, $selected)) ? 'selected' : '' }}>{{ $placeholder }}
            </option>
        @endif

        @foreach ($options as $value => $text)
            <option value="{{ $value }}" {{ old($name, $selected) == $value ? 'selected' : '' }}>
                {{ $text }}
            </option>
        @endforeach
    </select>

    @if ($help)
        <div class="form-text">{{ $help }}</div>
    @endif

    @error($name)
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>
