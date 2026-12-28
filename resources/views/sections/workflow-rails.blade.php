@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\SectionContent;
    use Capell\ThemePlatform\Support\StageTimetable;

    $items = SectionContent::rows($section, 'items');
    $timetable = data_get($section, 'variant') === 'timetable' ? StageTimetable::from($items) : null;
    $steps = $timetable['untimed'] ?? $items;
@endphp

@if ($items !== [])
    <x-capell-theme-platform::band
        :$section
        name="workflow-rails"
        :tone="SectionTone::Dusk"
        beside
    >
        <div class="dps-stack">
            @if ($timetable !== null)
                <div class="dps-timetable">
                    <div
                        class="dps-timetable-hours"
                        aria-hidden="true"
                    >
                        @foreach ($timetable['hours'] as $hour)
                            <span>{{ $hour }}</span>
                        @endforeach
                    </div>
                    <ul>
                        @foreach ($timetable['stages'] as $stage)
                            <li class="dps-timetable-stage">
                                <h3>{{ $stage['title'] }}</h3>
                                <p class="dps-timetable-time">
                                    {{ __('capell-theme-platform::sections.timetable.from_to', ['from' => $stage['from'], 'to' => $stage['to']]) }}
                                </p>
                                {{-- Attributes and not a style: a strict content security policy refuses styles on elements. --}}
                                <svg
                                    class="dps-timetable-bar"
                                    aria-hidden="true"
                                >
                                    <rect
                                        x="{{ $stage['start'] }}%"
                                        width="{{ $stage['width'] }}%"
                                        height="100%"
                                        rx="7"
                                    />
                                </svg>
                                @if ($stage['summary'] !== '')
                                    <p>{{ $stage['summary'] }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($steps !== [])
                <ol class="dps-rows">
                    @foreach ($steps as $item)
                        <li class="dps-rows-row">
                            <h3>
                                {{ SectionContent::words($item, 'title', 'name') }}
                            </h3>
                            <div>
                                @if (StageTimetable::typed($item) !== '')
                                    <p class="dps-rows-time">
                                        {{ StageTimetable::typed($item) }}
                                    </p>
                                @endif
                                <p>{{ SectionContent::words($item, 'summary', 'description') }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </x-capell-theme-platform::band>
@endif
