@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/attractions.css') }}">
@endpush

@section('title', 'Attractions')
@section('meta_description', 'Tourist destinations, landmarks, and local attractions in San Pascual, Batangas. Official information is forthcoming.')

@section('content')
    <x-page-header
        eyebrow="About San Pascual"
        title="Attractions"
        lead="A curated guide to the places, landmarks, and local destinations of San Pascual, Batangas."
        :breadcrumbs="[['label' => 'About San Pascual']]"
    />

    <div class="page-content">
        <div class="container">
            <x-content-notice title="Official attraction information pending">
                Attraction names, descriptions, and visitor guidance have not yet been supplied. The cards below are ready to display verified destinations.
            </x-content-notice>

            <div class="page-section-intro">
                <div>
                    <span class="eyebrow">Places to discover</span>
                    <h2>Explore San Pascual</h2>
                </div>
                <p>
                    This section will introduce the municipality’s notable places and experiences. Each published entry will
                    include verified details for visitors and residents.
                </p>
            </div>

            <div class="row g-4">
                @foreach ($attractions as $attraction)
                    <div class="col-12 col-sm-6 col-lg-4 d-flex">
                        <article class="attraction-card h-100">
                            <div class="attraction-card__media">
                                <x-media-placeholder
                                    icon="geo-alt"
                                    label="Attraction photograph placeholder"
                                />
                            </div>
                            <div class="attraction-card__body">
                                <span class="attraction-card__category">{{ $attraction['category'] }}</span>
                                <h3>{{ $attraction['name'] }}</h3>
                                <p>{{ $attraction['description'] }}</p>
                                <span class="attraction-card__status">
                                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                                    Details forthcoming
                                </span>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <section class="page-cta" aria-labelledby="attractions-cta-heading">
                <div>
                    <span class="eyebrow eyebrow--inverse">Official updates</span>
                    <h2 id="attractions-cta-heading">Attraction details will be published here</h2>
                    <p>Check the municipal news and events page, or contact the Municipal Hall for assistance.</p>
                </div>
                <div class="page-cta__actions">
                    <a class="btn btn-light" href="{{ route('about.news-events') }}">News &amp; Events</a>
                    <a class="btn btn-outline-light-custom" href="{{ route('contact') }}">Contact Us</a>
                </div>
            </section>
        </div>
    </div>
@endsection
