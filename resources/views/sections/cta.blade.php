@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $actions = collect(data_get($section, 'actions', []))
        ->filter(fn (mixed $action): bool => filled(data_get($action, 'label')))
        ->values();
    $sectionUrl = PublicUrlSanitizer::sanitize(data_get($section, 'url', '/')) ?? '/';
@endphp

<section
    id="cta"
    class="dps-section dps-section-raised"
>
    <div class="dps-section-inner">
        <p class="dps-eyebrow">{{ data_get($section, 'kicker', __('capell-theme-platform::sections.cta.kicker')) }}</p>
        <h2>
            {{ data_get($section, 'heading', __('capell-theme-platform::sections.cta.heading')) }}
        </h2>
        <p class="dps-lede">{{ data_get($section, 'summary', __('capell-theme-platform::sections.cta.summary')) }}</p>
        <div class="dps-actions">
            @if ($actions->isNotEmpty())
                @foreach ($actions as $action)
                    @php
                        $actionUrl = PublicUrlSanitizer::sanitize(data_get($action, 'url', '/')) ?? '/';
                    @endphp
                    <a
                        class="dps-button {{ data_get($action, 'style') === 'secondary' ? 'dps-button-secondary' : '' }}"
                        href="{{ $actionUrl }}"
                    >
                        {{ data_get($action, 'label') }}
                    </a>
                @endforeach
            @else
                <a
                    class="dps-button"
                    href="{{ $sectionUrl }}"
                >
                    {{ data_get($section, 'label', __('capell-theme-platform::sections.cta.button')) }}
                </a>
            @endif
        </div>
    </div>
</section>
