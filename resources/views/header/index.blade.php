@php
    use Capell\FoundationTheme\Support\LayoutChromeContent;
    use Capell\Frontend\Facades\Frontend;

    $site = Frontend::site();
    $navigation = LayoutChromeContent::navigation(Frontend::layout());
    $showsSiteDetails = $navigation === [];
    $siteTitle = $site?->translation?->title ?? $site?->name;
    $homeUrl = $site?->siteDomain?->url ?? '/';
    $navigation = array_replace([
        'brand' => $siteTitle,
        'homeUrl' => $homeUrl,
        'items' => [],
    ], $navigation);
@endphp

{{--
    Platform's header, wired through `Theme::meta.header_file`. A layout that
    carries its own navigation, as the demo layouts do, shows that. Every other
    page shows the site's own logo and menu, drawn by Foundation's header.

    `dps-shell` is on this element because there is no page-level wrapper: the
    `--dps-*` tokens in `resources/css/theme-platform.css` resolve from it.
--}}
@if ($showsSiteDetails)
    <x-capell::header.index
        shell-class="dps-shell dps-site-header"
        :shell-is-dark="true"
    />
@else
    <header class="dps-shell dps-navbar">
        @include('capell-theme-platform::sections.navigation', ['section' => $navigation, 'embedded' => true])
    </header>
@endif

<span
    id="main-content"
    tabindex="-1"
></span>
