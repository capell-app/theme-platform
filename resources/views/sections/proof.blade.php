@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\SectionContent;

    $items = SectionContent::rows($section, 'items');
    $isQuote = data_get($section, 'variant') === 'quote';
@endphp

@if ($items !== [])
    <x-capell-theme-platform::band
        :$section
        name="proof"
        :tone="$isQuote ? SectionTone::Rose : SectionTone::Morning"
    >
        @if ($isQuote)
            @foreach ($items as $item)
                <figure class="dps-quote">
                    <blockquote>
                        {{ SectionContent::words($item, 'value', 'title') }}
                    </blockquote>
                    <figcaption>
                        {{ SectionContent::words($item, 'label', 'summary') }}
                    </figcaption>
                </figure>
            @endforeach
        @else
            <ul
                @class(['dps-lanes' => count($items) <= 4, 'dps-pairs' => count($items) > 4])
            >
                @foreach ($items as $item)
                    <li class="dps-lane">
                        <p class="dps-stat-value">{{ SectionContent::words($item, 'value', 'title') }}</p>
                        <p>{{ SectionContent::words($item, 'label', 'summary') }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-capell-theme-platform::band>
@endif
