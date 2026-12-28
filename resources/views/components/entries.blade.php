@props([
    'entries',
    'picturesFirst' => false,
])

{{-- Entries under each other, each with its label or date, its words and its picture. One entry or forty: no row is left half empty. --}}
<ul @class(['dps-entries', 'dps-entries-pictures' => $picturesFirst])>
    @foreach ($entries as $entry)
        <li
            @class(['dps-entry', 'dps-entry-plain' => $entry['picture'] === null])
        >
            <div class="dps-entry-notes">
                @foreach ($entry['notes'] as $note)
                    <p>{{ $note }}</p>
                @endforeach
            </div>

            <div class="dps-entry-words">
                @if ($entry['title'] !== '')
                    <h3>
                        @if ($entry['url'] !== null)
                            <a
                                class="dps-title-link"
                                href="{{ $entry['url'] }}"
                                >{{ $entry['title'] }}</a
                            >
                        @else
                            {{ $entry['title'] }}
                        @endif
                    </h3>
                @endif
                @if ($entry['summary'] !== '')
                    <p>{{ $entry['summary'] }}</p>
                @endif
            </div>

            @if ($entry['picture'] !== null)
                <x-capell::image-source
                    :image="$entry['picture']"
                    alt="{{ $entry['alt'] }}"
                    loading="lazy"
                    decoding="async"
                    class="dps-entry-media"
                />
            @endif
        </li>
    @endforeach
</ul>
