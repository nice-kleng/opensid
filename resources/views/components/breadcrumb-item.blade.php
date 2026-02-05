@props(['label', 'href' => '#', 'active' => false])

<li class="breadcrumb-item {{ $active ? 'active' : '' }}" {{ $active ? 'aria-current="page"' : '' }}>
    @if ($active)
        {{ $label }}
    @else
        <a href="{{ $href }}">{{ $label }}</a>
    @endif
</li>
