@php
    $weather = config('municipality.weather');
    $hasWidget = filled($weather['widget_url']);
    $hasApi = filled($weather['api_endpoint']);
@endphp

<section
    class="sidebar-card weather-card"
    aria-labelledby="weather-heading"
    data-weather-widget
    data-api-endpoint="{{ $hasApi ? $weather['api_endpoint'] : '' }}"
>
    <div class="weather-card__header">
        <div class="weather-card__heading">
            <span class="weather-card__icon" aria-hidden="true">
                <i class="bi bi-cloud-sun"></i>
            </span>
            <div>
                <span class="sidebar-card__kicker">Local conditions</span>
                <h2 class="weather-card__title" id="weather-heading">Weather</h2>
            </div>
        </div>
        <span class="weather-card__location">
            <i class="bi bi-geo-alt" aria-hidden="true"></i>
            {{ $weather['location'] }}
        </span>
    </div>

    <div class="weather-card__body">
        @if ($hasWidget)
            <div class="weather-card__embed">
                <iframe
                    src="{{ $weather['widget_url'] }}"
                    title="Meteoblue weather information for {{ $weather['location'] }}"
                    loading="lazy"
                ></iframe>
            </div>
        @else
            <div class="weather-state weather-state--placeholder" data-weather-placeholder @if ($hasApi) hidden @endif>
                <div class="weather-placeholder">
                    <span class="weather-placeholder__visual" aria-hidden="true">
                        <i class="bi bi-cloud-sun"></i>
                    </span>
                    <div class="weather-placeholder__copy">
                        <span class="weather-placeholder__temp">--&deg;</span>
                        <strong>Live weather pending</strong>
                        <p>Current conditions for {{ $weather['location'] }} will appear here once the Meteoblue integration is configured.</p>
                    </div>
                </div>
                <span class="placeholder-label">Integration placeholder</span>
            </div>

            <div class="weather-state weather-state--loading" data-weather-loading @unless ($hasApi) hidden @endunless role="status">
                <span class="weather-spinner" aria-hidden="true"></span>
                <div>
                    <strong>Loading weather</strong>
                    <p>Retrieving the latest conditions for {{ $weather['location'] }}.</p>
                </div>
            </div>

            <div class="weather-state weather-state--error" data-weather-error hidden role="alert">
                <span class="weather-state__icon weather-state__icon--error" aria-hidden="true">
                    <i class="bi bi-exclamation-triangle"></i>
                </span>
                <div>
                    <strong>Weather information is unavailable</strong>
                    <p>The weather service could not be reached. Please try again later.</p>
                    <button type="button" class="weather-retry" data-weather-retry>
                        Try again
                        <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <div class="weather-state weather-state--ready" data-weather-ready hidden aria-live="polite">
                <div class="weather-ready__main">
                    <span class="weather-ready__icon" data-weather-icon aria-hidden="true">
                        <i class="bi bi-cloud-sun"></i>
                    </span>
                    <div>
                        <span class="weather-ready__temp" data-weather-temperature>--&deg;</span>
                        <span class="weather-ready__condition" data-weather-condition>Condition unavailable</span>
                    </div>
                </div>
                <dl class="weather-ready__details">
                    <div>
                        <dt>Humidity</dt>
                        <dd data-weather-humidity>--</dd>
                    </div>
                    <div>
                        <dt>Wind</dt>
                        <dd data-weather-wind>--</dd>
                    </div>
                    <div>
                        <dt>Updated</dt>
                        <dd data-weather-updated>--</dd>
                    </div>
                </dl>
            </div>
        @endif
    </div>

    <div class="weather-card__footer">
        <span>Weather data by Meteoblue</span>
        <a href="{{ $weather['provider_url'] }}" target="_blank" rel="noopener noreferrer">
            meteoblue.com
            <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
</section>
