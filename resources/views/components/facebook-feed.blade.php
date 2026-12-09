@php
    $hasPage = filled($url);
@endphp

<section class="sidebar-card facebook-card" aria-labelledby="{{ $headingId }}">
    <div class="facebook-card__header">
        <span class="facebook-card__logo" aria-hidden="true">
            <i class="bi bi-facebook"></i>
        </span>
        <div>
            <span class="sidebar-card__kicker">{{ $kicker }}</span>
            <h2 class="facebook-card__title" id="{{ $headingId }}">{{ $pageTitle }}</h2>
        </div>
    </div>

    @if ($hasPage)
        <div class="facebook-card__body">
            <p class="facebook-card__description">{{ $description }}</p>
            <a class="facebook-card__url" href="{{ $url }}" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-facebook" aria-hidden="true"></i>
                <span>{{ $url }}</span>
                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
            </a>
        </div>
    @else
        <div class="facebook-card__body">
            <div class="facebook-card__placeholder">
                <span class="facebook-card__placeholder-icon" aria-hidden="true">
                    <i class="bi bi-facebook"></i>
                </span>
                <div>
                    <strong>Official page link</strong>
                    <p>{{ $description }}</p>
                </div>
            </div>
            <span class="placeholder-label">Link placeholder</span>
        </div>
    @endif
</section>
