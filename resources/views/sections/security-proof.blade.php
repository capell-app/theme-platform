@php
    $items = data_get($section, 'items', [
        ['title' => __('capell-theme-platform::sections.authors.design_title'), 'summary' => __('capell-theme-platform::sections.authors.design_summary')],
        ['title' => __('capell-theme-platform::sections.authors.advice_title'), 'summary' => __('capell-theme-platform::sections.authors.advice_summary')],
        ['title' => __('capell-theme-platform::sections.authors.company_title'), 'summary' => __('capell-theme-platform::sections.authors.company_summary')],
    ]);
    $badgeMeta = data_get($section, 'badges');
    $badges = is_array($badgeMeta)
        ? $badgeMeta
        : [
            __('capell-theme-platform::sections.authors.badge_identity'),
            __('capell-theme-platform::sections.authors.badge_audit'),
            __('capell-theme-platform::sections.authors.badge_data'),
            __('capell-theme-platform::sections.authors.badge_reliability'),
        ];
    $evidenceLabel = (string) data_get($section, 'evidence_label', __('capell-theme-platform::sections.authors.evidence_label'));
@endphp

<section
    id="security-proof"
    class="dps-section dps-section-field"
>
    <div class="dps-section-inner">
        <p class="dps-eyebrow">
            {{ __('capell-theme-platform::sections.authors.kicker') }}
        </p>
        <h2>
            {{ data_get($section, 'heading', __('capell-theme-platform::sections.authors.heading')) }}
        </h2>
        <p class="dps-lede">
            {{ data_get($section, 'summary', __('capell-theme-platform::sections.authors.summary')) }}
        </p>

        <ul
            class="dps-badge-row"
            aria-label="{{ $evidenceLabel }}"
        >
            @foreach ($badges as $badge)
                <li class="dps-badge">{{ $badge }}</li>
            @endforeach
        </ul>

        <div
            class="dps-grid"
            style="margin-top: clamp(2rem, 4vw, 3rem)"
        >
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
