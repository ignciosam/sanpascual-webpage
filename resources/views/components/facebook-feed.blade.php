@php
    $hasPage = filled($url);
    $embedMode = $embedMode ?? 'feed';
    $embedHeight = $embedHeight ?? 500;
    $isFeedOnly = $embedMode === 'feed';
@endphp

<section class="sidebar-card facebook-card facebook-card--{{ $embedMode }}" aria-labelledby="{{ $headingId }}">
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

            {{-- Official Facebook Page Plugin. "page" mode keeps the full header and follower count; "feed" mode uses the compact timeline. --}}
            <div class="facebook-card__embed">
                <iframe
                    data-facebook-embed
                    data-facebook-href="{{ $url }}"
                    data-facebook-tabs="{{ $isFeedOnly ? 'timeline' : '' }}"
                    data-facebook-height="{{ $embedHeight }}"
                    data-facebook-small-header="{{ $isFeedOnly ? 'true' : 'false' }}"
                    data-facebook-hide-cover="{{ $isFeedOnly ? 'true' : 'false' }}"
                    data-facebook-show-facepile="{{ $isFeedOnly ? 'false' : 'true' }}"
                    title="{{ $pageTitle }} on Facebook"
                    width="340"
                    height="{{ $embedHeight }}"
                    style="border: none; overflow: hidden;"
                    scrolling="no"
                    frameborder="0"
                    allowfullscreen="true"
                    allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                    loading="lazy"
                ></iframe>
                <noscript>
                    <p class="facebook-card__embed-fallback">
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer">Open {{ $pageTitle }} on Facebook</a>
                    </p>
                </noscript>
            </div>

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
