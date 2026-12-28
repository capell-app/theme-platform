@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\SectionContent;

    $entries = SectionContent::entries($section, 'items', 'posts');
@endphp

<x-capell-theme-platform::band
    :$section
    name="content-listing"
    :tone="SectionTone::Day"
>
    @if ($entries !== [])
        <x-capell-theme-platform::entries
            :$entries
            pictures-first
        />
    @else
        <p class="dps-lede">{{ __('capell-theme-platform::sections.listing.empty') }}</p>
    @endif
</x-capell-theme-platform::band>
