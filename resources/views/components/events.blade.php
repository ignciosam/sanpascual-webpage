<section class="updates-panel updates-panel--events" aria-labelledby="events-heading">
    <div class="updates-panel__header">
        <div class="updates-panel__title-group">
            <span class="updates-panel__icon" aria-hidden="true">
                <i class="bi bi-calendar-event"></i>
            </span>
            <div>
                <span class="updates-panel__kicker">Mark your calendar</span>
                <h3 class="updates-panel__title" id="events-heading">Events &amp; activities</h3>
            </div>
        </div>
        <a class="updates-panel__view-all" href="{{ route('about.news-events') }}#events">
            View all
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>

    <div class="updates-panel__body">
        <ul class="event-list">
            @foreach ($events as $event)
                @php($eventDate = \Illuminate\Support\Carbon::parse($event['date']))
                <li class="event-item">
                    <article class="event-item__article">
                        <a class="event-item__media" href="{{ route('events.show', $event['slug']) }}" tabindex="-1" aria-hidden="true">
                            <x-media-placeholder
                                icon="calendar-event"
                                label="Event photograph placeholder"
                                compact
                            />
                        </a>

                        <div class="event-item__copy">
                            <h4 class="event-item__title">
                                <a href="{{ route('events.show', $event['slug']) }}">{{ $event['title'] }}</a>
                            </h4>
                            <p class="event-item__meta">
                                <span>
                                    <i class="bi bi-calendar3" aria-hidden="true"></i>
                                    <time datetime="{{ $event['date'] }}">{{ $eventDate->format('M j, Y') }}</time>
                                </span>
                                <span>
                                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                    {{ $event['venue'] }}
                                </span>
                            </p>
                            <p class="event-item__excerpt">{{ \Illuminate\Support\Str::limit($event['excerpt'], 78) }}</p>
                            <a class="item-link" href="{{ route('events.show', $event['slug']) }}">
                                View details
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>
    </div>
</section>
