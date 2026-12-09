@php
    $map = config('municipality.map');
@endphp

<section class="sidebar-card map-card" aria-labelledby="map-heading">
    <div class="map-card__header">
        <div>
            <span class="sidebar-card__kicker">Find us</span>
            <h2 class="map-card__title" id="map-heading">Municipal map</h2>
        </div>
        <span class="map-card__header-icon" aria-hidden="true">
            <i class="bi bi-map"></i>
        </span>
    </div>

    @if (filled($map['embed_url']))
        <div class="map-card__frame">
            <iframe
                src="{{ $map['embed_url'] }}"
                title="Map of San Pascual, Batangas"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
            ></iframe>
        </div>
    @else
        <div class="map-card__placeholder">
            <span class="placeholder-label map-card__badge">Map placeholder</span>
            <div class="map-card__art" aria-hidden="true">
                <span class="map-card__pin">
                    <i class="bi bi-geo-alt-fill"></i>
                </span>
            </div>
            <div class="map-card__overlay">
                <strong>San Pascual, Batangas</strong>
                <span>Interactive map integration pending</span>
            </div>
        </div>
    @endif

    <div class="map-card__footer">
        <p>
            <i class="bi bi-geo-alt" aria-hidden="true"></i>
            {{ config('municipality.address.full') }}
        </p>
        <a class="text-link" href="{{ $map['external_url'] }}" target="_blank" rel="noopener noreferrer">
            Open in Google Maps
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
</section>
