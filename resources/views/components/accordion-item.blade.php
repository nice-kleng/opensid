@props(['parent', 'id' => null, 'title', 'open' => false])

@php
    $itemId = $id ?? 'accordion-item-' . Str::random(10);
    $headerId = $itemId . '-header';
    $collapseId = $itemId . '-collapse';
@endphp

<div class="accordion-item">
    <h2 class="accordion-header" id="{{ $headerId }}">
        <button class="accordion-button {{ $open ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
            data-bs-target="#{{ $collapseId }}" aria-expanded="{{ $open ? 'true' : 'false' }}"
            aria-controls="{{ $collapseId }}">
            {{ $title }}
        </button>
    </h2>
    <div id="{{ $collapseId }}" class="accordion-collapse collapse {{ $open ? 'show' : '' }}"
        aria-labelledby="{{ $headerId }}" data-bs-parent="#{{ $parent }}">
        <div class="accordion-body">
            {{ $slot }}
        </div>
    </div>
</div>
