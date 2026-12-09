<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    /**
     * Every public page should render without a database or authenticated user.
     */
    public function test_public_pages_render_successfully(): void
    {
        $routes = [
            'home',
            'about.town-profile',
            'about.history',
            'about.mission-vision',
            'about.attractions',
            'about.news-events',
            'services',
            'contact',
        ];

        foreach ($routes as $route) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee('<h1', false);
        }
    }

    /**
     * Each page loads the shared foundation plus only its expected stylesheets.
     */
    public function test_pages_load_their_expected_stylesheets(): void
    {
        $layoutStylesheets = [
            'css/layout/navigation.css',
            'css/layout/footer.css',
        ];

        foreach ($layoutStylesheets as $layoutStylesheet) {
            $this->assertFileExists(
                public_path($layoutStylesheet),
                "Missing locked layout stylesheet: {$layoutStylesheet}"
            );
        }

        $pages = [
            route('home') => ['css/pages/home.css'],
            route('about.town-profile') => ['css/pages/town-profile.css'],
            route('about.history') => ['css/pages/history.css'],
            route('about.mission-vision') => ['css/pages/mission-vision.css'],
            route('about.attractions') => ['css/pages/attractions.css'],
            route('about.news-events') => [
                'css/pages/news-events.css',
                'css/pages/announcements.css',
                'css/pages/events.css',
            ],
            route('services') => ['css/pages/services.css'],
            route('contact') => ['css/pages/contact.css'],
            route('news.show', 'municipal-news-update') => ['css/pages/article.css'],
            route('announcements.show', 'public-advisory') => ['css/pages/article.css'],
            route('events.show', 'community-event') => [
                'css/pages/article.css',
                'css/pages/article-event.css',
            ],
        ];

        foreach ($pages as $url => $stylesheets) {
            $response = $this->get($url);

            $response->assertOk();

            foreach ($stylesheets as $stylesheet) {
                $response->assertSee($stylesheet, false);
            }

            $html = $response->getContent();

            $this->assertStringContainsString(
                'css/style.css',
                $html,
                "{$url} should load the shared foundation stylesheet."
            );

            foreach ($layoutStylesheets as $layoutStylesheet) {
                $this->assertStringContainsString(
                    $layoutStylesheet,
                    $html,
                    "{$url} should load the locked layout stylesheet {$layoutStylesheet}."
                );
            }

            $firstPageStylesheet = strpos($html, 'css/pages/');

            $this->assertLessThan(
                $firstPageStylesheet,
                strpos($html, 'css/layout/navigation.css'),
                "{$url} should load navigation.css before page styles."
            );
            $this->assertLessThan(
                $firstPageStylesheet,
                strpos($html, 'css/layout/footer.css'),
                "{$url} should load footer.css before page styles."
            );

            $this->assertSame(
                count($stylesheets),
                substr_count($html, 'css/pages/'),
                "{$url} should load only its expected page stylesheets."
            );
        }
    }

    /**
     * Sample detail pages resolve by slug and unknown slugs return a 404.
     */
    public function test_content_detail_pages_resolve_configured_samples(): void
    {
        $this->get(route('news.show', 'municipal-news-update'))
            ->assertOk()
            ->assertSee('Municipal news update');

        $this->get(route('announcements.show', 'public-advisory'))
            ->assertOk()
            ->assertSee('Public advisory');

        $this->get(route('events.show', 'community-event'))
            ->assertOk()
            ->assertSee('Community event');

        $this->get(route('news.show', 'missing-entry'))->assertNotFound();
    }

    /**
     * The municipal identity, grouped mega menu, and local font assets are
     * rendered from the shared configuration.
     */
    public function test_navigation_and_municipal_identity_are_current(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Aquino Avenue, Poblacion')
            ->assertSee('San Pascual, Philippines, 4204')
            ->assertSee('About San Pascual')
            ->assertSee('Events and Activities')
            ->assertSee(route('about.news-events') . '#events', false)
            ->assertSee('Ralff Nestor Nacor')
            ->assertSee('Mayor Roanna Conti')
            ->assertSee('https://www.facebook.com/LGUSanPascual', false)
            ->assertSee('https://www.facebook.com/pesosanpascualbatangas', false)
            ->assertSee('source-sans-3-latin.woff2')
            ->assertSee('aria-controls="aboutMegaMenu"', false)
            ->assertSee('id="aboutMegaMenu"', false)
            ->assertDontSee('emergency-chip', false)
            ->assertDontSee('data-mega-close', false)
            ->assertDontSee('Contact directory')
            ->assertDontSee('mega-group__icon', false);

        $this->assertStringNotContainsString(
            '.svg',
            $response->getContent(),
            'Generated SVG placeholders should no longer be referenced.'
        );
    }

    /**
     * Placeholder integrations must remain explicit until official data exists.
     */
    public function test_homepage_shows_placeholder_integration_states(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Emergency hotlines')
            ->assertSee('Live weather pending')
            ->assertSee('Municipal Facebook page')
            ->assertSee('PESO Facebook page')
            ->assertSee('Map placeholder')
            ->assertSee('data-facebook-embed', false)
            ->assertSee('data-facebook-href="https://www.facebook.com/LGUSanPascual"', false)
            ->assertSee('data-facebook-href="https://www.facebook.com/pesosanpascualbatangas"', false)
            ->assertSee('data-facebook-tabs="timeline"', false)
            ->assertDontSee('Official seal');

        $html = $response->getContent();

        $this->assertSame(
            2,
            substr_count($html, 'data-facebook-embed'),
            'The municipal and PESO Facebook embeds should both be present.'
        );

        $this->assertSame(
            2,
            substr_count($html, 'data-facebook-height="380"'),
            'Both Facebook embeds should use the same iframe height.'
        );

        $this->assertGreaterThanOrEqual(
            2,
            substr_count($html, 'https://www.facebook.com/LGUSanPascual'),
            'The municipal Facebook URL should be visible as link text and href.'
        );
        $this->assertGreaterThanOrEqual(
            2,
            substr_count($html, 'https://www.facebook.com/pesosanpascualbatangas'),
            'The PESO Facebook URL should be visible as link text and href.'
        );

        preg_match_all('/href="tel:([^"]+)"/', $html, $matches);

        $this->assertNotEmpty($matches[1], 'Expected at least one emergency telephone link.');
        $this->assertSame(
            ['911'],
            array_values(array_unique($matches[1])),
            'Only the national 911 hotline may be linked until municipal numbers are verified.'
        );
    }
}
