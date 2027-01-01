@php
    use Capell\ThemePlatform\Support\SectionContent;

    // The phone menu also shows the links below a link.
    $menu = SectionContent::menu($section);
    $links = array_filter($menu, static fn (array $link): bool => $link['url'] !== null);
    $embedded = ($embedded ?? false) === true;
    $brand = SectionContent::words($section, 'brand', 'brandName');
    $homeUrl = SectionContent::address($section, 'homeUrl') ?? '/';
    $button = [SectionContent::words($section, 'ctaLabel', 'cta_label'), SectionContent::address($section, 'ctaUrl', 'cta_url')];
    $hasButton = $button[0] !== '' && $button[1] !== null;
    $signIn = ['label' => SectionContent::words($section, 'secondaryLabel', 'secondary_label'), 'url' => SectionContent::address($section, 'secondaryUrl', 'secondary_url'), 'active' => false];
    $hasSignIn = $signIn['label'] !== '' && $signIn['url'] !== null;
@endphp

@if ($brand !== '' || $menu !== [] || $hasButton || $hasSignIn)
    <nav
        class="{{ $embedded ? 'dps-navbar-navigation' : 'dps-navbar' }}"
        aria-label="{{ __('capell-theme-platform::sections.navigation.aria_label') }}"
    >
        <div
            class="dps-navbar-inner"
            data-header-row
        >
            @if ($brand !== '')
                <a
                    class="dps-navbar-brand"
                    href="{{ $homeUrl }}"
                >
                    <span class="dps-navbar-wordmark">{{ $brand }}</span>
                </a>
            @endif

            @if ($links !== [])
                <ul class="dps-navbar-links capell-desktop-nav">
                    @foreach ($links as $link)
                        <li>
                            <a
                                href="{{ $link['url'] }}"
                                @if ($link['active']) aria-current="page" @endif
                            >
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if ($hasButton || $hasSignIn)
                <div class="dps-navbar-actions">
                    @if ($hasSignIn)
                        <a
                            class="dps-navbar-signin capell-desktop-nav-action"
                            href="{{ $signIn['url'] }}"
                        >
                            {{ $signIn['label'] }}
                        </a>
                    @endif
                    @if ($hasButton)
                        <a
                            class="dps-button"
                            data-header-part="copied"
                            href="{{ $button[1] }}"
                        >
                            {{ $button[0] }}
                        </a>
                    @endif
                </div>
            @endif

            {!!
                view('capell-theme-foundation::theme.partials.mobile-navigation', [
                    'links' => $hasSignIn ? [...$menu, $signIn] : $menu,
                    'ctaLabel' => $hasButton ? $button[0] : null,
                    'ctaUrl' => $hasButton ? $button[1] : null,
                ])->render()
            !!}
        </div>
    </nav>

    @include('capell-theme-foundation::theme.partials.header-fit')
@endif
