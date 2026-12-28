@props([
    'section',
    'name',
    'tone',
    'level' => 'h2',
    'beside' => false,
])

@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\SectionContent;

    $time = SectionContent::words($section, 'time');
    $kicker = SectionContent::words($section, 'kicker');
    $heading = SectionContent::words($section, 'heading', 'title');
    $summary = SectionContent::words($section, 'summary', 'description');
    $hasHead = $time !== '' || $kicker !== '' || $heading !== '' || $summary !== '' || isset($head);
@endphp

{{--
    One section of a page: a background tone from edge to edge, and in it the words that open the section. With `beside`
    the words stand in a column of their own and the rest of the section stands next to them. A page may hold the same
    kind of section twice, and only the first one is the target of a link to it.
--}}
<section
    @once('dps-' . $name) id="{{ $name }}" @endonce
    {{ $attributes->class(['dps-section', 'dps-tone-' . SectionTone::of(data_get($section, 'tone'), $tone)->value]) }}
>
    <div
        @class(['dps-section-inner', 'dps-beside' => $beside && $hasHead && $slot->isNotEmpty()])
    >
        @if ($hasHead)
            <div class="dps-head">
                @if ($time !== '')
                    <p @class(['dps-time', 'dps-time-wide' => mb_strlen($time) > 4, 'dps-time-long' => mb_strlen($time) > 6])>{{ $time }}</p>
                @endif
                @if ($kicker !== '')
                    <p class="dps-kicker">{{ $kicker }}</p>
                @endif
                @if ($heading !== '')
                    <{{ $level }}>{{ $heading }}</{{ $level }}>
                @endif
                @if ($summary !== '')
                    <p class="dps-lede">{{ $summary }}</p>
                @endif
                {{ $head ?? '' }}
            </div>
        @endif

        {{ $slot }}
    </div>
</section>
