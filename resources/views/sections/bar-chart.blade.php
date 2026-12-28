@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\BarChart;
    use Capell\ThemePlatform\Support\SectionContent;

    $chart = BarChart::from($section);
    $heading = SectionContent::words($section, 'heading');
    $showsNumbers = data_get($section, 'showNumbers') === true;
@endphp

@if ($chart !== null)
    <x-capell-theme-platform::band
        :$section
        name="bar-chart"
        :tone="SectionTone::Morning"
        beside
    >
        <figure class="dps-chart">
            {{-- The height is an attribute and not a style: a strict content security policy refuses styles on elements. --}}
            <ul
                @class(['dps-bars', 'dps-bars-many' => count($chart['bars']) > 7])
                aria-hidden="true"
            >
                @foreach ($chart['bars'] as $bar)
                    <li>
                        <span class="dps-bar">
                            @if ($showsNumbers && $bar['second'] !== '')
                                <span
                                    class="dps-bar-number"
                                    >{{ $bar['second'] }}</span
                                >
                            @endif
                            @if ($bar['secondHeight'] > 0)
                                <svg
                                    class="dps-bar-second"
                                    width="100%"
                                    height="{{ $bar['secondHeight'] }}%"
                                ></svg>
                            @endif
                            @if ($bar['firstHeight'] > 0)
                                <svg
                                    class="dps-bar-first"
                                    width="100%"
                                    height="{{ $bar['firstHeight'] }}%"
                                ></svg>
                            @endif
                        </span>
                        <span>{{ $bar['label'] }}</span>
                        @if ($showsNumbers && $bar['first'] !== '')
                            <span
                                class="dps-bar-number"
                                >{{ $bar['first'] }}</span
                            >
                        @endif
                    </li>
                @endforeach
            </ul>

            @if ($chart['first'] !== '' || ($chart['hasSecond'] && $chart['second'] !== ''))
                <p
                    class="dps-chart-key"
                    aria-hidden="true"
                >
                    @foreach (array_filter(['first' => $chart['first'], 'second' => $chart['hasSecond'] ? $chart['second'] : '']) as $part => $name)
                        <span
                            class="dps-chart-key-{{ $part }}"
                            >{{ $name }}</span
                        >
                    @endforeach
                </p>
            @endif

            <table class="sr-only">
                <caption>
                    {{ $heading !== '' ? $heading : __('capell-theme-platform::sections.chart.caption') }}
                </caption>
                <thead>
                    <tr>
                        <td></td>
                        <th scope="col">
                            {{ $chart['first'] !== '' ? $chart['first'] : __('capell-theme-platform::sections.chart.number') }}
                        </th>
                        @if ($chart['hasSecond'])
                            <th scope="col">
                                {{ $chart['second'] !== '' ? $chart['second'] : __('capell-theme-platform::sections.chart.second_number') }}
                            </th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($chart['bars'] as $bar)
                        <tr>
                            <th scope="row">{{ $bar['label'] }}</th>
                            <td>{{ $bar['first'] }}</td>
                            @if ($chart['hasSecond'])
                                <td>{{ $bar['second'] }}</td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </figure>
    </x-capell-theme-platform::band>
@endif
