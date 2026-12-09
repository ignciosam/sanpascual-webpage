@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/services.css') }}">
@endpush

@section('title', 'Services')
@section('meta_description', 'Municipal services of the Municipality of San Pascual, Batangas. The official services directory is being prepared.')

@section('content')
    <x-page-header
        eyebrow="Municipal services"
        title="Services"
        lead="A future single point of access for municipal service information, requirements, and responsible offices."
    />

    <div class="page-content">
        <div class="container">
            <x-content-notice title="Services directory in preparation">
                The final list of municipal services and requirements has not yet been defined. This page provides the structure that will hold the official services directory.
            </x-content-notice>

            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <div class="page-section-intro page-section-intro--stacked">
                        <div>
                            <span class="eyebrow">Service information</span>
                            <h2>A clearer way to find municipal services</h2>
                        </div>
                        <p>
                            When published, this directory will help residents and visitors understand available municipal
                            services, what to prepare, and where to go. No specific service or requirement has been listed in
                            this initial build.
                        </p>
                    </div>

                    <div class="row g-3 service-features">
                        <div class="col-12 col-md-4 d-flex">
                            <article class="service-feature h-100">
                                <span class="service-feature__icon" aria-hidden="true"><i class="bi bi-journal-text"></i></span>
                                <h3>Service information</h3>
                                <p>Clear descriptions of official municipal services once supplied.</p>
                            </article>
                        </div>
                        <div class="col-12 col-md-4 d-flex">
                            <article class="service-feature h-100">
                                <span class="service-feature__icon" aria-hidden="true"><i class="bi bi-list-check"></i></span>
                                <h3>Requirements &amp; steps</h3>
                                <p>Official requirements, fees, and procedures will be published here.</p>
                            </article>
                        </div>
                        <div class="col-12 col-md-4 d-flex">
                            <article class="service-feature h-100">
                                <span class="service-feature__icon" aria-hidden="true"><i class="bi bi-building"></i></span>
                                <h3>Responsible office</h3>
                                <p>Contact details and office locations will be included for each service.</p>
                            </article>
                        </div>
                    </div>
                </div>

                <aside class="col-lg-4" aria-label="Service assistance">
                    <div class="support-card">
                        <span class="support-card__icon" aria-hidden="true"><i class="bi bi-headset"></i></span>
                        <span class="eyebrow eyebrow--compact">Assistance</span>
                        <h2>Need help at the Municipal Hall?</h2>
                        <p>
                            Official service counters, contact numbers, and office hours will be published once verified.
                            The contact page is ready for these details.
                        </p>
                        <div class="support-card__hours">
                            <span><i class="bi bi-clock" aria-hidden="true"></i> Office hours</span>
                            <strong>{{ config('municipality.office_hours') }}</strong>
                        </div>
                        <a class="btn btn-maroon w-100" href="{{ route('contact') }}">
                            Go to Contact Us
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </aside>
            </div>

            <section class="directory-shell" aria-labelledby="directory-heading">
                <div class="directory-shell__header">
                    <div>
                        <span class="eyebrow">Services directory</span>
                        <h2 id="directory-heading">Browse municipal services</h2>
                    </div>
                    <span class="directory-shell__status">
                        <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                        Official content pending
                    </span>
                </div>

                <div class="directory-shell__empty">
                    <span class="directory-shell__icon" aria-hidden="true"><i class="bi bi-grid-3x3-gap"></i></span>
                    <h3>Service listings are being prepared</h3>
                    <p>
                        The official service categories, requirements, and office contacts will appear in this content area.
                        The layout is ready to accommodate the directory once the municipality provides the information.
                    </p>
                    <div class="directory-shell__actions">
                        <a class="btn btn-maroon" href="{{ route('contact') }}">Contact the Municipal Hall</a>
                        <a class="btn btn-outline-maroon" href="{{ route('about.news-events') }}">View municipal updates</a>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
