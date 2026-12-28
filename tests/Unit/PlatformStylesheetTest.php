<?php

declare(strict_types=1);

use Capell\ThemePlatform\PlatformThemeServiceProvider;

function platformStylesheet(string $path): string
{
    return (string) file_get_contents(dirname(__DIR__, 2) . '/' . $path);
}

it('does something for every choice of every setting that Platform offers', function (): void {
    // One choice of each setting is the look as it is drawn without a rule. All others need one in Platform's own
    // sheet: the shared check reads the sheets of all themes together, so a gap in one of them does not show there.
    $drawnWithoutRule = ['spacing' => 'balanced', 'cardStyle' => 'flat', 'cardDensity' => 'spacious', 'headingScale' => 'balanced', 'overlayTreatment' => 'subtle', 'windowChrome' => 'titlebar'];
    $css = platformStylesheet('publishes/css/theme.css');
    /** @var array<string, array{options: list<string>}> $settings */
    $settings = data_get(PlatformThemeServiceProvider::definition()->frontend, 'editor.tokens');
    $without = [];

    foreach ($settings as $setting => $definition) {
        foreach ($definition['options'] as $choice) {
            $rule = sprintf('style(--theme-%s: %s)', strtolower((string) preg_replace('/([a-z])([A-Z])/', '$1-$2', $setting)), $choice);

            if (! str_contains($css, $rule) && ($drawnWithoutRule[$setting] ?? null) !== $choice) {
                $without[] = $rule;
            }
        }
    }

    expect($settings)->toHaveKeys(['spacing', 'layoutPresentation', 'windowChrome'])
        ->and($without)->toBe([]);
});

it('hides the words that are only read aloud with its own sheet', function (): void {
    preg_match('/^:is\(\.dps-section, \.dps-footer\) \.sr-only \{(.*?)^\}/ms', platformStylesheet('publishes/css/theme.css'), $rule);

    expect($rule[1] ?? '')->toContain('clip-path: inset(50%)')->toContain('position: absolute')->toContain('overflow: hidden');
});
