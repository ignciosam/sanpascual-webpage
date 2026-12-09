@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'link' => null,
    'linkLabel' => 'View all',
    'headingId' => null,
])

<div {{ $attributes->merge(['class' => 'section-heading']) }}>
    <div class="section-heading__copy">
        @if ($eyebrow)
            <span class="eyebrow">{{ $eyebrow }}</span>
        @endif
        <h2 @if ($headingId) id="{{ $headingId }}" @endif>{{ $title }}</h2>
        @if ($description)
            <p class="section-heading__description">{{ $description }}</p>
        @endif
    </div>

    @if ($link)
        <a class="section-heading__link" href="{{ $link }}">
            {{ $linkLabel }}
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    @endif
</div>
