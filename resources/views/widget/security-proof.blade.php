@php
    $heading = (string) ($widget->getMeta('heading') ?? __('capell-theme-platform::sections.authors.heading'));
    $summary = (string) ($widget->getMeta('summary') ?? __('capell-theme-platform::sections.authors.summary'));
    $items = is_array($widget->getMeta('items')) ? $widget->getMeta('items') : [];
    $badgeMeta = $widget->getMeta('badges');
    $badges = is_array($badgeMeta)
        ? $badgeMeta
        : [
            __('capell-theme-platform::sections.authors.badge_identity'),
            __('capell-theme-platform::sections.authors.badge_audit'),
            __('capell-theme-platform::sections.authors.badge_data'),
            __('capell-theme-platform::sections.authors.badge_reliability'),
        ];
    $evidenceLabel = (string) ($widget->getMeta('evidence_label') ?? __('capell-theme-platform::sections.authors.evidence_label'));
@endphp

{{--
    `dps-shell` is carried on this widget's root `<section>` for the same
    reason documented in `resources/views/widget/changelog-integrations.blade.php`.
--}}
<section
    id="security-proof"
    class="dps-shell dps-section dps-section-field"
>
    <div class="dps-section-inner">
        <p class="dps-eyebrow">
            {{ __('capell-theme-platform::sections.authors.kicker') }}
        </p>
        <h2>{{ $heading }}</h2>
        <p class="dps-lede">{{ $summary }}</p>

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
