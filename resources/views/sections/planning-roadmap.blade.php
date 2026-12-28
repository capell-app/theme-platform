@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\SectionContent;

    $lanes = SectionContent::rows($section, 'items');
    $buttons = array_map(static fn (array $button): array => [...$button, 'quiet' => true], SectionContent::buttons($section));
@endphp

@if ($lanes !== [])
    <x-capell-theme-platform::band
        :$section
        name="planning-roadmap"
        :tone="SectionTone::Morning"
    >
        <ul
            @class(['dps-lanes' => count($lanes) <= 4, 'dps-pairs' => count($lanes) > 4])
        >
            @foreach ($lanes as $lane)
                <li class="dps-lane">
                    <h3>{{ SectionContent::words($lane, 'title', 'name') }}</h3>
                    <p>{{ SectionContent::words($lane, 'summary', 'description') }}</p>
                </li>
            @endforeach
        </ul>
        <x-capell-theme-platform::buttons :$buttons />
    </x-capell-theme-platform::band>
@endif
