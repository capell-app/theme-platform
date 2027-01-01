@php
    use Capell\ThemePlatform\Support\SectionContent;

    $columns = SectionContent::rows($section, 'items', 'columns');
    $brand = SectionContent::words($section, 'brand', 'brandName');
    $summary = SectionContent::words($section, 'summary');
    $note = SectionContent::words($section, 'note');
    $contactLinks = SectionContent::links($section, 'contactLinks');
    $legalLinks = SectionContent::links($section, 'legalLinks');
@endphp

@if ($brand !== '' || $summary !== '' || $columns !== [] || $note !== '' || $contactLinks !== [] || $legalLinks !== [])
    <footer
        id="footer"
        class="dps-shell dps-footer"
    >
        <h2 class="sr-only">
            {{ __('capell-theme-platform::generic.footer') }}
        </h2>

        <div class="dps-section-inner">
            <div class="dps-footer-grid">
                @if ($brand !== '' || $summary !== '' || $contactLinks !== [])
                    <div class="dps-footer-brand">
                        @if ($brand !== '')
                            <p class="dps-footer-wordmark">{{ $brand }}</p>
                        @endif
                        @if ($summary !== '')
                            <p>{{ $summary }}</p>
                        @endif
                        <x-capell-theme-platform::links
                            :links="$contactLinks"
                        />
                    </div>
                @endif

                @foreach ($columns as $column)
                    <section>
                        <h3 class="dps-footer-heading">
                            {{ SectionContent::words($column, 'title', 'heading') }}
                        </h3>
                        <x-capell-theme-platform::links
                            :links="SectionContent::links($column, 'links')"
                        />
                    </section>
                @endforeach
            </div>

            @if ($note !== '' || $legalLinks !== [])
                <div
                    class="dps-footer-base"
                    data-privacy-consent-place
                >
                    @if ($note !== '')
                        <p>{{ $note }}</p>
                    @endif
                    <x-capell-theme-platform::links :links="$legalLinks" />
                </div>
            @endif
        </div>
    </footer>
@endif
