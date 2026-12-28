@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\ProductPanel;
    use Capell\ThemePlatform\Support\SectionContent;

    $items = SectionContent::rows($section, 'items');
    $panel = ProductPanel::from($section);
    $picture = SectionContent::picture($section, 'image', 'imageUrl');
    $pictureAlt = SectionContent::words($section, 'imageAlt', 'heading');
    $buttons = SectionContent::buttons($section);
    $isWide = $picture !== null && data_get($section, 'variant') === 'wide';
    $hasWords = SectionContent::words($section, 'heading', 'title', 'summary', 'time') !== '';
@endphp

@if ($hasWords || $items !== [] || $picture !== null || $panel !== null)
    <x-capell-theme-platform::band
        :$section
        name="system-hero"
        :tone="SectionTone::Sunrise"
        :level="$headingLevel ?? 'h2'"
        :beside="! $isWide"
        @class(['dps-scene', 'dps-scene-wide' => $isWide])
    >
        @if ($buttons !== [])
            <x-slot:head>
                <x-capell-theme-platform::buttons :$buttons />
            </x-slot>
        @endif

        @if ($picture !== null || $panel !== null)
            <div class="dps-scene-picture">
                @if ($picture !== null)
                    <x-capell::image-source
                        :image="$picture"
                        alt="{{ $pictureAlt }}"
                        loading="lazy"
                        decoding="async"
                        class="dps-scene-media"
                    />
                @endif
                @if ($panel !== null)
                    <x-capell-theme-platform::panel :$panel />
                @endif
            </div>
        @endif

        @if ($items !== [])
            <ul class="dps-pairs">
                @foreach ($items as $item)
                    <li class="dps-point">
                        <h3>
                            {{ SectionContent::words($item, 'title', 'name') }}
                        </h3>
                        <p>{{ SectionContent::words($item, 'summary', 'description') }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-capell-theme-platform::band>
@endif
