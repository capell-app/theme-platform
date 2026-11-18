@php
    use Capell\Core\Support\Security\PublicUrlSanitizer;

    // Only the owner's own content renders: no sample headline, product
    // claims or caption, and a button needs both a label and a safe URL.
    $heading = data_get($section, 'heading', data_get($section, 'title'));
    $summary = data_get($section, 'summary', data_get($section, 'description'));
    $actions = collect(filled(data_get($section, 'actions')) ? data_get($section, 'actions') : [
        ['label' => data_get($section, 'primary_label'), 'url' => data_get($section, 'primary_url', data_get($section, 'primary.href')), 'style' => 'primary'],
        ['label' => data_get($section, 'secondary_label'), 'url' => data_get($section, 'secondary_url', data_get($section, 'secondary.href')), 'style' => 'secondary'],
    ])
        ->filter(static fn (mixed $action): bool => is_array($action) && filled(data_get($action, 'label')))
        ->map(static fn (array $action): array => [
            ...$action,
            'url' => PublicUrlSanitizer::sanitize(data_get($action, 'url', data_get($action, 'href'))),
        ])
        ->filter(static fn (array $action): bool => $action['url'] !== null)
        ->values();
    $eyebrow = data_get($section, 'eyebrow', data_get($section, 'kicker'));
    $mediaUrl = PublicUrlSanitizer::sanitize(data_get($section, 'mediaUrl', data_get($section, 'media_url')));
    $mediaAlt = data_get($section, 'mediaAlt', data_get($section, 'media_alt'));
    // An interface fragment is the owner's own table of rows. A row needs a
    // name; its tone only selects one of three fixed styles.
    $fragmentRows = collect(data_get($section, 'fragment.rows', []))
        ->filter(static fn (mixed $row): bool => is_array($row) && filled(data_get($row, 'name')))
        ->map(static fn (array $row): array => [
            'name' => (string) data_get($row, 'name'),
            'status' => (string) data_get($row, 'status', ''),
            'detail' => (string) data_get($row, 'detail', ''),
            'tone' => in_array(data_get($row, 'tone'), ['ok', 'warn', 'error'], true) ? data_get($row, 'tone') : 'ok',
        ])
        ->values();
    $fragmentFinding = data_get($section, 'fragment.finding');
    $fragmentTitle = data_get($section, 'fragment.title');
@endphp

@if (filled($heading))
    <section
        id="hero"
        class="dps-section dps-hero"
    >
        <div class="dps-section-inner dps-hero-grid">
            <div>
                @if (filled($eyebrow))
                    <p class="dps-eyebrow">{{ $eyebrow }}</p>
                @endif
                <{{ $headingLevel ?? 'h1' }}
                    >{{ $heading }}</{{ $headingLevel ?? 'h1' }}
                >
                @if (filled($summary))
                    <p class="dps-lede">{{ $summary }}</p>
                @endif
                @if ($actions->isNotEmpty())
                    <div class="dps-actions">
                        @foreach ($actions as $action)
                            <a
                                class="dps-button {{ data_get($action, 'style') === 'secondary' ? 'dps-button-secondary' : '' }}"
                                href="{{ $action['url'] }}"
                            >
                                {{ data_get($action, 'label') }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="dps-window">
                <div class="dps-window-chrome">
                    <span class="dps-window-dot"></span>
                    <span class="dps-window-dot"></span>
                    <span class="dps-window-dot"></span>
                </div>

                @if ($fragmentRows->isNotEmpty())
                    <div class="dps-fragment">
                        @if (filled($fragmentTitle))
                            <p class="dps-fragment-title">{{ $fragmentTitle }}</p>
                        @endif
                        @if (filled($fragmentFinding))
                            <p
                                class="dps-fragment-finding"
                                role="status"
                            >
                                {{ $fragmentFinding }}
                            </p>
                        @endif
                        <table class="dps-fragment-table">
                            <thead>
                                <tr>
                                    <th scope="col">
                                        {{ __('capell-theme-platform::sections.hero.fragment_integration') }}
                                    </th>
                                    <th scope="col">
                                        {{ __('capell-theme-platform::sections.hero.fragment_status') }}
                                    </th>
                                    <th scope="col">
                                        {{ __('capell-theme-platform::sections.hero.fragment_detail') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($fragmentRows as $row)
                                    <tr>
                                        <th scope="row">{{ $row['name'] }}</th>
                                        <td>
                                            <span
                                                class="dps-fragment-status dps-fragment-status--{{ $row['tone'] }}"
                                            >
                                                {{ $row['status'] }}
                                            </span>
                                        </td>
                                        <td>{{ $row['detail'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif (filled($mediaUrl))
                    <x-capell::image-source
                        :image="$mediaUrl"
                        alt="{{ $mediaAlt ?? $heading }}"
                        loading="eager"
                        fetchpriority="high"
                        decoding="async"
                        class="dps-window-media"
                    />
                @else
                    <div
                        class="dps-window-media dps-window-media-empty"
                        aria-hidden="true"
                    ></div>
                @endif
                @if (filled($mediaAlt))
                    <p class="dps-window-caption">
                        <span>
                            {{ __('capell-theme-platform::sections.hero.panel_kicker') }}
                        </span>
                        <span>{{ $mediaAlt }}</span>
                    </p>
                @endif
            </div>
        </div>
    </section>
@endif
