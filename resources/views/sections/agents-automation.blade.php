@php
    $heading = data_get($section, 'heading');
    $summary = data_get($section, 'summary');
    $items = collect(data_get($section, 'items', []));
@endphp

@if ($items->isNotEmpty())
    <section
        id="agents-automation"
        class="dps-section"
    >
        <div class="dps-section-inner">
            <p class="dps-eyebrow">{{ __('capell-theme-platform::sections.stories.kicker') }}</p>
            @if (filled($heading))
                <h2>{{ $heading }}</h2>
            @endif
            @if (filled($summary))
                <p class="dps-lede">{{ $summary }}</p>
            @endif

            <div class="dps-grid dps-grid-2 dps-section-body">
                @foreach ($items as $item)
                    <article class="dps-card">
                        <span
                            class="dps-card-icon"
                            aria-hidden="true"
                        >
                            &#8776;
                        </span>
                        <h3>
                            {{ data_get($item, 'title', data_get($item, 'name', '')) }}
                        </h3>
                        <p>{{ data_get($item, 'summary', data_get($item, 'description', '')) }}</p>
                        @if (filled(data_get($item, 'meta', data_get($item, 'category'))))
                            <p class="dps-meta">{{ data_get($item, 'meta', data_get($item, 'category')) }}</p>
                        @endif
                        @if (filled(data_get($item, 'care_note')))
                            <p class="dps-meta">{{ data_get($item, 'care_note') }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
