@php
    $slideCount = count($slides);
@endphp

<section class="home-slideshow" aria-label="Featured municipal updates">
    <div id="homepageCarousel" class="carousel slide home-slideshow__carousel" data-bs-touch="true">
        <div class="carousel-indicators">
            @foreach ($slides as $slide)
                <button
                    type="button"
                    data-bs-target="#homepageCarousel"
                    data-bs-slide-to="{{ $loop->index }}"
                    class="{{ $loop->first ? 'active' : '' }}"
                    @if ($loop->first) aria-current="true" @endif
                    aria-label="Show slide {{ $loop->iteration }} of {{ $slideCount }}: {{ $slide['title'] }}"
                ></button>
            @endforeach
        </div>

        <div class="carousel-inner">
            @foreach ($slides as $slide)
                <div
                    class="carousel-item {{ $loop->first ? 'active' : '' }}"
                    role="group"
                    aria-roledescription="slide"
                    aria-label="{{ $loop->iteration }} of {{ $slideCount }}"
                >
                    <div class="home-slideshow__media">
                        <x-media-placeholder
                            :icon="$slide['icon']"
                            :label="$slide['placeholder_label']"
                            variant="dark"
                            class="home-slideshow__placeholder"
                        />
                        <span class="home-slideshow__credit">
                            <i class="bi bi-camera" aria-hidden="true"></i>
                            Photo placeholder
                        </span>
                    </div>

                    <div class="carousel-caption home-slideshow__caption">
                        <span class="home-slideshow__kicker">{{ $slide['kicker'] }}</span>
                        <h2 class="home-slideshow__title">{{ $slide['title'] }}</h2>
                        <p class="home-slideshow__description">{{ $slide['description'] }}</p>
                        <a class="btn btn-light home-slideshow__cta" href="{{ route($slide['cta_route']) }}">
                            {{ $slide['cta_label'] }}
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#homepageCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous slide</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homepageCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next slide</span>
        </button>
    </div>
</section>
