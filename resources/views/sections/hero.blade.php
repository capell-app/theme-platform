@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\ProductPanel;
    use Capell\ThemePlatform\Support\SectionContent;

    $time = SectionContent::words($section, 'time');
    $kicker = SectionContent::words($section, 'kicker');
    $heading = SectionContent::words($section, 'heading', 'title');
    $summary = SectionContent::words($section, 'summary', 'description');
    $buttons = SectionContent::buttons($section);
    $backLabel = SectionContent::words($section, 'backLabel');
    $backUrl = SectionContent::address($section, 'backUrl');
    $panel = ProductPanel::from($section);
    $picture = SectionContent::picture($section, 'mediaUrl', 'media_url');
    $pictureAlt = SectionContent::words($section, 'mediaAlt', 'media_alt');
    // Before there was a caption, the description of the picture was printed under it.
    $caption = array_key_exists('caption', (array) $section) ? SectionContent::words($section, 'caption') : $pictureAlt;
    $isPhotograph = $picture !== null && data_get($section, 'variant') === 'photograph';
    $tone = $isPhotograph ? 'photograph' : SectionTone::of(data_get($section, 'tone'), SectionTone::Night)->value;
    $level = $headingLevel ?? 'h1';
@endphp

@if ($heading !== '' || $summary !== '' || $buttons !== [] || $picture !== null || $panel !== null)
    <section
        @once('dps-hero') id="hero" @endonce
        class="dps-section dps-hero dps-tone-{{ $tone }}"
    >
        @if ($isPhotograph)
            <x-capell::image-source
                :image="$picture"
                alt="{{ $pictureAlt }}"
                loading="eager"
                fetchpriority="high"
                decoding="async"
                class="dps-hero-photograph"
            />
        @endif

        <div
            @class(['dps-section-inner', 'dps-hero-grid', 'dps-hero-alone' => $panel === null && ($picture === null || $isPhotograph)])
        >
            <div class="dps-hero-words">
                @if ($backLabel !== '' && $backUrl !== null)
                    <a
                        class="dps-back"
                        href="{{ $backUrl }}"
                    >
                        {{ $backLabel }}
                    </a>
                @endif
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
                <x-capell-theme-platform::buttons :$buttons />
            </div>

            @if ($panel !== null || ($picture !== null && ! $isPhotograph))
                <div class="dps-screen">
                    @if ($picture !== null && ! $isPhotograph)
                        <figure class="dps-window">
                            <x-capell::image-source
                                :image="$picture"
                                alt="{{ $pictureAlt !== '' ? $pictureAlt : $heading }}"
                                loading="eager"
                                fetchpriority="high"
                                decoding="async"
                                class="dps-window-media"
                            />
                            @if ($caption !== '')
                                <figcaption class="dps-caption">
                                    {{ $caption }}
                                </figcaption>
                            @endif
                        </figure>
                    @endif
                    @if ($panel !== null)
                        <div class="dps-window">
                            <x-capell-theme-platform::panel :$panel />
                        </div>
                    @endif
                </div>
            @endif
        </div>

        @if ($isPhotograph && $caption !== '')
            <p class="dps-section-inner dps-caption dps-hero-caption">{{ $caption }}</p>
        @endif
    </section>
@endif
