@props([
    'eyebrow' => 'Official page',
    'title',
    'lead' => null,
    'breadcrumbs' => [],
])

<section class="page-hero">
    <span class="page-hero__pattern" aria-hidden="true"></span>
    <x-seal-mark
        class="page-hero__watermark"
        label="Municipal seal placeholder"
        aria-hidden="true"
    />

    <div class="container">
        <nav class="page-hero__breadcrumb" aria-label="Breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                @foreach ($breadcrumbs as $crumb)
                    <li class="breadcrumb-item">
                        @if (! empty($crumb['url']))
                            <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                        @else
                            <span>{{ $crumb['label'] }}</span>
                        @endif
                    </li>
                @endforeach
                <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
            </ol>
        </nav>

        <div class="page-hero__content">
            <span class="eyebrow eyebrow--inverse">{{ $eyebrow }}</span>
            <h1>{{ $title }}</h1>
            @if ($lead)
                <p class="page-hero__lead">{{ $lead }}</p>
            @endif
        </div>
    </div>
</section>
