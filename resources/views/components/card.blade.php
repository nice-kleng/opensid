@props([
    'title' => null,
    'icon' => null,
])

<div {{ $attributes->merge(['class' => 'card shadow-sm']) }}>
    @if ($title || isset($header))
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                @if ($icon)
                    <i class="{{ $icon }} me-2"></i>
                @endif
                {{ $title ?? $header }}
            </h5>
            @if (isset($headerActions))
                <div>{{ $headerActions }}</div>
            @endif
        </div>
    @endif

    <div class="card-body">
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>
