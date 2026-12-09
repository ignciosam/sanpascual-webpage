<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Sample content for the initial frontend build
    |--------------------------------------------------------------------------
    |
    | Nothing in this file represents confirmed municipal information. The
    | entries below are presentation-ready placeholders for the homepage and
    | the News & Events page. When the CMS is introduced, a repository can
    | replace config('content.*') without changing the Blade components.
    |
    */

    'slides' => [
        [
            'id' => 'slide-municipal-hall',
            'kicker' => 'Municipality of San Pascual',
            'title' => 'Welcome to San Pascual, Batangas',
            'description' => 'An official municipal photograph and welcome message will be featured here.',
            'placeholder' => true,
            'icon' => 'bank2',
            'placeholder_label' => 'Official municipal photograph',
            'cta_label' => 'Discover the municipality',
            'cta_route' => 'about.town-profile',
        ],
        [
            'id' => 'slide-community',
            'kicker' => 'About our community',
            'title' => 'Get to know our municipality',
            'description' => 'This space is reserved for an official photograph and introductory message from San Pascual.',
            'placeholder' => true,
            'icon' => 'people',
            'placeholder_label' => 'Official community photograph',
            'cta_label' => 'Explore places and attractions',
            'cta_route' => 'about.attractions',
        ],
        [
            'id' => 'slide-updates',
            'kicker' => 'Announcements & updates',
            'title' => 'Municipal updates will appear here',
            'description' => 'Announcements, public advisories, and community programmes will be highlighted in this space.',
            'placeholder' => true,
            'icon' => 'megaphone',
            'placeholder_label' => 'Official announcement photograph',
            'cta_label' => 'View news & events',
            'cta_route' => 'about.news-events',
        ],
    ],

    'mayor' => [
        'name' => 'Mayor Roanna Conti',
        'position' => 'Municipal Mayor',
        'office' => 'Office of the Municipal Mayor',
        'message' => 'A welcome message from the Municipal Mayor will be published in this space. This section is reserved for an official greeting to the residents, visitors, and partners of San Pascual.',
        'signature' => 'Municipal Mayor',
    ],

    'announcements' => [
        [
            'slug' => 'public-advisory',
            'title' => 'Public advisory',
            'date' => '2026-12-05',
            'excerpt' => 'The official text of this public advisory is forthcoming. It will be published here once verified by the Municipal Government.',
            'body' => [
                'This page is reserved for an official public advisory from the Municipality of San Pascual. The complete advisory, including any schedules, instructions, and affected areas, will be published here once it has been released.',
                'Residents are encouraged to refer to the official communication channels of the Municipal Government for verified information once those channels are published.',
            ],
        ],
        [
            'slug' => 'municipal-announcement',
            'title' => 'Municipal announcement',
            'date' => '2026-12-03',
            'excerpt' => 'Details of this municipal announcement will be posted here after the official copy is provided by the municipality.',
            'body' => [
                'This page is reserved for an official announcement from the Municipality of San Pascual. The full announcement will be published here once the verified copy has been supplied.',
                'Please check this page again for official updates.',
            ],
        ],
        [
            'slug' => 'community-notice',
            'title' => 'Community notice',
            'date' => '2026-12-01',
            'excerpt' => 'A community notice from the municipality will be displayed in this slot once official details are available.',
            'body' => [
                'This page is reserved for a community notice from the Municipality of San Pascual. Official details are still pending.',
                'The final notice will include verified information for residents and other concerned parties.',
            ],
        ],
        [
            'slug' => 'service-advisory',
            'title' => 'Service advisory',
            'date' => '2026-11-24',
            'excerpt' => 'An official service advisory is forthcoming. This sample card shows how the announcement will be presented.',
            'body' => [
                'This page is reserved for an official municipal service advisory. The final copy will be published here once available.',
                'For verified assistance, residents may contact the Municipal Hall once official contact details are published.',
            ],
        ],
    ],

    'events' => [
        [
            'slug' => 'community-event',
            'title' => 'Community event',
            'date' => '2026-12-12',
            'time' => 'Time to be announced',
            'venue' => 'Venue to be announced',
            'excerpt' => 'Event details, programme, and venue will be published here once the official activity is confirmed.',
            'body' => [
                'This page is reserved for an official municipal event. The programme, venue, and other participation details will be published here once confirmed.',
                'No event details have been released for this placeholder entry.',
            ],
        ],
        [
            'slug' => 'public-activity',
            'title' => 'Public activity',
            'date' => '2026-12-18',
            'time' => 'Time to be announced',
            'venue' => 'Venue to be announced',
            'excerpt' => 'This card is ready for an official public activity. Schedule and venue details will follow.',
            'body' => [
                'This page is reserved for an official public activity organized by or with the Municipality of San Pascual.',
                'Detailed information will be supplied by the municipality before the event is published.',
            ],
        ],
        [
            'slug' => 'municipal-programme',
            'title' => 'Municipal programme',
            'date' => '2027-01-09',
            'time' => 'Time to be announced',
            'venue' => 'Venue to be announced',
            'excerpt' => 'A municipal programme will be featured here. Official programme information is pending.',
            'body' => [
                'This page is reserved for a municipal programme or activity. The official description and implementation details will be published here.',
                'No programme details have been released for this placeholder entry.',
            ],
        ],
        [
            'slug' => 'barangay-engagement',
            'title' => 'Barangay engagement',
            'date' => '2027-01-23',
            'time' => 'Time to be announced',
            'venue' => 'Venue to be announced',
            'excerpt' => 'This space is available for an official community engagement activity and its schedule.',
            'body' => [
                'This page is reserved for an official community engagement activity of the Municipality of San Pascual.',
                'Official details, including participating offices and venue, will be published once available.',
            ],
        ],
    ],

    'news' => [
        [
            'slug' => 'municipal-news-update',
            'title' => 'Municipal news update',
            'date' => '2026-12-04',
            'excerpt' => 'An official news update from the Municipality of San Pascual will be published here. This sample card demonstrates the article layout.',
            'body' => [
                'This page is reserved for an official news update from the Municipality of San Pascual. The complete article will be published here once verified content is supplied.',
                'No official news details have been released for this placeholder entry.',
            ],
        ],
        [
            'slug' => 'community-news',
            'title' => 'Community news',
            'date' => '2026-12-02',
            'excerpt' => 'This area is ready for a verified community news article. Official details and photographs will follow.',
            'body' => [
                'This page is reserved for a community news article involving the Municipality of San Pascual.',
                'The final article will be published once the information and photographs have been verified.',
            ],
        ],
        [
            'slug' => 'public-service-news',
            'title' => 'Public service news',
            'date' => '2026-11-28',
            'excerpt' => 'A public service news item will appear in this space. The official write-up is still being prepared.',
            'body' => [
                'This page is reserved for an official public service news item from the municipality.',
                'Complete and verified information will be published here when it becomes available.',
            ],
        ],
        [
            'slug' => 'municipal-bulletin',
            'title' => 'Municipal bulletin',
            'date' => '2026-11-20',
            'excerpt' => 'A municipal bulletin will be published here. This placeholder shows the standard news card treatment.',
            'body' => [
                'This page is reserved for a municipal bulletin. Official content, photographs, and related documents will be published here once supplied.',
                'No official bulletin information has been released for this placeholder entry.',
            ],
        ],
    ],

    'emergency_hotlines' => [
        [
            'office' => 'Municipal Police Station',
            'icon' => 'shield-shaded',
            'number' => null,
        ],
        [
            'office' => 'Bureau of Fire Protection',
            'icon' => 'fire',
            'number' => null,
        ],
        [
            'office' => 'Municipal Disaster Risk Reduction and Management Office',
            'short_name' => 'MDRRMO',
            'icon' => 'exclamation-triangle',
            'number' => null,
        ],
        [
            'office' => 'Municipal Health Office',
            'icon' => 'heart-pulse',
            'number' => null,
        ],
        [
            'office' => 'National Emergency Hotline',
            'icon' => 'telephone-fill',
            'number' => '911',
            'description' => 'Nationwide emergency assistance',
        ],
    ],

    'hotline_note' => 'Official municipal hotline numbers are still pending verification and publication. In an emergency, call the national hotline 911.',

    'town_profile' => [
        'facts' => [
            ['label' => 'Land area', 'value' => null],
            ['label' => 'Population', 'value' => null],
            ['label' => 'Barangays', 'value' => null],
            ['label' => 'Congressional district', 'value' => null],
            ['label' => 'Income classification', 'value' => null],
            ['label' => 'Postal code', 'value' => null],
        ],
        'overview_paragraphs' => [
            'An official overview of the Municipality of San Pascual will be published in this space. It will introduce the municipality, its communities, and the local government.',
            'Verified municipal information is being prepared. Please check back for the complete town profile.',
        ],
        'location_text' => 'Official information about the municipality’s location, boundaries, and access routes will be published here.',
        'demographics_text' => 'Official demographic figures and information will be published here once verified by the municipality.',
        'barangays_text' => 'The official list of barangays and their respective profiles will be published here.',
    ],

    'mission_vision' => [
        'mission' => 'The official mission statement of the Municipality of San Pascual will be published in this space once it has been provided for publication.',
        'vision' => 'The official vision statement of the Municipality of San Pascual will be published in this space once it has been provided for publication.',
        'goals' => [
            [
                'title' => 'Organizational goal',
                'description' => 'An official organizational goal will be published here.',
            ],
            [
                'title' => 'Organizational goal',
                'description' => 'An official organizational goal will be published here.',
            ],
            [
                'title' => 'Organizational goal',
                'description' => 'An official organizational goal will be published here.',
            ],
        ],
    ],

    'history' => [
        'lead' => 'The history of San Pascual, Batangas will be documented here using verified accounts and official records supplied by the municipality.',
        'paragraphs' => [
            'This page is reserved for the official history of the Municipality of San Pascual. Historical accounts, founding details, and significant milestones will be published only after they have been verified.',
            'No historical information has been published in this initial build. The layout below is prepared for an editorial narrative and a chronological record once official material is available.',
        ],
    ],

    'attractions' => [
        [
            'name' => 'Attraction 01',
            'category' => 'Category to be provided',
            'description' => 'Official attraction details and visitor information will be published here.',
        ],
        [
            'name' => 'Attraction 02',
            'category' => 'Category to be provided',
            'description' => 'Official attraction details and visitor information will be published here.',
        ],
        [
            'name' => 'Attraction 03',
            'category' => 'Category to be provided',
            'description' => 'Official attraction details and visitor information will be published here.',
        ],
        [
            'name' => 'Attraction 04',
            'category' => 'Category to be provided',
            'description' => 'Official attraction details and visitor information will be published here.',
        ],
        [
            'name' => 'Attraction 05',
            'category' => 'Category to be provided',
            'description' => 'Official attraction details and visitor information will be published here.',
        ],
        [
            'name' => 'Attraction 06',
            'category' => 'Category to be provided',
            'description' => 'Official attraction details and visitor information will be published here.',
        ],
    ],

];
