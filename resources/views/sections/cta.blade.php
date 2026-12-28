@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\SectionContent;

    $price = SectionContent::words($section, 'price');
    $kicker = SectionContent::words($section, 'kicker');
    $heading = SectionContent::words($section, 'heading', 'title');
    $summary = SectionContent::words($section, 'summary', 'description');
    $time = SectionContent::words($section, 'time');
    $buttons = SectionContent::buttons($section);
@endphp

@if ($heading !== '' || $summary !== '' || $price !== '')
    <section
        id="cta"
        class="dps-section dps-cta dps-tone-{{ SectionTone::of(data_get($section, 'tone'), SectionTone::Lamp)->value }}"
    >
        <div class="dps-section-inner dps-cta-inner">
            @foreach (array_filter([$time, $price], strlen(...)) as $figure)
                <p @class(['dps-time', 'dps-time-wide' => mb_strlen($figure) > 4, 'dps-time-long' => mb_strlen($figure) > 6])>{{ $figure }}</p>
            @endforeach

            <div class="dps-cta-words">
                @if ($kicker !== '')
                    <p class="dps-kicker">{{ $kicker }}</p>
                @endif
                @if ($heading !== '')
                    <h2>{{ $heading }}</h2>
                @endif
                @if ($summary !== '')
                    <p class="dps-lede">{{ $summary }}</p>
                @endif
            </div>

            <x-capell-theme-platform::buttons :$buttons />
        </div>
    </section>
@endif
