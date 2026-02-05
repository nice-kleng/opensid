@props(['label', 'name', 'checked' => false, 'value' => '1', 'isSwitch' => false])

@php
    $invalid = $errors->has($name) ? 'is-invalid' : '';
@endphp

<div class="form-check {{ $isSwitch ? 'form-switch' : '' }} mb-3">
    <input class="form-check-input {{ $invalid }}" type="checkbox" name="{{ $name }}"
        value="{{ $value }}" id="{{ $name }}" @checked(old($name, $checked)) {{ $attributes }}>
    <label class="form-check-label" for="{{ $name }}">
        {{ $label }}
    </label>

    @error($name)
        <div class="invalid-feedback d-block">
            {{ $message }}
        </div>
    @enderror
</div>
