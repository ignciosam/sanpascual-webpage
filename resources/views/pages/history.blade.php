@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/history.css') }}">
@endpush

@section('title', 'History')
@section('meta_description', 'The official history of San Pascual, Batangas will be published here once verified historical information is available.')

@section('content')
    <x-page-header
        eyebrow="About San Pascual"
        title="History"
        :lead="$history['lead']"
        :breadcrumbs="[['label' => 'About San Pascual']]"
    />

    <div class="page-content">
        <div class="container">
            <x-content-notice title="Official historical content pending">
                No historical accounts have been published for this initial build. The layout is ready for verified municipal history and archival material.
            </x-content-notice>

            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <article class="editorial-card">
                        <div class="editorial-card__body">
                            <span class="eyebrow">Municipal history</span>
                            <h2>The story of San Pascual</h2>

                            @foreach ($history['paragraphs'] as $index => $paragraph)
                                <p @class(['editorial-lead' => $index === 0])>{{ $paragraph }}</p>
                            @endforeach

                            <div class="history-divider" aria-hidden="true">
                                <span></span>
                                <i class="bi bi-bank2"></i>
                                <span></span>
                            </div>

                            <h3 class="editorial-subheading">Awaiting verified accounts</h3>
                            <p>
                                Historical details, dates, names, and significant events will be added only after they have been
                                reviewed and supplied for official publication. This page will then present a clear narrative of the
                                municipality’s past for residents, students, and visitors.
                            </p>

                            <div class="editorial-card__pending">
                                <i class="bi bi-hourglass-split" aria-hidden="true"></i>
                                <span>Official historical material will replace this placeholder content.</span>
                            </div>
                        </div>
                    </article>

                    <section class="page-subsection" aria-labelledby="history-sections-heading">
                        <div class="page-subsection__heading">
                            <span class="eyebrow">Prepared for publication</span>
                            <h2 id="history-sections-heading">What this page will contain</h2>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-4 d-flex">
                                <div class="mini-structure-card h-100">
                                    <span class="mini-structure-card__number">01</span>
                                    <h3>Historical narrative</h3>
                                    <p>A verified account of the municipality’s origins and development.</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 d-flex">
                                <div class="mini-structure-card h-100">
                                    <span class="mini-structure-card__number">02</span>
                                    <h3>Chronology</h3>
                                    <p>Significant milestones presented in a clear, accessible timeline.</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 d-flex">
                                <div class="mini-structure-card h-100">
                                    <span class="mini-structure-card__number">03</span>
                                    <h3>Heritage &amp; memory</h3>
                                    <p>Archival images, local heritage, and community recollections.</p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <aside class="col-lg-4" aria-label="History page information">
                    <div class="fact-card">
                        <div class="fact-card__header">
                            <span class="fact-card__icon" aria-hidden="true"><i class="bi bi-archive"></i></span>
                            <div>
                                <span class="eyebrow eyebrow--compact">Archive status</span>
                                <h2>Content pending</h2>
                            </div>
                        </div>
                        <p class="fact-card__intro">
                            Official historical records and documents are needed before this page can be completed.
                        </p>
                        <ul class="check-list">
                            <li><i class="bi bi-check2" aria-hidden="true"></i> Verified historical accounts</li>
                            <li><i class="bi bi-check2" aria-hidden="true"></i> Official records and references</li>
                            <li><i class="bi bi-check2" aria-hidden="true"></i> Archival photographs and material</li>
                        </ul>
                    </div>

                    <div class="sidebar-link-card">
                        <span class="eyebrow eyebrow--compact">Explore more</span>
                        <h2>About San Pascual</h2>
                        <ul>
                            <li>
                                <a href="{{ route('about.town-profile') }}">
                                    <span><i class="bi bi-geo-alt" aria-hidden="true"></i> Town Profile</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about.attractions') }}">
                                    <span><i class="bi bi-map" aria-hidden="true"></i> Attractions</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about.news-events') }}">
                                    <span><i class="bi bi-newspaper" aria-hidden="true"></i> News &amp; Events</span>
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
