@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $columns = collect(data_get($section, 'items', data_get($section, 'columns', [])))
        ->filter(static fn (mixed $column): bool => is_array($column))
        ->values();
    $note = data_get($section, 'note');
    $brand = data_get($section, 'brand', data_get($section, 'brandName'));
    $brandSummary = data_get($section, 'summary');
@endphp

@if (filled($brand) || $columns->isNotEmpty() || filled($note))
    <footer
        id="footer"
        class="dps-shell dps-section dps-footer"
    >
        <h2 class="sr-only">
            {{ __('capell-theme-platform::generic.footer') }}
        </h2>

        <div class="dps-section-inner">
            <div class="dps-footer-grid">
                @if (filled($brand))
                    <div class="dps-footer-brand">
                        <p class="dps-footer-wordmark">{{ $brand }}</p>
                        @if (filled($brandSummary))
                            <p class="dps-footer-summary">{{ $brandSummary }}</p>
                        @endif
                    </div>
                @endif

                @foreach ($columns as $column)
                    <section>
                        <h3 class="dps-footer-heading">
                            {{ data_get($column, 'title', data_get($column, 'heading', '')) }}
                        </h3>
                        <ul class="dps-footer-links">
                            @foreach (data_get($column, 'links', []) as $link)
                                @php
                                $footerLinkUrl = is_array($link)
                                    ? PublicUrlSanitizer::sanitize(data_get($link, 'url', data_get($link, 'href')))
                                    : null;
                            @endphp
                                <li>
                                    @if (filled($footerLinkUrl))
                                        <a href="{{ $footerLinkUrl }}">
                                            {{ data_get($link, 'label', data_get($link, 'title', '')) }}
                                        </a>
                                    @else
                                        {{ is_array($link) ? data_get($link, 'label', data_get($link, 'title', '')) : $link }}
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>

            @if (filled($note))
                <div class="dps-footer-base">
                    <span>{{ $note }}</span>
                </div>
            @endif
        </div>
    </footer>
@endif
