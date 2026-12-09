<section class="news-section" aria-labelledby="news-heading">
    <x-section-heading
        eyebrow="Newsroom"
        title="News & updates"
        :link="route('about.news-events') . '#news'"
        link-label="View all news"
        heading-id="news-heading"
    />

    <div class="news-list">
        @foreach ($news as $article)
            @php($published = \Illuminate\Support\Carbon::parse($article['date']))
            <article class="news-item">
                <a class="news-item__media" href="{{ route('news.show', $article['slug']) }}" tabindex="-1" aria-hidden="true">
                    <x-media-placeholder
                        icon="newspaper"
                        label="News photograph placeholder"
                        compact
                    />
                </a>

                <div class="news-item__copy">
                    <div class="news-item__meta">
                        <time datetime="{{ $article['date'] }}">{{ $published->format('F j, Y') }}</time>
                    </div>
                    <h3 class="news-item__title">
                        <a href="{{ route('news.show', $article['slug']) }}">{{ $article['title'] }}</a>
                    </h3>
                    <p class="news-item__excerpt">{{ \Illuminate\Support\Str::limit($article['excerpt'], 168) }}</p>
                    <a class="item-link" href="{{ route('news.show', $article['slug']) }}">
                        Read more
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>
