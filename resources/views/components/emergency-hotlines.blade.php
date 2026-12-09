<section class="sidebar-card emergency-card" aria-labelledby="emergency-heading">
    <div class="emergency-card__header">
        <span class="emergency-card__icon" aria-hidden="true">
            <i class="bi bi-telephone-fill"></i>
        </span>
        <div>
            <span class="sidebar-card__kicker sidebar-card__kicker--inverse">Stay safe</span>
            <h2 class="emergency-card__title" id="emergency-heading">Emergency hotlines</h2>
        </div>
    </div>

    <div class="emergency-card__body">
        <ul class="hotline-list">
            @foreach ($hotlines as $hotline)
                <li class="hotline-item">
                    <span class="hotline-item__icon" aria-hidden="true">
                        <i class="bi bi-{{ $hotline['icon'] }}"></i>
                    </span>

                    <span class="hotline-item__copy">
                        <strong>{{ $hotline['office'] }}</strong>
                        @if (! empty($hotline['description']))
                            <small>{{ $hotline['description'] }}</small>
                        @endif
                    </span>

                    @if (! empty($hotline['number']))
                        @php($telephone = preg_replace('/[^0-9+]/', '', $hotline['number']))
                        <a
                            class="hotline-item__number"
                            href="tel:{{ $telephone }}"
                            aria-label="Call {{ $hotline['office'] }} at {{ $hotline['number'] }}"
                        >
                            <i class="bi bi-telephone" aria-hidden="true"></i>
                            {{ $hotline['number'] }}
                        </a>
                    @else
                        <span class="hotline-item__number hotline-item__number--pending">
                            To be provided
                        </span>
                    @endif
                </li>
            @endforeach
        </ul>

        <p class="emergency-card__note">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            {{ $hotlineNote }}
        </p>
    </div>
</section>
