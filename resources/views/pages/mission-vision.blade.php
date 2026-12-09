@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/mission-vision.css') }}">
@endpush

@section('title', 'Mission & Vision')
@section('meta_description', 'The official mission, vision, and organizational goals of the Municipality of San Pascual, Batangas will be published here.')

@section('content')
    <x-page-header
        eyebrow="About San Pascual"
        title="Mission & Vision"
        lead="The official direction and commitments of the Municipal Government of San Pascual, Batangas."
        :breadcrumbs="[['label' => 'About San Pascual']]"
    />

    <div class="page-content">
        <div class="container">
            <x-content-notice title="Official statements pending">
                The mission, vision, and organizational goals below are placeholders. They will be replaced with the municipality’s official statements once supplied for publication.
            </x-content-notice>

            <div class="row g-4 statement-grid">
                <div class="col-12 col-lg-6 d-flex">
                    <article class="statement-card statement-card--mission h-100">
                        <div class="statement-card__top">
                            <span class="statement-card__icon" aria-hidden="true"><i class="bi bi-compass"></i></span>
                            <span class="statement-card__label">Our direction</span>
                        </div>
                        <h2>Mission</h2>
                        <p class="statement-card__text">{{ $missionVision['mission'] }}</p>
                        <div class="statement-card__footer">
                            <span class="pending-label">Pending official publication</span>
                        </div>
                    </article>
                </div>

                <div class="col-12 col-lg-6 d-flex">
                    <article class="statement-card statement-card--vision h-100">
                        <div class="statement-card__top">
                            <span class="statement-card__icon" aria-hidden="true"><i class="bi bi-binoculars"></i></span>
                            <span class="statement-card__label">Our aspiration</span>
                        </div>
                        <h2>Vision</h2>
                        <p class="statement-card__text">{{ $missionVision['vision'] }}</p>
                        <div class="statement-card__footer">
                            <span class="pending-label">Pending official publication</span>
                        </div>
                    </article>
                </div>
            </div>

            <section class="page-subsection" aria-labelledby="goals-heading">
                <div class="page-subsection__heading">
                    <span class="eyebrow">Organizational goals</span>
                    <h2 id="goals-heading">Goals that guide our service</h2>
                    <p>Official organizational goals will be published here once they have been provided for public information.</p>
                </div>

                <div class="row g-4">
                    @foreach ($missionVision['goals'] as $goal)
                        <div class="col-12 col-md-4 d-flex">
                            <article class="goal-card h-100">
                                <span class="goal-card__number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="goal-card__icon" aria-hidden="true"><i class="bi bi-flag"></i></span>
                                <h3>{{ $goal['title'] }}</h3>
                                <p>{{ $goal['description'] }}</p>
                            </article>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="page-cta" aria-labelledby="mission-cta-heading">
                <div>
                    <span class="eyebrow eyebrow--inverse">Learn more</span>
                    <h2 id="mission-cta-heading">Discover the municipality behind the mandate</h2>
                    <p>Read the town profile or explore the latest municipal updates.</p>
                </div>
                <div class="page-cta__actions">
                    <a class="btn btn-light" href="{{ route('about.town-profile') }}">Town Profile</a>
                    <a class="btn btn-outline-light-custom" href="{{ route('about.news-events') }}">News &amp; Events</a>
                </div>
            </section>
        </div>
    </div>
@endsection
