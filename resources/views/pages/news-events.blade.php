@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/news-events.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/announcements.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/events.css') }}">
@endpush

@section('title', 'News & Events')
@section('meta_description', 'Municipal news, public announcements, and upcoming events from the Municipality of San Pascual, Batangas.')

@section('content')
    <x-page-header
        eyebrow="About San Pascual"
        title="News & Events"
        lead="Official municipal news, public announcements, and community activities in one place."
        :breadcrumbs="[['label' => 'About San Pascual']]"
    />

    <div class="page-content">
        <div class="container">
            <x-content-notice title="Sample updates">
                All entries below are placeholder samples for the initial frontend build. Official news, announcements, and events will replace them.
            </x-content-notice>

            <div class="updates-hub">
                <ul class="nav nav-tabs site-tabs" id="updatesTabs" role="tablist" aria-label="Municipal updates">
                    <li class="nav-item" role="presentation">
                        <button
                            class="nav-link active"
                            id="news-tab"
                            type="button"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#news-pane"
                            data-update-tab="news"
                            aria-controls="news-pane"
                            aria-selected="true"
                        >
                            <i class="bi bi-newspaper" aria-hidden="true"></i>
                            News
                            <span class="site-tabs__count">{{ $news->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button
                            class="nav-link"
                            id="announcements-tab"
                            type="button"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#announcements-pane"
                            data-update-tab="announcements"
                            aria-controls="announcements-pane"
                            aria-selected="false"
                        >
                            <i class="bi bi-megaphone" aria-hidden="true"></i>
                            Announcements
                            <span class="site-tabs__count">{{ $announcements->count() }}</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button
                            class="nav-link"
                            id="events-tab"
                            type="button"
                            role="tab"
                            data-bs-toggle="tab"
                            data-bs-target="#events-pane"
                            data-update-tab="events"
                            aria-controls="events-pane"
                            aria-selected="false"
                        >
                            <i class="bi bi-calendar-event" aria-hidden="true"></i>
                            Events
                            <span class="site-tabs__count">{{ $events->count() }}</span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content site-tab-content" id="updatesTabsContent">
                    <div class="tab-pane fade show active" id="news-pane" role="tabpanel" aria-labelledby="news-tab" tabindex="0">
                        <h2 class="visually-hidden">Municipal news</h2>

                        <div class="row g-4">
                            @foreach ($news as $article)
                                @php($published = \Illuminate\Support\Carbon::parse($article['date']))
                                <div class="col-12 col-md-6 d-flex">
                                    <article class="archive-card h-100">
                                        <a class="archive-card__media" href="{{ route('news.show', $article['slug']) }}" tabindex="-1" aria-hidden="true">
                                            <x-media-placeholder
                                                icon="newspaper"
                                                label="News photograph placeholder"
                                            />
                                        </a>
                                        <div class="archive-card__body">
                                            <div class="archive-card__meta">
                                                <time datetime="{{ $article['date'] }}">{{ $published->format('F j, Y') }}</time>
                                            </div>
                                            <h3 class="archive-card__title">
                                                <a href="{{ route('news.show', $article['slug']) }}">{{ $article['title'] }}</a>
                                            </h3>
                                            <p class="archive-card__excerpt">{{ $article['excerpt'] }}</p>
                                            <a class="item-link" href="{{ route('news.show', $article['slug']) }}">
                                                Read more
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="tab-pane fade" id="announcements-pane" role="tabpanel" aria-labelledby="announcements-tab" tabindex="0">
                        <h2 class="visually-hidden">Public announcements</h2>

                        <div class="announcement-archive">
                            @foreach ($announcements as $announcement)
                                @php($published = \Illuminate\Support\Carbon::parse($announcement['date']))
                                <article class="archive-announcement">
                                    <time class="archive-announcement__date" datetime="{{ $announcement['date'] }}">
                                        <span>{{ $published->format('d') }}</span>
                                        <strong>{{ $published->format('M') }}</strong>
                                        <small>{{ $published->format('Y') }}</small>
                                    </time>

                                    <div class="archive-announcement__copy">
                                        <h3>
                                            <a href="{{ route('announcements.show', $announcement['slug']) }}">{{ $announcement['title'] }}</a>
                                        </h3>
                                        <p>{{ $announcement['excerpt'] }}</p>
                                        <a class="item-link" href="{{ route('announcements.show', $announcement['slug']) }}">
                                            Read more
                                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <div class="tab-pane fade" id="events-pane" role="tabpanel" aria-labelledby="events-tab" tabindex="0">
                        <h2 class="visually-hidden">Upcoming events and activities</h2>

                        <div class="row g-4">
                            @foreach ($events as $event)
                                @php($eventDate = \Illuminate\Support\Carbon::parse($event['date']))
                                <div class="col-12 col-md-6 d-flex">
                                    <article class="archive-card archive-card--event h-100">
                                        <a class="archive-card__media" href="{{ route('events.show', $event['slug']) }}" tabindex="-1" aria-hidden="true">
                                            <x-media-placeholder
                                                icon="calendar-event"
                                                label="Event photograph placeholder"
                                            />
                                            <span class="archive-card__date-badge">
                                                <span>{{ $eventDate->format('d') }}</span>
                                                <small>{{ $eventDate->format('M') }}</small>
                                            </span>
                                        </a>
                                        <div class="archive-card__body">
                                            <div class="archive-card__meta">
                                                <time datetime="{{ $event['date'] }}">{{ $eventDate->format('F j, Y') }}</time>
                                            </div>
                                            <h3 class="archive-card__title">
                                                <a href="{{ route('events.show', $event['slug']) }}">{{ $event['title'] }}</a>
                                            </h3>
                                            <p class="archive-card__event-meta">
                                                <span><i class="bi bi-clock" aria-hidden="true"></i> {{ $event['time'] }}</span>
                                                <span><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $event['venue'] }}</span>
                                            </p>
                                            <p class="archive-card__excerpt">{{ $event['excerpt'] }}</p>
                                            <a class="item-link" href="{{ route('events.show', $event['slug']) }}">
                                                View details
                                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </article>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
