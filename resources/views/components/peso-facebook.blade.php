@include('components.facebook-feed', [
    'headingId' => 'peso-facebook-heading',
    'kicker' => 'Public Employment Service Office',
    'pageTitle' => 'PESO Facebook page',
    'url' => config('municipality.peso_facebook_page_url'),
    'description' => 'Follow PESO San Pascual on Facebook for employment updates and announcements.',
    'embedMode' => 'feed',
    'embedHeight' => 270,
])
