@php
    use Capell\Frontend\Facades\Frontend;

    $site = Frontend::site();
    $layout = Frontend::layout();
    $siteTitle = $site?->translation?->title ?? $site?->name;
    $footerWidgets = data_get($layout?->containers, 'footer.widgets', []);
    $hasFooterWidgets = is_array($footerWidgets) && $footerWidgets !== [];
    $footer = data_get($layout?->containers, 'footer.meta.footer', []);
    $footer = is_array($footer) ? $footer : [];
    $footer = array_replace(['brand' => $siteTitle], $footer);
@endphp

{{--
    Platform's own footer chrome, wired through `Theme::meta.footer_file`
    (see `layout/index.blade.php`'s `<x-dynamic-component>` fallback and
    `PlatformThemeServiceProvider::registerLayoutAreas()`'s docblock) —
    mirrors `capell-theme-liquid-glass::footer` exactly.

    Renders the shared `footer` layout-builder area so any widgets an admin
    places there appear here, in the same near-black product-UI idiom as the
    rest of the theme.

    `dps-shell` is carried on this element for the same reason documented in
    `resources/views/header/index.blade.php` — it is the real, rendered
    root that needs the `--dps-*` token derivations and
    `@container dps-tokens style(--theme-*: ...)` rules, now that no
    page-level wrapper carries that class any more.
--}}
@if ($hasFooterWidgets)
    <footer
        id="footer"
        class="dps-shell dps-section dps-footer"
    >
        <h2 class="sr-only">
            {{ __('capell-theme-platform::generic.footer') }}
        </h2>

        <div class="dps-section-inner">
            <div class="dps-footer-brand">
                <p class="dps-footer-wordmark">{{ $siteTitle }}</p>
            </div>

            <x-capell::layout.area
                area="footer"
                :layout="$layout"
            />
        </div>
    </footer>
@else
    @include ('capell-theme-platform::sections.footer', ['section' => $footer])
@endif
