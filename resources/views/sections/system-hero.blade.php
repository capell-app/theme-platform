@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $heading = data_get($section, 'heading');
    $summary = data_get($section, 'summary');
    $items = collect(data_get($section, 'items', []));
    $mediaUrl = PublicUrlSanitizer::sanitize(data_get($section, 'image', data_get($section, 'imageUrl')));
    $mediaAlt = data_get($section, 'imageAlt', $heading ?? '');
@endphp

@if ($items->isNotEmpty())
    <section
        id="system-hero"
        class="dps-section"
    >
        <div class="dps-section-inner">
            <p class="dps-eyebrow">{{ __('capell-theme-platform::sections.featured.kicker') }}</p>
            @if (filled($heading))
                <{{ $headingLevel ?? 'h2' }}
                    >{{ $heading }}</{{ $headingLevel ?? 'h2' }}
                >
            @endif
            @if (filled($summary))
                <p class="dps-lede">{{ $summary }}</p>
            @endif

            <div class="dps-system-split dps-hero-body">
                <div class="dps-window">
                    <div class="dps-window-chrome">
                        <span class="dps-window-dot"></span>
                        <span class="dps-window-dot"></span>
                        <span class="dps-window-dot"></span>
                    </div>

                    @if (filled($mediaUrl))
                        <x-capell::image-source
                            :image="$mediaUrl"
                            alt="{{ $mediaAlt }}"
                            loading="eager"
                            fetchpriority="high"
                            decoding="async"
                            class="dps-window-media"
                        />
                    @else
                        <div
                            class="dps-window-media dps-window-media-empty"
                            aria-hidden="true"
                        ></div>
                    @endif
                </div>

                <div class="dps-stack">
                    @foreach ($items as $item)
                        <article class="dps-surface-card">
                            <span class="dps-surface-index">
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <h3>
                                {{ data_get($item, 'title', data_get($item, 'name', '')) }}
                            </h3>
                            <p>{{ data_get($item, 'summary', '') }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
