@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $heading = data_get($section, 'heading', data_get($section, 'title', __('capell-theme-platform::sections.hero.heading')));
    $summary = data_get($section, 'summary', data_get($section, 'description', __('capell-theme-platform::sections.hero.summary')));
    $actions = collect(data_get($section, 'actions', []))
        ->filter(fn (mixed $action): bool => filled(data_get($action, 'label')))
        ->values();

    if ($actions->isEmpty()) {
        $actions = collect([
            [
                'label' => data_get($section, 'primary_label', __('capell-theme-platform::sections.hero.primary_label')),
                'url' => data_get($section, 'primary_url', data_get($section, 'primary.href', '/')),
                'style' => 'primary',
            ],
            [
                'label' => data_get($section, 'secondary_label', __('capell-theme-platform::sections.hero.secondary_label')),
                'url' => data_get($section, 'secondary_url', data_get($section, 'secondary.href', '/')),
                'style' => 'secondary',
            ],
        ]);
    }

    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker', __('capell-theme-platform::sections.hero.kicker')));
    $mediaUrl = PublicUrlSanitizer::sanitize(data_get($section, 'mediaUrl', data_get($section, 'media_url')));
    $mediaAlt = data_get($section, 'mediaAlt', data_get($section, 'media_alt'));
@endphp

<section
    id="hero"
    class="dps-section dps-hero"
>
    <div class="dps-section-inner dps-hero-grid">
        <div>
            <p class="dps-eyebrow">{{ $eyebrow }}</p>
            <h1>{{ $heading }}</h1>
            <p class="dps-lede">{{ $summary }}</p>
            <div class="dps-actions">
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
            </div>
        </div>

        <div class="dps-window">
            <div class="dps-window-chrome">
                <span class="dps-window-dot"></span>
                <span class="dps-window-dot"></span>
                <span class="dps-window-dot"></span>
            </div>

            @if (filled($mediaUrl))
                <x-capell::image-source
                    :image="$mediaUrl"
                    alt="{{ $mediaAlt ?? $heading }}"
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
            <p class="dps-window-caption">
                <span>
                    {{ __('capell-theme-platform::sections.hero.panel_kicker') }}
                </span>
                <span>
                    {{ $mediaAlt ?? __('capell-theme-platform::sections.hero.panel_caption') }}
                </span>
            </p>
        </div>
    </div>
</section>
