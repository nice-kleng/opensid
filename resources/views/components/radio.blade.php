@props([
    'label' => null,
    'name',
    'options' => [],
    'value' => null,
    'inline' => false,
])

@php
    $invalid = $errors->has($name) ? 'is-invalid' : '';
@endphp

<div class="mb-3">
    @if ($label)
        <label class="form-label d-block">{{ $label }}</label>
    @endif

    @foreach ($options as $optionValue => $optionLabel)
        <div class="form-check {{ $inline ? 'form-check-inline' : '' }}">
            <input class="form-check-input {{ $invalid }}" type="radio" name="{{ $name }}"
                id="{{ $name . '_' . $optionValue }}" value="{{ $optionValue }}"
                {{ old($name, $value) == $optionValue ? 'checked' : '' }} {{ $attributes }}>
            <label class="form-check-label" for="{{ $name . '_' . $optionValue }}">
                {{ $optionLabel }}
            </label>
        </div>
    @endforeach

    @error($name)
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror
</div>
