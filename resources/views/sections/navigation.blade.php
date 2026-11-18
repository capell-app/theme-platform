@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $links = collect(data_get($section, 'items', []))
        ->filter(static fn (mixed $link): bool => is_array($link) && filled(data_get($link, 'label', data_get($link, 'title'))))
        ->map(static fn (array $link): array => [
            ...$link,
            'url' => PublicUrlSanitizer::sanitize(data_get($link, 'url', data_get($link, 'href'))),
        ])
        ->filter(static fn (array $link): bool => $link['url'] !== null)
        ->values();
    $embedded = ($embedded ?? false) === true;
    $homeUrl = PublicUrlSanitizer::sanitize(data_get($section, 'homeUrl')) ?? '/';
    $brand = data_get($section, 'brand', data_get($section, 'brandName'));
    $ctaLabel = data_get($section, 'ctaLabel', data_get($section, 'cta_label'));
    $ctaUrl = PublicUrlSanitizer::sanitize(data_get($section, 'ctaUrl', data_get($section, 'cta_url')));
    $secondaryLabel = data_get($section, 'secondaryLabel', data_get($section, 'secondary_label'));
    $secondaryUrl = PublicUrlSanitizer::sanitize(data_get($section, 'secondaryUrl', data_get($section, 'secondary_url')));
@endphp

@if (filled($brand) || $links->isNotEmpty() || (filled($ctaLabel) && $ctaUrl !== null) || (filled($secondaryLabel) && filled($secondaryUrl)))
    <nav
        class="{{ $embedded ? 'dps-navbar-navigation' : 'dps-navbar' }}"
        aria-label="{{ __('capell-theme-platform::sections.navigation.aria_label') }}"
    >
        <div class="dps-navbar-inner">
            @if (filled($brand))
                <a
                    class="dps-navbar-brand"
                    href="{{ $homeUrl }}"
                >
                    <span
                        class="dps-navbar-mark"
                        aria-hidden="true"
                    ></span>
                    <span class="dps-navbar-wordmark">{{ $brand }}</span>
                </a>
            @endif

            @if ($links->isNotEmpty())
                <ul class="dps-navbar-links capell-desktop-nav">
                    @foreach ($links as $link)
                        <li>
                            <a href="{{ $link['url'] }}">
                                {{ data_get($link, 'label', data_get($link, 'title', '')) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ((filled($ctaLabel) && $ctaUrl !== null) || (filled($secondaryLabel) && filled($secondaryUrl)))
                <div class="dps-navbar-actions capell-desktop-nav-action">
                    @if (filled($secondaryLabel) && filled($secondaryUrl))
                        <a
                            class="dps-navbar-signin"
                            href="{{ $secondaryUrl }}"
                        >
                            {{ $secondaryLabel }}
                        </a>
                    @endif
                    @if (filled($ctaLabel) && $ctaUrl !== null)
                        <a
                            class="dps-button"
                            href="{{ $ctaUrl }}"
                        >
                            {{ $ctaLabel }}
                        </a>
                    @endif
                </div>
            @endif

            {!!
            view('capell-theme-foundation::theme.partials.mobile-navigation', [
                'links' => $links,
                'ctaLabel' => $ctaLabel,
                'ctaUrl' => $ctaUrl,
            ])->render()
        !!}
        </div>
    </nav>
@endif
