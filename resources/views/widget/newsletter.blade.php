@php
    $section = is_array($widget->meta ?? null) ? $widget->meta : [];
@endphp

<section
    id="newsletter"
    class="dps-shell dps-section dps-section-field"
>
    <div class="dps-section-inner dps-split">
        <div>
            <p class="dps-eyebrow">
                {{ __('capell-theme-platform::sections.newsletter.kicker') }}
            </p>
            <h2>
                {{ data_get($section, 'heading', __('capell-theme-platform::sections.newsletter.heading')) }}
            </h2>
            <p class="dps-lede">
                {{ data_get($section, 'summary', __('capell-theme-platform::sections.newsletter.summary')) }}
            </p>
        </div>
        <x-capell::newsletter-form
            :fallback-action="(string) data_get($section, 'action', '#newsletter')"
            class="dps-form"
        >
            <label for="dps-newsletter-email">
                {{ data_get($section, 'email_label', __('capell-theme-platform::sections.newsletter.email_label')) }}
            </label>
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
                {{ data_get($section, 'button', __('capell-theme-platform::sections.newsletter.button')) }}
            </button>
            <p class="dps-form-note">
                {{ __('capell-theme-platform::sections.newsletter.note') }}
            </p>
        </x-capell::newsletter-form>
    </div>
</section>
