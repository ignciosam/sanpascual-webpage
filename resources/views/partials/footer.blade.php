{{-- LOCKED: Shared footer. Do not edit from a page feature branch. --}}
@php
    $ph_now = now('Asia/Manila');
    $email = config('municipality.email');
    $trunkline = config('municipality.trunkline');
@endphp

<footer class="site-footer">
    <div class="footer-main">
        <div class="container">
            <div class="row g-4 g-lg-5 footer-main__grid">
                <div class="col-12 col-lg-3 col-xl-4">
                    <div class="footer-brand">
                        <a class="footer-brand__lockup" href="{{ route('home') }}" aria-label="San Pascual, Batangas — go to homepage">
                            <span class="footer-brand__seal-wrap">
                                <x-seal-mark
                                    class="footer-brand__seal"
                                    label="Municipal seal placeholder"
                                />
                            </span>
                            <span class="footer-brand__copy">
                                <span class="footer-brand__eyebrow">Municipality of</span>
                                <span class="footer-brand__name">San Pascual, Batangas</span>
                            </span>
                        </a>
                        <p class="footer-brand__description">
                            The official online information platform of the Municipal Government of San Pascual, Batangas.
                        </p>
                        <a class="footer-brand__website" href="{{ route('home') }}">
                            <i class="bi bi-globe2" aria-hidden="true"></i>
                            Official municipal website
                        </a>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <h2 class="footer-heading">Municipal Hall</h2>
                    <address class="footer-address">
                        <p>
                            <i class="bi bi-geo-alt" aria-hidden="true"></i>
                            <span>
                                {{ config('municipality.address.line_1') }}<br>
                                {{ config('municipality.address.line_2') }}
                            </span>
                        </p>
                        <p>
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <span>
                                @if ($email)
                                    <a href="mailto:{{ $email }}">{{ $email }}</a>
                                @else
                                    Official email to be provided
                                @endif
                            </span>
                        </p>
                        <p>
                            <i class="bi bi-clock" aria-hidden="true"></i>
                            <span>{{ config('municipality.office_hours') }}</span>
                        </p>
                    </address>
                </div>

                <div class="col-12 col-sm-6 col-lg-3 col-xl-2">
                    <h2 class="footer-heading">Contact</h2>
                    <ul class="footer-contact">
                        <li>
                            <span class="footer-contact__label">Municipal telephone</span>
                            <span class="footer-contact__value">
                                @if ($trunkline)
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $trunkline) }}">{{ $trunkline }}</a>
                                @else
                                    To be provided
                                @endif
                            </span>
                        </li>
                        <li>
                            <span class="footer-contact__label">National emergency</span>
                            <a class="footer-contact__emergency" href="tel:911">
                                <i class="bi bi-telephone-fill" aria-hidden="true"></i> 911
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-lg-3">
                    <h2 class="footer-heading">Government links</h2>
                    <ul class="footer-links">
                        @foreach (config('municipality.government_links') as $link)
                            <li>
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer">
                                    {{ $link['label'] }}
                                    <span class="visually-hidden">(opens in a new tab)</span>
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="footer-timebar">
                <div class="footer-timebar__label">
                    <span class="footer-timebar__dot" aria-hidden="true"></span>
                    Philippine Standard Time
                </div>
                <div class="footer-timebar__clock">
                    <time id="ph-date" datetime="{{ $ph_now->toIso8601String() }}">{{ $ph_now->format('l, F j, Y') }}</time>
                    <span class="footer-timebar__separator" aria-hidden="true"></span>
                    <time id="ph-time" datetime="{{ $ph_now->toIso8601String() }}">{{ $ph_now->format('g:i:s A') }}</time>
                    <span class="footer-timebar__zone">PHT &middot; UTC+8</span>
                </div>
            </div>
        </div>
    </div>

    <div class="copyright-bar">
        <div class="container">
            <p class="copyright-bar__notice">
                &copy; <span id="footer-year">{{ $ph_now->format('Y') }}</span>
                Municipality of San Pascual, Batangas. All Rights Reserved.
            </p>
            <p class="copyright-bar__origin">
                Republic of the Philippines <span aria-hidden="true">&middot;</span> Province of Batangas
            </p>
        </div>
    </div>
</footer>
