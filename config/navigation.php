<?php

return [

    /*
    |--------------------------------------------------------------------------
    | About San Pascual navigation
    |--------------------------------------------------------------------------
    |
    | A single source for the desktop mega menu and the mobile About submenu.
    | Each group becomes a column on desktop and a stacked group on mobile.
    | When a CMS is introduced this list can be generated from managed pages.
    |
    */

    'about' => [
        [
            'label' => 'About San Pascual',
            'icon' => 'building',
            'items' => [
                [
                    'label' => 'Town Profile',
                    'description' => 'Municipal overview, location, and demographics',
                    'route' => 'about.town-profile',
                    'icon' => 'geo-alt',
                    'active_patterns' => ['about.town-profile'],
                ],
                [
                    'label' => 'History',
                    'description' => 'The story and heritage of the municipality',
                    'route' => 'about.history',
                    'icon' => 'book',
                    'active_patterns' => ['about.history'],
                ],
                [
                    'label' => 'Mission & Vision',
                    'description' => 'Official direction, commitments, and goals',
                    'route' => 'about.mission-vision',
                    'icon' => 'bullseye',
                    'active_patterns' => ['about.mission-vision'],
                ],
            ],
        ],
        [
            'label' => 'Explore',
            'icon' => 'map',
            'items' => [
                [
                    'label' => 'Attractions',
                    'description' => 'Places, landmarks, and local destinations',
                    'route' => 'about.attractions',
                    'icon' => 'geo-alt',
                    'active_patterns' => ['about.attractions'],
                ],
            ],
        ],
        [
            'label' => 'News & Events',
            'icon' => 'newspaper',
            'items' => [
                [
                    'label' => 'News',
                    'description' => 'Municipal news and public announcements',
                    'route' => 'about.news-events',
                    'fragment' => '#news',
                    'icon' => 'newspaper',
                    'active_patterns' => ['news.show', 'announcements.show'],
                ],
                [
                    'label' => 'Events and Activities',
                    'description' => 'Upcoming activities and community programmes',
                    'route' => 'about.news-events',
                    'fragment' => '#events',
                    'icon' => 'calendar-event',
                    'active_patterns' => ['events.show'],
                ],
            ],
        ],
    ],

];
