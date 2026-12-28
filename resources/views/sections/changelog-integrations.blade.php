@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\SectionContent;

    $entries = SectionContent::entries($section, 'items', 'stories');
@endphp

@if ($entries !== [])
    <x-capell-theme-platform::band
        :$section
        name="changelog-integrations"
        :tone="SectionTone::Day"
    >
        <x-capell-theme-platform::entries :$entries />
    </x-capell-theme-platform::band>
@endif
