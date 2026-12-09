# Contributing and branch workflow

This project uses a simple promotion flow:

```text
feature/*  ->  dev  ->  main
```

- `main` is production-ready and deployable at all times.
- `dev` is the integration branch where completed features are tested together.
- `feature/*` branches are short-lived and contain one page or one focused change.

Do not commit directly to `main` or `dev`. Use pull requests.

## Suggested feature branches

Create one branch per page or focused area so work can proceed in parallel:

| Branch | Scope |
| --- | --- |
| `feature/home` | Homepage sections and homepage-specific styles. |
| `feature/about-town-profile` | Town Profile page. |
| `feature/about-history` | History page. |
| `feature/about-mission-vision` | Mission & Vision page. |
| `feature/about-attractions` | Attractions page. |
| `feature/about-news-events` | News, announcements, and events page. |
| `feature/services` | Services page. |
| `feature/contact` | Contact page and contact form presentation. |
| `feature/shared-layout` | Shared layout, navigation, mega menu, footer, global CSS/JS. |

Use `feature/shared-*` for changes that affect every page, such as `resources/views/layouts/app.blade.php`, `resources/views/partials/navbar.blade.php`, `resources/views/partials/mega-menu.blade.php`, `resources/views/partials/footer.blade.php`, `public/css/style.css`, and `public/js/script.js`.

## One-time repository setup

1. Create a repository on GitHub.
2. From the project directory:

   ```bash
   git init
   git add .
   git commit -m "chore: initial project baseline"
   git branch -M main
   git remote add origin https://github.com/ORG/REPOSITORY.git
   git push -u origin main

   git checkout -b dev
   git push -u origin dev
   ```

3. On GitHub, open **Settings → Branches** and protect `main` and `dev`:
   - Require a pull request before merging.
   - Require at least one approval.
   - Require the **PHPUnit** status check to pass. The workflow in `.github/workflows/tests.yml` runs `php artisan test` for PRs into `dev` and `main`.
   - Disallow force pushes and branch deletion.
   - Consider making `dev` the default branch so routine PRs target it automatically.
   - Enable **Require review from Code Owners** so `.github/CODEOWNERS` protects the locked layout files.
4. Invite the team under **Settings → Collaborators**.
5. Each contributor clones the repository and runs:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan test
   ```

## Daily feature workflow

Always branch from the latest `dev`:

```bash
git checkout dev
git pull origin dev
git checkout -b feature/about-history
```

Work in small commits:

```bash
git add .
git commit -m "feat(about-history): add verified history layout"
git push -u origin feature/about-history
```

Then open a pull request from `feature/about-history` into `dev`.

## Keeping a feature branch current

Before asking for review, bring in the latest integration work:

```bash
git fetch origin
git rebase origin/dev
```

Resolve conflicts, then:

```bash
git add .
git rebase --continue
git push --force-with-lease
```

Only use `--force-with-lease` on your own feature branch. Never force-push `dev` or `main`.

## Pull request rules

- Target `dev`, except release PRs from `dev` to `main`.
- Keep each pull request focused on one page or one shared change.
- Run `php artisan test` before opening the PR.
- Include screenshots for visual changes.
- Check 320 px, 390 px, 768 px, 1024 px, and 1440 px widths.
- Confirm keyboard navigation, visible focus states, and no horizontal overflow.
- Keep placeholder content clearly labelled. Do not add unverified municipal facts.
- Squash-merge the PR and delete the feature branch after merging.

## CSS ownership

`public/css/style.css` is the shared foundation and loads on every page. Page-specific styles are isolated in separate files:

| Stylesheet | Loaded on | Owner branch |
| --- | --- | --- |
| `public/css/style.css` | Every page | `feature/shared-*` |
| `public/css/layout/navigation.css` | Every page (locked) | `feature/shared-layout` |
| `public/css/layout/footer.css` | Every page (locked) | `feature/shared-layout` |
| `public/css/pages/home.css` | Homepage | `feature/home` |
| `public/css/pages/town-profile.css` | Town Profile | `feature/about-town-profile` |
| `public/css/pages/history.css` | History | `feature/about-history` |
| `public/css/pages/mission-vision.css` | Mission & Vision | `feature/about-mission-vision` |
| `public/css/pages/attractions.css` | Attractions | `feature/about-attractions` |
| `public/css/pages/news-events.css` | News & Events hub shell, tabs, and shared news/event card base | `feature/about-news-events` |
| `public/css/pages/announcements.css` | Announcements tab on the hub | `feature/about-news-events` |
| `public/css/pages/events.css` | Events tab on the hub | `feature/about-news-events` |
| `public/css/pages/services.css` | Services | `feature/services` |
| `public/css/pages/contact.css` | Contact Us | `feature/contact` |
| `public/css/pages/article.css` | News, announcement, and event detail pages (shared layout) | `feature/about-news-events` |
| `public/css/pages/article-event.css` | Event detail page only | `feature/about-news-events` |

News, Announcements, and Events are **tabs on one page**, not separate routes. The hub therefore loads `news-events.css`, `announcements.css`, and `events.css` together, but each content type's rules are in its own file. The detail pages share one article template, so `article.css` holds the shared layout and `article-event.css` adds the event-only information box.

Each page declares its stylesheets with `@push('styles')`; the layout renders `@stack('styles')` after `style.css`, `navigation.css`, and `footer.css`. A rule added to a page file can only affect the pages that load it.

- Put page-specific layout and breakpoint rules in the page file, not in `style.css`.
- Put only genuinely shared components in `style.css`.
- If two pages need the same new component, add it to `style.css` through a `feature/shared-*` branch.
- Editorial cards are shared by Town Profile and History, so their styles live in `style.css`; page layout around them stays in the page file.
- Do not edit `public/css/layout/navigation.css`, `public/css/layout/footer.css`, or the header, navbar, mega-menu, and footer Blade partials from a page branch. Use a separate `feature/shared-layout` branch.
- Do not rename or move another page's selectors without coordinating with its owner.
- The feature tests assert that each page loads its locked layout stylesheets before its expected page stylesheets.

### Locked layout files

Navigation and footer styles are isolated in `public/css/layout/` and load globally after the shared foundation. The four layout partials (`header`, `navbar`, `mega-menu`, and `footer`) are locked for the same reason: a page owner should never have to touch them.

The `LOCKED` comments are a warning, not a technical restriction. CSS files cannot prevent edits on their own, and OS file permissions do not travel through Git. Real enforcement is a GitHub repository rule:

1. `.github/CODEOWNERS` maps `/public/css/layout/` and the four shared layout partials to `@ignciosam`.
2. `main` and `dev` require review from the shared-layout owner for those paths.
3. Shared-layout changes stay on `feature/shared-layout`, merged into `dev` before page branches rebase.

CODEOWNERS only takes effect when branch protection is enabled and **Require review from Code Owners** is on. See “Shared-file coordination” below.

## Shared-file coordination

Shared files are the main source of merge conflicts. To reduce them:

1. Merge shared layout, navigation, footer, CSS, and JS changes into `dev` first.
2. Rebase every active feature branch after shared changes land.
3. Avoid reformatting entire files or moving unrelated code.
4. Keep page-specific CSS in its page file and avoid broad selector changes that affect other pages.
5. If two people must change the same shared file, coordinate before starting and keep the changes small.
6. Locked layout files (`public/css/layout/` and the header, navbar, mega-menu, and footer partials) belong to `feature/shared-layout`; page branches must not edit them.

## Commit messages

Use a short, consistent format:

```text
feat(home): add official Facebook page links
fix(contact): correct municipal hall address
docs: document branch workflow
test(news): remove category-label assertions
```

## Do not commit

- `.env` or other environment files containing real credentials
- `vendor/`
- `node_modules/`
- generated logs or cache files
- unverified content or private API keys

`composer.lock` should be committed.

## Release flow

1. Test the integrated work on `dev`.
2. Open a pull request from `dev` to `main`.
3. Require a final review and passing checks.
4. Merge into `main`.
5. Tag the release, for example `v1.0.0`.
6. Deploy the `main` branch.
