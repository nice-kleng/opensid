@props([
    'variant' => 'success',
    'dismissible' => true,
    'session' => null, // Can pass session key like 'success' or 'error'
])

@php
    $message = $session ? session($session) : null;
    $show = $message || !$slot->isEmpty();
@endphp

@if ($show)
    <div {{ $attributes->merge(['class' => "alert alert-{$variant} " . ($dismissible ? 'alert-dismissible fade show' : '')]) }}
        role="alert">
        {{ $message ?? $slot }}
        @if ($dismissible)
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        @endif
    </div>
@endif
