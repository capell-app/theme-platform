@php
    $section = is_object($widget) && method_exists($widget, 'getAttribute')
        ? (array) $widget->getAttribute('meta')
        : [];
    $type = is_string($section['type'] ?? null) ? $section['type'] : '';
    $allowedTypes = [
        'hero',
        'system-hero',
        'changelog-integrations',
        'workflow-rails',
        'agents-automation',
        'planning-roadmap',
        'security-proof',
        'proof',
        'bar-chart',
        'content-listing',
        'newsletter',
        'cta',
    ];
@endphp

@if (($optionalSectionAvailable ?? true) && in_array($type, $allowedTypes, true) && view()->exists('capell-theme-platform::sections.' . $type))
    @include('capell-theme-platform::sections.' . $type, ['section' => $section])
@endif
