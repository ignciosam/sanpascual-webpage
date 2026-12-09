@props([
    'title' => 'Official content pending',
    'icon' => 'info-circle',
])

<div {{ $attributes->merge(['class' => 'content-notice']) }} role="note">
    <span class="content-notice__icon" aria-hidden="true">
        <i class="bi bi-{{ $icon }}"></i>
    </span>
    <div class="content-notice__copy">
        <p class="content-notice__title">{{ $title }}</p>
        <div class="content-notice__text">{{ $slot }}</div>
    </div>
</div>
