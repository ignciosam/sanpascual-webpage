<section class="updates-panel" aria-labelledby="announcements-heading">
    <div class="updates-panel__header">
        <div class="updates-panel__title-group">
            <span class="updates-panel__icon" aria-hidden="true">
                <i class="bi bi-megaphone"></i>
            </span>
            <div>
                <span class="updates-panel__kicker">Latest notices</span>
                <h3 class="updates-panel__title" id="announcements-heading">Announcements</h3>
            </div>
        </div>
        <a class="updates-panel__view-all" href="{{ route('about.news-events') }}#announcements">
            View all
            <i class="bi bi-arrow-right" aria-hidden="true"></i>
        </a>
    </div>

    <div class="updates-panel__body">
        <ul class="announcement-list">
            @foreach ($announcements as $announcement)
                @php($published = \Illuminate\Support\Carbon::parse($announcement['date']))
                <li class="announcement-item">
                    <article>
                        <time class="announcement-item__date" datetime="{{ $announcement['date'] }}">
                            <span class="announcement-item__day">{{ $published->format('d') }}</span>
                            <span class="announcement-item__month">{{ $published->format('M') }}</span>
                            <span class="announcement-item__year">{{ $published->format('Y') }}</span>
                        </time>

                        <div class="announcement-item__copy">
                            <h4 class="announcement-item__title">
                                <a href="{{ route('announcements.show', $announcement['slug']) }}">{{ $announcement['title'] }}</a>
                            </h4>
                            <p class="announcement-item__excerpt">{{ \Illuminate\Support\Str::limit($announcement['excerpt'], 108) }}</p>
                            <a class="item-link" href="{{ route('announcements.show', $announcement['slug']) }}">
                                Read more
                                <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </li>
            @endforeach
        </ul>
    </div>
</section>
