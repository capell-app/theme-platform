@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $heading = data_get($section, 'heading');
    $summary = data_get($section, 'summary');
    $lanes = collect(data_get($section, 'items', []));
    $label = data_get($section, 'label', __('capell-theme-platform::sections.updates.button'));
    $url = PublicUrlSanitizer::sanitize(data_get($section, 'url'));
@endphp

@if ($lanes->isNotEmpty())
    <section
        id="planning-roadmap"
        class="dps-section dps-section-raised"
    >
        <div class="dps-section-inner">
            <div class="dps-heading-row">
                <div>
                    <p class="dps-eyebrow">{{ __('capell-theme-platform::sections.updates.kicker') }}</p>
                    @if (filled($heading))
                        <h2>{{ $heading }}</h2>
                    @endif
                    @if (filled($summary))
                        <p class="dps-lede">{{ $summary }}</p>
                    @endif
                </div>
                @if ($url !== null)
                    <a
                        class="dps-button dps-button-secondary"
                        href="{{ $url }}"
                    >
                        {{ $label }}
                    </a>
                @endif
            </div>

            <div class="dps-lanes">
                @foreach ($lanes as $lane)
                    <article class="dps-lane">
                        <span class="dps-lane-label">
                            {{ data_get($lane, 'title', data_get($lane, 'name', '')) }}
                        </span>
                        <p>{{ data_get($lane, 'summary', '') }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
