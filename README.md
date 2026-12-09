# Municipality of San Pascual, Batangas — Public Website

A frontend-only Laravel website for the Municipality of San Pascual, Batangas. The build delivers the complete public-facing design, responsive layouts, navigation, accessibility behavior, and placeholder integration states described in the project specification.

> **Content status:** All news, announcements, events, attractions, history, mission/vision statements, hotlines, and photographs in this repository are clearly marked placeholders. They are not official municipal records. Replace them only with verified information supplied by the Municipal Government.

## Scope

Included:

- Homepage with carousel, mayoral message, announcements, events, news, emergency hotlines, official Facebook page links, weather placeholder, and map placeholder.
- About San Pascual section: Town Profile, History, Mission & Vision, Attractions, News & Events.
- Services and Contact Us pages.
- Slug-based detail pages for news, announcements, and events.
- Full-width About San Pascual mega menu with a dimmed municipal photograph, grouped columns, and accessible disclosure behavior.
- Responsive layout from 320 px upward, keyboard support, reduced-motion handling, and print styles.

Intentionally not included:

- Database queries, authentication, admin panel, CMS, or CRUD screens.
- A working contact-form backend. The form is a frontend preview only and does not transmit or store data.
- React, Vue, Angular, Vite, Tailwind, or a JavaScript build pipeline.

## Technology

- Laravel 12 with PHP 8.2+
- Blade templates and named routes
- Bootstrap 5.3.8 and Bootstrap Icons 1.13.1, served locally
- Source Sans 3, served locally
- Hand-written CSS and vanilla JavaScript
- PHPUnit feature tests

All frontend dependencies are committed under `public/vendor` and `public/fonts`; no `npm install` or asset compilation is required.

## Requirements

- PHP 8.2 or newer with the usual Laravel extensions
- Composer 2
- A writable `storage` and `bootstrap/cache` directory

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Then open <http://127.0.0.1:8000>.

You can also run `composer run setup` after `composer install`; it creates `.env` if needed and generates the application key. Database migrations are not required because the public site performs no database operations.

### Helpful commands

```bash
php artisan test          # run the feature tests
php artisan route:list    # inspect all public routes
php artisan view:clear    # clear compiled Blade views
php artisan config:clear  # reload config/content changes in development
```

If you cache configuration in production, rebuild it after changing any file in `config/`:

```bash
php artisan config:cache
```

## Contributing

The team workflow uses `feature/* → dev → main`. See [CONTRIBUTING.md](CONTRIBUTING.md) for branch names, daily Git commands, PR rules, shared-file coordination, and the release flow. A pull request checklist is included in `.github/pull_request_template.md`.

## Project structure

```text
app/Http/Controllers/PageController.php   Page data and slug lookup
config/municipality.php                   Identity, contact, integrations, gov links
config/content.php                        Sample page, news, event, and hotline data
config/navigation.php                     About mega-menu and mobile links
resources/views/layouts/app.blade.php     Shared document shell
resources/views/partials/                  Header, navigation, mega menu, footer, sidebar
resources/views/components/                Reusable homepage and page components
resources/views/pages/                     Public pages and content detail template
public/css/style.css                      Shared foundation and shared components
public/css/layout/                        Locked navigation and footer styles (every page)
public/css/pages/                         Page-specific stylesheets loaded per page
public/js/script.js                       Navigation, clock, weather, tabs, form preview
public/images/                            Favicon and licensed mega-menu photograph
public/vendor/                            Local Bootstrap and Bootstrap Icons files
routes/web.php                            Public named routes
```

## Editing content

All content is configuration-driven so it can later be replaced by a CMS or repository without rewriting the Blade templates.

### Municipal identity and contact details

Edit `config/municipality.php` for the municipality name, address, office hours, government links, and integration settings.

Official contact values are read from environment variables and remain blank until supplied:

```dotenv
MUNICIPAL_EMAIL=
MUNICIPAL_TRUNKLINE=
```

The interface shows an explicit “To be provided” fallback while these are empty. When a trunkline is added, the footer and contact page generate a sanitized `tel:` link automatically.

### News, announcements, and events

Edit the `news`, `announcements`, and `events` arrays in `config/content.php`. Each entry supports:

- `slug` — unique URL segment used by the detail route
- `title`, `category`, `date` — `date` uses `YYYY-MM-DD`
- `excerpt` — summary shown on cards and archive pages
- `body` — array of paragraph strings for the detail page
- `time`, `venue` — used by event cards and detail pages

Cards and detail pages use CSS placeholders until approved photographs are supplied. Add an image field to the configuration and the corresponding Blade component when official media becomes available.

Detail URLs are generated automatically:

```text
/news/{slug}
/announcements/{slug}
/events/{slug}
```

Unknown slugs return a 404.

### Emergency hotlines

Edit `emergency_hotlines` in `config/content.php`. A number is only rendered as a clickable `tel:` link when a value is present. Municipal numbers are currently `null`; only the national `911` hotline is linked. Do not add unverified numbers.

### Placeholder notices

Page-level “pending official content” notices are part of the Blade page templates. Remove or update those notices when verified municipal material is supplied.

## Optional integrations

Set these values in `.env`, then run `php artisan config:clear` (or `config:cache` in production).

### Facebook pages

The sidebar embeds the official municipal and PESO Facebook pages with the Facebook Page plugin:

- Municipality: <https://www.facebook.com/LGUSanPascual> — Facebook Page embed with the page header and follower count.
- PESO San Pascual: <https://www.facebook.com/pesosanpascualbatangas> — embedded feed with a compact header.

The Facebook pages must be public and not restricted by country or age. These URLs are set as defaults in `config/municipality.php`; the direct page links remain below each embed as a fallback. To override them, set the environment values and run `php artisan config:clear`:

```dotenv
FACEBOOK_PAGE_URL=
PESO_FACEBOOK_PAGE_URL=
```

### Weather

```dotenv
METEOBLUE_WIDGET_URL=
METEOBLUE_API_ENDPOINT=
```

Use `METEOBLUE_WIDGET_URL` for a ready-made Meteoblue widget embed. Alternatively, point `METEOBLUE_API_ENDPOINT` at a same-origin Laravel endpoint that returns normalized JSON:

```json
{
  "temperature": 31,
  "condition": "Partly cloudy",
  "humidity": "72%",
  "wind": "12 km/h",
  "updated_at": "2026-12-07T13:00:00+08:00",
  "icon": "bi-cloud-sun"
}
```

`temperature_c` is also accepted in place of `temperature`. The component includes loading, error, retry, and ready states. Never expose a private Meteoblue API key in `public/`; proxy requests on the server.

### Google Maps

Both the homepage map card and the Contact Us page render an iframe as soon as `MAP_EMBED_URL` is filled. The placeholder remains visible until then.

1. Sign in to [Google Cloud Console](https://console.cloud.google.com/) and create or select a project.
2. Enable billing for the project. Google Maps Platform requires a billing account even when usage stays within the free credit.
3. Enable **Maps Embed API** for the project. Enable **Maps JavaScript API** only if you plan to replace the iframe with a custom interactive map.
4. Create an API key under **APIs & Services → Credentials**.
5. Restrict the key:
   - Application restriction: **HTTP referrers**.
   - Add your production domain (for example `https://www.sanpascual.gov.ph/*`) and `http://127.0.0.1:8000/*` for local testing.
   - API restriction: allow only the APIs you enabled.
6. Find the exact coordinates of the Municipal Hall: open Google Maps, search for the Municipal Hall, right-click the marker, and copy the latitude/longitude. Do not rely on an approximate town-center pin.
7. Add the Embed API URL to `.env`:

   ```dotenv
   MAP_EMBED_URL="https://www.google.com/maps/embed/v1/place?key=YOUR_API_KEY&q=San+Pascual+Municipal+Hall,Batangas&zoom=16"
   ```

   For a precise pin, use the copied coordinates in the `q` parameter:

   ```dotenv
   MAP_EMBED_URL="https://www.google.com/maps/embed/v1/place?key=YOUR_API_KEY&q=LATITUDE,LONGITUDE&zoom=17"
   ```

8. Clear the configuration cache:

   ```bash
   php artisan config:clear
   ```

9. Reload the homepage and Contact Us page. The iframe should replace the placeholder. If it does not, confirm that the key restrictions include the current origin and that the Embed API is enabled.

For a custom interactive map, load the Maps JavaScript API in the Blade layout, render the map in `resources/views/components/municipal-map.blade.php`, and keep the `external_url` fallback. JavaScript API keys are visible in the browser, so HTTP-referrer restrictions are mandatory. Keep any server-side Geocoding or Places key private and proxy those requests through Laravel.

## Placeholder artwork

The seal, mayoral portrait, slides, cards, and maps use simple CSS placeholder treatments rather than generated illustration files. They are deliberately labelled and must not be represented as official photographs or the official seal.

The About San Pascual mega-menu uses a licensed photograph of San Pascual Baylon Church as a dimmed backdrop:

- Photo: [San Pascual Baylon Church, Batangas, Nov 2025 (3)](https://commons.wikimedia.org/wiki/File:San_Pascual_Baylon_Church,_Batangas,_Nov_2025_(3).jpg) by Ralff Nestor Nacor
- License: [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0)
- Source: Wikimedia Commons

The credit is displayed inside the menu. The photograph has been cropped for the menu layout. Replace it with an approved municipal image when one is available and update or remove the attribution accordingly.

## Government links

The footer links to verified government destinations:

- Department of the Interior and Local Government — <https://www.dilg.gov.ph/>
- Official Gazette — <https://www.officialgazette.gov.ph/>
- Batangas Provincial Government — <https://www.batangas.gov.ph/>
- GOV.PH — <https://www.gov.ph/>
- Office of the President — <https://op.gov.ph/>

These external links open in a new tab with `rel="noopener noreferrer"`.

## Accessibility and behavior

- Skip link, semantic landmarks, visible focus styles, and logical heading order.
- Mega menu opens and closes by click, closes on outside click or Escape, returns focus to the trigger, and uses `aria-expanded`, `aria-controls`, and `inert` for the hidden panel.
- Mobile navigation and the About submenu expose `aria-expanded` state and stack each navigation group vertically.
- Tabs support direct hash links and update the URL when switched.
- Decorative placeholders and icons are marked `aria-hidden`; informative placeholders expose an accessible label.
- Reduced-motion and print styles are included.
- The homepage main column appears before the sidebar on small screens.
- The footer clock uses `Asia/Manila` and the copyright year is generated at runtime.
- A `<noscript>` notice explains that interactive widgets require JavaScript.

Automated checks used during development include PHPUnit, HTTP status checks for every route, image/asset checks, horizontal-overflow checks from 320 px to 1440 px, keyboard interaction checks, and axe-core WCAG 2.0/2.1 A/AA scans.

## Deployment notes

1. Point the web server document root at `public/`.
2. Install production dependencies:

   ```bash
   composer install --no-dev --optimize-autoloader
   ```

3. Set `APP_ENV=production`, `APP_DEBUG=false`, and the correct `APP_URL` in `.env`.
4. Ensure `storage/` and `bootstrap/cache/` are writable by the web server.
5. Build caches:

   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

6. Replace every placeholder with verified municipal content and approved imagery before launch.
7. The contact form still needs a real, validated, spam-protected backend before it can receive messages.

## Future CMS integration

The site is structured to keep the public contract stable:

- Named routes can remain unchanged when controllers begin reading from a database.
- `config/content.php` exposes simple array shapes that map cleanly to models or repository methods.
- Components receive data through view variables instead of querying the database directly.
- Detail pages already use slugs.
- Shared partials and components can be reused by any future admin or CMS preview.

## Credits

- [Laravel](https://laravel.com) — MIT License
- [Bootstrap](https://getbootstrap.com) — MIT License
- [Bootstrap Icons](https://icons.getbootstrap.com) — MIT License
- Source Sans 3 — SIL Open Font License
- Mega-menu photograph by Ralff Nestor Nacor, Wikimedia Commons — CC BY-SA 4.0

The Laravel framework and third-party libraries retain their original licenses. Municipal names and placeholder copy are included solely to demonstrate the website layout.
