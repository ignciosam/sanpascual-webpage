@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pages/article.css') }}">

    @if ($contentType === 'event')
        <link rel="stylesheet" href="{{ asset('css/pages/article-event.css') }}">
    @endif
@endpush

@section('title', $item['title'])
@section('meta_description', $item['excerpt'])

@section('content')
    @php
        $published = \Illuminate\Support\Carbon::parse($item['date']);
        $pageInfo = match ($contentType) {
            'news' => [
                'label' => 'News',
                'eyebrow' => 'Municipal news',
                'back_label' => 'Back to News & Events',
                'hash' => '#news',
                'icon' => 'newspaper',
                'date_label' => 'Published',
            ],
            'announcement' => [
                'label' => 'Announcement',
                'eyebrow' => 'Public announcement',
                'back_label' => 'Back to News & Events',
                'hash' => '#announcements',
                'icon' => 'megaphone',
                'date_label' => 'Published',
            ],
            'event' => [
                'label' => 'Event',
                'eyebrow' => 'Community event',
                'back_label' => 'Back to News & Events',
                'hash' => '#events',
                'icon' => 'calendar-event',
                'date_label' => 'Event date',
            ],
        };
    @endphp

    <x-page-header
        :eyebrow="$pageInfo['eyebrow']"
        :title="$item['title']"
        :lead="$item['excerpt']"
        :breadcrumbs="[
            ['label' => 'About San Pascual'],
            ['label' => 'News & Events', 'url' => route('about.news-events') . $pageInfo['hash']],
            ['label' => $pageInfo['label']],
        ]"
    />

    <div class="page-content">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-8">
                    <article class="article-shell">
                        <figure class="article-shell__media">
                            <x-media-placeholder
                                :icon="$pageInfo['icon']"
                                :label="$pageInfo['label'] . ' photograph placeholder'"
                            />
                        </figure>

                        <div class="article-shell__body">
                            <div class="article-shell__meta">
                                <time datetime="{{ $item['date'] }}">{{ $pageInfo['date_label'] }} {{ $published->format('F j, Y') }}</time>
                                <span class="sample-badge">Sample content</span>
                            </div>

                            <x-content-notice title="Placeholder article">
                                This detail page demonstrates the article layout. The full official content will be published once verified information is supplied.
                            </x-content-notice>

                            @foreach ($item['body'] as $introduction => $paragraph)
                                <p @class(['article-lead' => $introduction === 0])>{{ $paragraph }}</p>
                            @endforeach

                            @if ($contentType === 'event')
                                <div class="article-event-box">
                                    <h2 class="h5">Event information</h2>
                                    <dl>
                                        <div>
                                            <dt>Date</dt>
                                            <dd><time datetime="{{ $item['date'] }}">{{ $published->format('l, F j, Y') }}</time></dd>
                                        </div>
                                        <div>
                                            <dt>Time</dt>
                                            <dd>{{ $item['time'] }}</dd>
                                        </div>
                                        <div>
                                            <dt>Venue</dt>
                                            <dd>{{ $item['venue'] }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            @endif

                            <footer class="article-shell__footer">
                                <a class="btn btn-outline-maroon" href="{{ route('about.news-events') . $pageInfo['hash'] }}">
                                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                                    {{ $pageInfo['back_label'] }}
                                </a>
                            </footer>
                        </div>
                    </article>
                </div>

                <aside class="col-lg-4" aria-label="Article information">
                    <div class="fact-card">
                        <div class="fact-card__header">
                            <span class="fact-card__icon" aria-hidden="true"><i class="bi bi-{{ $pageInfo['icon'] }}"></i></span>
                            <div>
                                <span class="eyebrow eyebrow--compact">Update details</span>
                                <h2>{{ $pageInfo['label'] }} information</h2>
                            </div>
                        </div>

                        <dl class="fact-list">
                            <div class="fact-list__row">
                                <dt>{{ $pageInfo['date_label'] }}</dt>
                                <dd><time datetime="{{ $item['date'] }}">{{ $published->format('F j, Y') }}</time></dd>
                            </div>
                            @if ($contentType === 'event')
                                <div class="fact-list__row">
                                    <dt>Time</dt>
                                    <dd>{{ $item['time'] }}</dd>
                                </div>
                                <div class="fact-list__row">
                                    <dt>Venue</dt>
                                    <dd>{{ $item['venue'] }}</dd>
                                </div>
                            @endif
                            <div class="fact-list__row">
                                <dt>Status</dt>
                                <dd><span class="fact-list__pending">Placeholder</span></dd>
                            </div>
                        </dl>

                        <p class="fact-card__note">
                            <i class="bi bi-info-circle" aria-hidden="true"></i>
                            This entry is sample content for the initial frontend build.
                        </p>
                    </div>

                    <div class="sidebar-link-card">
                        <span class="eyebrow eyebrow--compact">Continue exploring</span>
                        <h2>Municipal updates</h2>
                        <ul>
                            <li>
                                <a href="{{ route('about.news-events') }}#news">
                                    <span><i class="bi bi-newspaper" aria-hidden="true"></i> News</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about.news-events') }}#announcements">
                                    <span><i class="bi bi-megaphone" aria-hidden="true"></i> Announcements</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about.news-events') }}#events">
                                    <span><i class="bi bi-calendar-event" aria-hidden="true"></i> Events</span>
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
