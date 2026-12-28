@props(['panel'])

{{-- A screen of the product, in words: see `ProductPanel`. --}}
<div class="dps-panel">
    @if ($panel['title'] !== '' || $panel['time'] !== '')
        <p class="dps-panel-top">
            <strong class="dps-panel-title">{{ $panel['title'] }}</strong>
            @if ($panel['time'] !== '')
                <span>{{ $panel['time'] }}</span>
            @endif
        </p>
    @endif

    @if ($panel['rows'] !== [])
        <ul class="dps-panel-rows">
            @foreach ($panel['rows'] as $row)
                <li class="dps-panel-row dps-panel-row-{{ $row['tone'] }}">
                    @if ($row['tone'] !== 'plain')
                        <span
                            class="dps-panel-mark"
                            aria-hidden="true"
                        ></span>
                    @endif

                    <span class="dps-panel-words">
                        <span class="dps-panel-name">{{ $row['name'] }}</span>
                        @if ($row['tone'] !== 'plain')
                            <span
                                class="sr-only"
                                >{{ __('capell-theme-platform::sections.panel.' . $row['tone']) }}</span
                            >
                        @endif
                        @if ($row['detail'] !== '')
                            <span
                                class="dps-panel-detail"
                                >{{ $row['detail'] }}</span
                            >
                        @endif
                    </span>

                    @if ($row['status'] !== '')
                        <span
                            class="dps-panel-value"
                            >{{ $row['status'] }}</span
                        >
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    @if ($panel['finding'] !== '')
        <p class="dps-panel-finding">{{ $panel['finding'] }}</p>
    @endif
</div>
