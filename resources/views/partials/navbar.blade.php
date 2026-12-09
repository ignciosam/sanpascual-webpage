{{-- LOCKED: Shared navigation. Do not edit from a page feature branch. --}}
@php
    $aboutGroups = config('navigation.about');
    $aboutIsActive = request()->routeIs('about.*', 'news.show', 'announcements.show', 'events.show');
@endphp

<div class="site-nav">
    <nav class="navbar navbar-expand-lg site-navbar" aria-label="Primary navigation">
        <div class="container">
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#primaryNavigation"
                aria-controls="primaryNavigation"
                aria-expanded="false"
                aria-label="Open main navigation"
            >
                <span class="navbar-toggler__label">Menu</span>
                <span class="navbar-toggler__icon" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>

            <div class="collapse navbar-collapse" id="primaryNavigation">
                <ul class="navbar-nav site-navbar__links">
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}"
                            @if (request()->routeIs('home')) aria-current="page" @endif
                        >
                            Home
                        </a>
                    </li>

                    {{-- Desktop mega menu trigger --}}
                    <li class="nav-item d-none d-lg-block">
                        <button
                            type="button"
                            class="nav-link nav-link--about {{ $aboutIsActive ? 'active' : '' }}"
                            id="aboutMegaTrigger"
                            aria-expanded="false"
                            aria-haspopup="true"
                            aria-controls="aboutMegaMenu"
                            data-mega-trigger
                        >
                            About San Pascual
                            <i class="bi bi-chevron-down nav-link__chevron" aria-hidden="true"></i>
                        </button>
                    </li>

                    {{-- Mobile expandable About menu --}}
                    <li class="nav-item d-lg-none">
                        <button
                            type="button"
                            class="nav-link nav-link--about {{ $aboutIsActive ? 'active' : '' }}"
                            data-bs-toggle="collapse"
                            data-bs-target="#mobileAboutMenu"
                            aria-expanded="false"
                            aria-controls="mobileAboutMenu"
                        >
                            About San Pascual
                            <i class="bi bi-chevron-down nav-link__chevron" aria-hidden="true"></i>
                        </button>

                        <div class="collapse mobile-about" id="mobileAboutMenu">
                            @foreach ($aboutGroups as $group)
                                <div class="mobile-about__group">
                                    <span class="mobile-about__group-title">
                                        <i class="bi bi-{{ $group['icon'] }}" aria-hidden="true"></i>
                                        {{ $group['label'] }}
                                    </span>
                                    <ul class="mobile-about__list">
                                        @foreach ($group['items'] as $item)
                                            <li>
                                                <a
                                                    class="mobile-about__link {{ request()->routeIs($item['active_patterns']) ? 'active' : '' }}"
                                                    href="{{ route($item['route']) }}{{ $item['fragment'] ?? '' }}"
                                                    @if (request()->routeIs($item['active_patterns'])) aria-current="page" @endif
                                                >
                                                    <span class="mobile-about__icon" aria-hidden="true">
                                                        <i class="bi bi-{{ $item['icon'] }}"></i>
                                                    </span>
                                                    <span class="mobile-about__copy">
                                                        <strong>{{ $item['label'] }}</strong>
                                                        <small>{{ $item['description'] }}</small>
                                                    </span>
                                                    <i class="bi bi-chevron-right mobile-about__arrow" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}"
                            href="{{ route('services') }}"
                            @if (request()->routeIs('services')) aria-current="page" @endif
                        >
                            Services
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}"
                            @if (request()->routeIs('contact')) aria-current="page" @endif
                        >
                            Contact Us
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @include('partials.mega-menu')
</div>
