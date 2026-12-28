@props(['buttons'])

@if ($buttons !== [])
    <div class="dps-actions">
        @foreach ($buttons as $button)
            <a
                @class(['dps-button', 'dps-button-secondary' => $button['quiet']])
                href="{{ $button['url'] }}"
            >
                {{ $button['label'] }}
            </a>
        @endforeach
    </div>
@endif
