@php
    use Capell\FoundationTheme\Support\LayoutChromeContent;
    use Capell\Frontend\Facades\Frontend;

    $site = Frontend::site();
    $footer = LayoutChromeContent::footer(Frontend::layout());
    $showsSiteDetails = $footer === [];
    $siteTitle = $site?->translation?->title ?? $site?->name;
    $footer = array_replace(['brand' => $siteTitle], $footer);
@endphp

{{--
    Platform's footer, wired through `Theme::meta.footer_file`. A layout that
    carries its own footer content, as the demo layouts do, shows that. Every
    other page shows the site's own details, drawn by Foundation's footer.
--}}
@if ($showsSiteDetails)
    <x-capell::footer.index
        shell-class="dps-shell dps-site-footer"
        :shell-is-dark="true"
    />
@else
    @include('capell-theme-platform::sections.footer', ['section' => $footer])
@endif
