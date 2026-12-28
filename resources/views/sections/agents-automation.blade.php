@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\SectionContent;

    $items = SectionContent::rows($section, 'items');
@endphp

@if ($items !== [])
    <x-capell-theme-platform::band
        :$section
        name="agents-automation"
        :tone="SectionTone::Day"
    >
        <ul class="dps-pairs">
            @foreach ($items as $item)
                <li class="dps-card">
                    <h3>{{ SectionContent::words($item, 'title', 'name') }}</h3>
                    <p>{{ SectionContent::words($item, 'summary', 'description') }}</p>
                    @foreach (array_filter([SectionContent::words($item, 'meta', 'category'), SectionContent::words($item, 'care_note')]) as $note)
                        <p class="dps-meta">{{ $note }}</p>
                    @endforeach
                </li>
            @endforeach
        </ul>
    </x-capell-theme-platform::band>
@endif
