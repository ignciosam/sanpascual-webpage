<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Municipal identity
    |--------------------------------------------------------------------------
    |
    | These values describe the municipality and are shared by the header,
    | footer, and page metadata. Only verified information should be placed
    | here. Values marked as null are intentionally awaiting official data.
    |
    */

    'name' => 'San Pascual',
    'official_name' => 'Municipality of San Pascual',
    'display_name' => 'San Pascual, Batangas',
    'province' => 'Batangas',
    'region' => 'CALABARZON',
    'country' => 'Philippines',
    'tagline' => 'Official Website of the Municipal Government',

    /*
    |--------------------------------------------------------------------------
    | Contact information
    |--------------------------------------------------------------------------
    |
    | Official contact details have not yet been supplied for this initial
    | frontend build. Keep these values empty rather than inventing details.
    | Components display a clearly marked fallback while a value is null.
    |
    */

    'address' => [
        'line_1' => 'Aquino Avenue, Poblacion',
        'line_2' => 'San Pascual, Philippines, 4204',
        'full' => 'Aquino Avenue, Poblacion, San Pascual, Philippines, 4204',
        'note' => 'Municipal Hall',
    ],

    'email' => env('MUNICIPAL_EMAIL'),
    'trunkline' => env('MUNICIPAL_TRUNKLINE'),
    'office_hours' => 'Monday–Friday | 8:00 AM–5:00 PM',

    /*
    |--------------------------------------------------------------------------
    | Official social media pages
    |--------------------------------------------------------------------------
    |
    | These are the official Facebook pages supplied for the municipality.
    | The sidebar cards link directly to each page. Environment values can
    | override the defaults if the pages ever change.
    |
    */

    'facebook_page_url' => env('FACEBOOK_PAGE_URL') ?: 'https://www.facebook.com/LGUSanPascual',
    'peso_facebook_page_url' => env('PESO_FACEBOOK_PAGE_URL') ?: 'https://www.facebook.com/pesosanpascualbatangas',

    /*
    |--------------------------------------------------------------------------
    | Weather integration
    |--------------------------------------------------------------------------
    |
    | Prefer the Meteoblue widget URL for a no-code embed. Alternatively, a
    | Laravel endpoint can return normalized weather JSON for the frontend.
    | Do not place a private API key in frontend assets.
    |
    */

    'weather' => [
        'location' => 'San Pascual, Batangas',
        'provider' => 'Meteoblue',
        'provider_url' => 'https://www.meteoblue.com/',
        'widget_url' => env('METEOBLUE_WIDGET_URL'),
        'api_endpoint' => env('METEOBLUE_API_ENDPOINT'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Municipal map
    |--------------------------------------------------------------------------
    |
    | Supply an embed URL from Google Maps or another supported provider.
    | The sidebar shows a designed placeholder until an embed is configured.
    |
    */

    'map' => [
        'embed_url' => env('MAP_EMBED_URL'),
        'external_url' => 'https://www.google.com/maps/search/?api=1&query=San+Pascual%2C+Batangas',
    ],

    /*
    |--------------------------------------------------------------------------
    | Official government links
    |--------------------------------------------------------------------------
    |
    | Verified national and provincial government destinations used in the
    | footer. All links open in a new tab.
    |
    */

    'government_links' => [
        [
            'label' => 'Department of the Interior and Local Government',
            'short_label' => 'DILG',
            'url' => 'https://www.dilg.gov.ph/',
        ],
        [
            'label' => 'Official Gazette',
            'short_label' => 'Official Gazette',
            'url' => 'https://www.officialgazette.gov.ph/',
        ],
        [
            'label' => 'Batangas Provincial Government',
            'short_label' => 'Batangas Province',
            'url' => 'https://www.batangas.gov.ph/',
        ],
        [
            'label' => 'GOV.PH',
            'short_label' => 'GOV.PH',
            'url' => 'https://www.gov.ph/',
        ],
        [
            'label' => 'Office of the President',
            'short_label' => 'Office of the President',
            'url' => 'https://op.gov.ph/',
        ],
    ],

];
