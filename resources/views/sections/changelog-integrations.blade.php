@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    $entries = collect(data_get($section, 'items', data_get($section, 'stories', [])));
@endphp

@if ($entries->isNotEmpty())
    <section
        id="changelog-integrations"
        class="dps-section"
    >
        <div class="dps-section-inner">
            <p class="dps-eyebrow">{{ __('capell-theme-platform::sections.events.kicker') }}</p>
            @if (filled(data_get($section, 'heading')))
                <h2>{{ data_get($section, 'heading') }}</h2>
            @endif

            <div class="dps-changelog dps-section-body">
                @foreach ($entries as $entry)
                    @php
                    $entryImage = PublicUrlSanitizer::sanitize(data_get($entry, 'image', data_get($entry, 'imageUrl')));
                @endphp

                    <article class="dps-changelog-row">
                        <span class="dps-changelog-date">
                            {{ data_get($entry, 'meta', data_get($entry, 'category', '')) }}
                        </span>
                        <div class="dps-row">
                            @if (filled($entryImage))
                                <x-capell::image-source
                                    :image="$entryImage"
                                    alt="{{ data_get($entry, 'imageAlt', data_get($entry, 'title', '')) }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="dps-integration-thumb"
                                />
                            @endif

                            <div>
                                <h3>
                                    {{ data_get($entry, 'title', data_get($entry, 'name', '')) }}
                                </h3>
                                <p>{{ data_get($entry, 'summary', data_get($entry, 'description', '')) }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
