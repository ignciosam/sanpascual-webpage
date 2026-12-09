<aside class="home-sidebar" aria-label="Emergency contacts and municipal resources">
    @include('components.emergency-hotlines', [
        'hotlines' => $hotlines,
        'hotlineNote' => $hotlineNote,
    ])

    @include('components.facebook-feed', [
        'headingId' => 'municipal-facebook-heading',
        'kicker' => 'Social media',
        'pageTitle' => 'Municipal Facebook page',
        'url' => config('municipality.facebook_page_url'),
        'description' => 'Follow the official Facebook page of the Municipality of San Pascual for announcements and community updates.',
        'embedMode' => 'page',
        'embedHeight' => 290,
    ])

    @include('components.peso-facebook')

    @include('components.weather')

    @include('components.municipal-map')
</aside>
