@php
    $items = collect(data_get($section, 'items', []));
@endphp

@if ($items->isNotEmpty())
    <section
        id="proof"
        class="dps-section"
    >
        <div class="dps-section-inner">
            <p class="dps-eyebrow">{{ __('capell-theme-platform::sections.proof.kicker') }}</p>
            @if (filled(data_get($section, 'heading')))
                <h2>{{ data_get($section, 'heading') }}</h2>
            @endif

            @if (filled(data_get($section, 'summary')))
                <p class="dps-lede">{{ data_get($section, 'summary') }}</p>
            @endif

            <div class="dps-grid dps-section-body">
                @foreach ($items as $item)
                    <article class="dps-card">
                        <span class="dps-stat-value">
                            {{ data_get($item, 'value', data_get($item, 'title', '')) }}
                        </span>
                        <p>{{ data_get($item, 'label', data_get($item, 'summary', '')) }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
