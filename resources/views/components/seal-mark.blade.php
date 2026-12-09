@props([
    'label' => 'Municipal seal placeholder',
])

<span {{ $attributes->class(['seal-mark']) }} role="img" aria-label="{{ $label }}">
    <span class="seal-mark__ring" aria-hidden="true">
        <span class="seal-mark__star"><i class="bi bi-star-fill"></i></span>
        <span class="seal-mark__monogram">SP</span>
    </span>
</span>
