@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/home.css') }}">
@endpush

@section('title', 'Official Website')
@section('meta_description', 'Official website of the Municipality of San Pascual, Batangas. Find municipal announcements, events, news, emergency contacts, services, and information about the municipality.')

@section('body_class', 'page-home')

@section('content')
    <div class="home-page">
        <div class="container home-page__container">
            <h1 class="visually-hidden">Official website of the Municipality of San Pascual, Batangas</h1>

            <div class="row home-layout">
                <div class="col-12 home-main">
                    @include('components.slideshow')

                    <div class="home-block">
                        @include('components.mayor')
                    </div>

                    <section class="home-updates" aria-label="Announcements and events">
                        <x-section-heading
                            eyebrow="Community updates"
                            title="Announcements & events"
                            :link="route('about.news-events')"
                            link-label="View all updates"
                        />

                        <div class="row g-3 align-items-stretch">
                            <div class="col-12 col-md-6 d-flex">
                                @include('components.announcements')
                            </div>
                            <div class="col-12 col-md-6 d-flex">
                                @include('components.events')
                            </div>
                        </div>
                    </section>

                    <div class="home-block">
                        @include('components.news')
                    </div>
                </div>

                <div class="col-12 home-sidebar-col">
                    @include('partials.sidebar')
                </div>
            </div>
        </div>
    </div>
@endsection
