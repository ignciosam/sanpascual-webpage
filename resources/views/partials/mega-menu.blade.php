{{-- LOCKED: Shared mega menu. Do not edit from a page feature branch. --}}
@php
    $aboutGroups = config('navigation.about');
@endphp

<div
    class="mega-panel"
    id="aboutMegaMenu"
    role="region"
    aria-label="About San Pascual navigation"
    aria-hidden="true"
    inert
>
    <span class="mega-panel__photo" aria-hidden="true"></span>
    <span class="mega-panel__scrim" aria-hidden="true"></span>

    <div class="mega-panel__inner">
        <div class="container">
            <div class="mega-panel__top">
                <div class="mega-panel__intro">
                    <span class="mega-panel__eyebrow">About San Pascual</span>
                    <p>Discover the profile, heritage, direction, destinations, and latest updates of our municipality.</p>
                </div>
            </div>

            <div class="mega-panel__groups">
                @foreach ($aboutGroups as $group)
                    @php($groupId = 'mega-group-' . \Illuminate\Support\Str::slug($group['label']))
                    <section class="mega-group" aria-labelledby="{{ $groupId }}">
                        <h2 class="mega-group__title" id="{{ $groupId }}">
                            {{ $group['label'] }}
                        </h2>

                        <ul class="mega-group__list">
                            @foreach ($group['items'] as $item)
                                <li>
                                    <a
                                        class="mega-group__link {{ request()->routeIs($item['active_patterns']) ? 'is-active' : '' }}"
                                        href="{{ route($item['route']) }}{{ $item['fragment'] ?? '' }}"
                                        @if (request()->routeIs($item['active_patterns'])) aria-current="page" @endif
                                    >
                                        <span>{{ $item['label'] }}</span>
                                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>

            <div class="mega-panel__foot">
                <p class="mega-panel__note">
                    Official municipal information will be published on each page as it becomes available.
                </p>
                <p class="mega-panel__credit">
                    Photo:
                    <a href="https://commons.wikimedia.org/wiki/File:San_Pascual_Baylon_Church,_Batangas,_Nov_2025_(3).jpg" target="_blank" rel="noopener noreferrer">Ralff Nestor Nacor</a>
                    /
                    <a href="https://commons.wikimedia.org/" target="_blank" rel="noopener noreferrer">Wikimedia Commons</a>
                    /
                    <a href="https://creativecommons.org/licenses/by-sa/4.0" target="_blank" rel="noopener noreferrer">CC BY-SA 4.0</a>
                </p>
            </div>
        </div>
    </div>
</div>
