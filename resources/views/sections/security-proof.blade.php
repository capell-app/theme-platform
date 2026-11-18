@php
    $items = collect(data_get($section, 'items', []));
    $badgeMeta = data_get($section, 'badges');
    $badges = collect(is_array($badgeMeta) ? $badgeMeta : [])
        ->filter(static fn (mixed $badge): bool => is_string($badge) && filled($badge))
        ->values();
    $evidenceLabel = (string) data_get($section, 'evidence_label', __('capell-theme-platform::sections.authors.evidence_label'));
@endphp

@if ($items->isNotEmpty())
    <section
        id="security-proof"
        class="dps-section dps-section-field"
    >
        <div class="dps-section-inner">
            <p class="dps-eyebrow">{{ __('capell-theme-platform::sections.authors.kicker') }}</p>
            @if (filled(data_get($section, 'heading')))
                <h2>{{ data_get($section, 'heading') }}</h2>
            @endif
            @if (filled(data_get($section, 'summary')))
                <p class="dps-lede">{{ data_get($section, 'summary') }}</p>
            @endif

            @if ($badges->isNotEmpty())
                <ul
                    class="dps-badge-row"
                    aria-label="{{ $evidenceLabel }}"
                >
                    @foreach ($badges as $badge)
                        <li class="dps-badge">{{ $badge }}</li>
                    @endforeach
                </ul>
            @endif

            <div class="dps-grid dps-section-body">
                @foreach ($items as $item)
                    <article class="dps-card">
                        <h3>
                            {{ data_get($item, 'title', data_get($item, 'name', '')) }}
                        </h3>
                        <p>{{ data_get($item, 'summary', '') }}</p>
                        @if (filled(data_get($item, 'meta')))
                            <p class="dps-meta">{{ data_get($item, 'meta') }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
