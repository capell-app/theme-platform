@php
    $links = data_get($section, 'items', [
        ['label' => __('capell-theme-platform::sections.navigation.product'), 'url' => '/#workflow-rails'],
        ['label' => __('capell-theme-platform::sections.navigation.automation'), 'url' => '/#agents-automation'],
        ['label' => __('capell-theme-platform::sections.navigation.roadmap'), 'url' => '/#planning-roadmap'],
        ['label' => __('capell-theme-platform::sections.navigation.security'), 'url' => '/#security-proof'],
    ]);
    $ctaLabel = data_get($section, 'ctaLabel', data_get($section, 'cta_label'));
    $ctaUrl = data_get($section, 'ctaUrl', data_get($section, 'cta_url', '/'));
@endphp

<nav
    class="dps-navbar"
    aria-label="{{ __('capell-theme-platform::sections.navigation.aria_label') }}"
>
    <div class="dps-navbar-inner">
        <a
            class="dps-navbar-brand"
            href="/"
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
                <li>
                    <a
                        href="{{ data_get($link, 'url', data_get($link, 'href', '/')) }}"
                    >
                        {{ data_get($link, 'label', data_get($link, 'title', '')) }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="dps-navbar-actions capell-desktop-nav-action">
            <a
                class="dps-navbar-signin"
                href="/#security-proof"
            >
                {{ __('capell-theme-platform::sections.navigation.signin') }}
            </a>
            @if (filled($ctaLabel))
                <a
                    class="dps-button"
                    href="{{ $ctaUrl }}"
                >
                    {{ $ctaLabel }}
                </a>
            @endif
        </div>

        {!! view('capell-theme-foundation::theme.partials.mobile-navigation', [
            'links' => $links,
            'ctaLabel' => $ctaLabel,
            'ctaUrl' => $ctaUrl,
        ])->render() !!}
    </div>
</nav>
