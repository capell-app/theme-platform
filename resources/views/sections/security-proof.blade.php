@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\SectionContent;

    $items = SectionContent::rows($section, 'items');
    $badges = array_filter(array_map(static fn (array $badge): string => SectionContent::words($badge, 'title', 'label'), SectionContent::rows($section, 'badges')));
    $badgesLabel = SectionContent::words($section, 'evidence_label');
@endphp

@if ($items !== [] || $badges !== [])
    <x-capell-theme-platform::band
        :$section
        name="security-proof"
        :tone="SectionTone::Night"
        beside
    >
        @if ($badges !== [])
            <x-slot:head>
                <ul
                    class="dps-badge-row"
                    @if ($badgesLabel !== '') aria-label="{{ $badgesLabel }}" @endif
                >
                    @foreach ($badges as $badge)
                        <li class="dps-badge">{{ $badge }}</li>
                    @endforeach
                </ul>
            </x-slot>
        @endif

        @if ($items !== [])
            <ul class="dps-rows">
                @foreach ($items as $item)
                    <li class="dps-rows-row">
                        <h3>
                            {{ SectionContent::words($item, 'title', 'name') }}
                        </h3>
                        <div>
                            <p>{{ SectionContent::words($item, 'summary', 'description') }}</p>
                            @if (filled(SectionContent::words($item, 'meta')))
                                <p class="dps-meta">{{ SectionContent::words($item, 'meta') }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-capell-theme-platform::band>
@endif
