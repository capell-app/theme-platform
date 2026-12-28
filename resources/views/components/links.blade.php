@props(['links'])

@if ($links !== [])
    <ul class="dps-footer-links">
        @foreach ($links as $link)
            <li>
                @if ($link['url'] !== null)
                    <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                @else
                    {{ $link['label'] }}
                @endif
            </li>
        @endforeach
    </ul>
@endif
