@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    // A button needs both a label and a safe URL; a call to action without
    // the owner's heading renders nothing.
    $heading = data_get($section, 'heading');
    $actions = collect(data_get($section, 'actions', [
        ['label' => data_get($section, 'label'), 'url' => data_get($section, 'url'), 'style' => 'primary'],
    ]))
        ->filter(static fn (mixed $action): bool => is_array($action) && filled(data_get($action, 'label')))
        ->map(static fn (array $action): array => [
            ...$action,
            'url' => PublicUrlSanitizer::sanitize(data_get($action, 'url', data_get($action, 'href'))),
        ])
        ->filter(static fn (array $action): bool => $action['url'] !== null)
        ->values();
@endphp

@if (filled($heading))
    <section
        id="cta"
        class="dps-section dps-section-raised"
    >
        <div class="dps-section-inner">
            <p class="dps-eyebrow">{{ data_get($section, 'kicker', __('capell-theme-platform::sections.cta.kicker')) }}</p>
            <h2>{{ $heading }}</h2>
            @if (filled(data_get($section, 'summary')))
                <p class="dps-lede">{{ data_get($section, 'summary') }}</p>
            @endif
            @if ($actions->isNotEmpty())
                <div class="dps-actions">
                    @foreach ($actions as $action)
                        <a
                            class="dps-button {{ data_get($action, 'style') === 'secondary' ? 'dps-button-secondary' : '' }}"
                            href="{{ $action['url'] }}"
                        >
                            {{ data_get($action, 'label') }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
