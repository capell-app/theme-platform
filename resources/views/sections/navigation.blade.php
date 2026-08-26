@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $links = data_get($section, 'items', [
        ['label' => __('capell-theme-platform::sections.navigation.product'), 'url' => '/theme-platform#workflow-rails'],
        ['label' => __('capell-theme-platform::sections.navigation.workflow_library'), 'url' => '/theme-platform-directory'],
        ['label' => __('capell-theme-platform::sections.navigation.integrations'), 'url' => '/theme-platform#changelog-integrations'],
        ['label' => __('capell-theme-platform::sections.navigation.security'), 'url' => '/theme-platform#security-proof'],
    ]);
    $embedded = ($embedded ?? false) === true;
    $homeUrl = PublicUrlSanitizer::sanitize(data_get($section, 'homeUrl', '/theme-platform')) ?? '/theme-platform';
    $ctaLabel = data_get($section, 'ctaLabel', data_get($section, 'cta_label'));
    $ctaUrl = PublicUrlSanitizer::sanitize(data_get($section, 'ctaUrl', data_get($section, 'cta_url', '/theme-platform-contact'))) ?? '/theme-platform-contact';
    $secondaryLabel = data_get($section, 'secondaryLabel', data_get($section, 'secondary_label'));
    $secondaryUrl = PublicUrlSanitizer::sanitize(data_get($section, 'secondaryUrl', data_get($section, 'secondary_url')));
@endphp

<nav
    class="{{ $embedded ? 'dps-navbar-navigation' : 'dps-navbar' }}"
    aria-label="{{ __('capell-theme-platform::sections.navigation.aria_label') }}"
>
    <div class="dps-navbar-inner">
        <a
            class="dps-navbar-brand"
            href="{{ $homeUrl }}"
        >
            <span
                class="dps-navbar-mark"
                aria-hidden="true"
            ></span>
            <span class="dps-navbar-wordmark">
                {{ data_get($section, 'brand', __('capell-theme-platform::sections.navigation.brand')) }}
            </span>
        </a>

        <ul class="dps-navbar-links capell-desktop-nav">
            @foreach ($links as $link)
                @php
                    $linkUrl = PublicUrlSanitizer::sanitize(data_get($link, 'url', data_get($link, 'href', '/'))) ?? '/';
                @endphp
                <li>
                    <a href="{{ $linkUrl }}">
                        {{ data_get($link, 'label', data_get($link, 'title', '')) }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="dps-navbar-actions capell-desktop-nav-action">
            @if (filled($secondaryLabel) && filled($secondaryUrl))
                <a
                    class="dps-navbar-signin"
                    href="{{ $secondaryUrl }}"
                >
                    {{ $secondaryLabel }}
                </a>
            @endif
            @if (filled($ctaLabel))
                <a
                    class="dps-button"
                    href="{{ $ctaUrl }}"
                >
                    {{ $ctaLabel }}
                </a>
            @endif
        </div>

        {!!
            view('capell-theme-foundation::theme.partials.mobile-navigation', [
                'links' => $links,
                'ctaLabel' => $ctaLabel,
                'ctaUrl' => $ctaUrl,
            ])->render()
        !!}
    </div>
</nav>
