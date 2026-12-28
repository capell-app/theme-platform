@php
    use Capell\ThemePlatform\Enums\SectionTone;
    use Capell\ThemePlatform\Support\SectionContent;

    $words = static fn (string $key, string $line): string => SectionContent::words($section, $key) ?: (string) __('capell-theme-platform::sections.newsletter.' . $line);
@endphp

<x-capell-theme-platform::band
    :section="[...(array) $section, 'heading' => $words('heading', 'heading')]"
    name="newsletter"
    :tone="SectionTone::Rose"
    beside
>
    <x-capell::newsletter-form
        :fallback-action="SectionContent::words($section, 'action')"
        class="dps-form"
    >
        <label
            for="dps-newsletter-email"
            >{{ $words('email_label', 'email_label') }}</label
        >
        <input
            id="dps-newsletter-email"
            name="email"
            type="email"
            autocomplete="email"
            placeholder="{{ __('capell-theme-platform::sections.newsletter.placeholder') }}"
            required
        />
        <button
            class="dps-button"
            type="submit"
        >
            {{ $words('button', 'button') }}
        </button>
        @if (SectionContent::words($section, 'note') !== '')
            <p class="dps-form-note">{{ SectionContent::words($section, 'note') }}</p>
        @endif
    </x-capell::newsletter-form>
</x-capell-theme-platform::band>
