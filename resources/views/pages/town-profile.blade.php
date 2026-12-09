@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/town-profile.css') }}">
@endpush

@section('title', 'Town Profile')
@section('meta_description', 'Municipal profile of San Pascual, Batangas, including overview, location, demographics, and barangays. Official content is forthcoming.')

@section('content')
    <x-page-header
        eyebrow="About San Pascual"
        title="Town Profile"
        lead="A concise profile of the Municipality of San Pascual, Batangas. Verified municipal information will be published here."
        :breadcrumbs="[['label' => 'About San Pascual']]"
    />

    <div class="page-content">
        <div class="container">
            <x-content-notice title="Official content pending">
                The municipal profile is being prepared for publication. Placeholder sections below show how verified information will be presented.
            </x-content-notice>

            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <article class="editorial-card">
                        <figure class="editorial-card__media">
                            <x-media-placeholder
                                icon="bank2"
                                label="Official municipal photograph placeholder"
                            />
                        </figure>

                        <div class="editorial-card__body">
                            <span class="eyebrow">Municipal overview</span>
                            <h2>About the municipality</h2>

                            @foreach ($profile['overview_paragraphs'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach

                            <div class="editorial-card__pending">
                                <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                                <span>Verified municipal information has not yet been supplied for this page.</span>
                            </div>
                        </div>
                    </article>

                    <div class="row g-4 profile-info-cards">
                        <div class="col-12 col-md-4 d-flex">
                            <article class="info-card h-100">
                                <span class="info-card__icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
                                <span class="info-card__kicker">Location</span>
                                <h2 class="info-card__title">Where we are</h2>
                                <p>{{ $profile['location_text'] }}</p>
                                <span class="pending-label">Pending official data</span>
                            </article>
                        </div>

                        <div class="col-12 col-md-4 d-flex">
                            <article class="info-card h-100">
                                <span class="info-card__icon" aria-hidden="true"><i class="bi bi-people"></i></span>
                                <span class="info-card__kicker">Demographics</span>
                                <h2 class="info-card__title">Our population</h2>
                                <p>{{ $profile['demographics_text'] }}</p>
                                <span class="pending-label">Pending official data</span>
                            </article>
                        </div>

                        <div class="col-12 col-md-4 d-flex">
                            <article class="info-card h-100">
                                <span class="info-card__icon" aria-hidden="true"><i class="bi bi-diagram-3"></i></span>
                                <span class="info-card__kicker">Barangays</span>
                                <h2 class="info-card__title">Our communities</h2>
                                <p>{{ $profile['barangays_text'] }}</p>
                                <span class="pending-label">Pending official data</span>
                            </article>
                        </div>
                    </div>
                </div>

                <aside class="col-lg-4" aria-label="Town profile at a glance">
                    <div class="fact-card">
                        <div class="fact-card__header">
                            <span class="fact-card__icon" aria-hidden="true"><i class="bi bi-clipboard-data"></i></span>
                            <div>
                                <span class="eyebrow eyebrow--compact">San Pascual</span>
                                <h2>At a glance</h2>
                            </div>
                        </div>

                        <dl class="fact-list">
                            @foreach ($profile['facts'] as $fact)
                                <div class="fact-list__row">
                                    <dt>{{ $fact['label'] }}</dt>
                                    <dd>
                                        @if ($fact['value'])
                                            {{ $fact['value'] }}
                                        @else
                                            <span class="fact-list__pending">To be provided</span>
                                        @endif
                                    </dd>
                                </div>
                            @endforeach
                        </dl>

                        <p class="fact-card__note">
                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                            Official figures will be published after verification.
                        </p>
                    </div>

                    <div class="sidebar-link-card">
                        <span class="eyebrow eyebrow--compact">Continue reading</span>
                        <h2>Related pages</h2>
                        <ul>
                            <li>
                                <a href="{{ route('about.history') }}">
                                    <span><i class="bi bi-book" aria-hidden="true"></i> History</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about.mission-vision') }}">
                                    <span><i class="bi bi-compass" aria-hidden="true"></i> Mission &amp; Vision</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about.attractions') }}">
                                    <span><i class="bi bi-map" aria-hidden="true"></i> Attractions</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection
