@php
    $items = collect(data_get($section, 'items', []));
@endphp

@if ($items->isNotEmpty())
    <section
        id="workflow-rails"
        class="dps-section dps-section-raised"
    >
        <div class="dps-section-inner">
            <div class="dps-heading-row">
                <div>
                    <p class="dps-eyebrow">{{ __('capell-theme-platform::sections.topics.kicker') }}</p>
                    @if (filled(data_get($section, 'heading')))
                        <h2>{{ data_get($section, 'heading') }}</h2>
                    @endif
                </div>
            </div>

            <div class="dps-rail">
                @foreach ($items as $item)
                    <article class="dps-rail-row">
                        <span
                            class="dps-rail-icon"
                            aria-hidden="true"
                        >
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
    </section>
@endif
