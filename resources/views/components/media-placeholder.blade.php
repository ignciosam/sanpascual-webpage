@props([
    'icon' => 'image',
    'label' => 'Photograph placeholder',
    'variant' => 'light',
    'compact' => false,
])

<div {{ $attributes->class([
    'media-placeholder',
    'media-placeholder--' . $variant,
    'media-placeholder--compact' => $compact,
]) }} role="img" aria-label="{{ $label }}">
    <span class="media-placeholder__art" aria-hidden="true">
        <i class="bi bi-{{ $icon }}"></i>
    </span>
    <span class="media-placeholder__label" aria-hidden="true">{{ $label }}</span>
</div>
