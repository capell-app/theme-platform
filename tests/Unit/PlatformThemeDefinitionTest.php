<?php

declare(strict_types=1);

use Capell\Core\Enums\VendorAssetEnum;
use Capell\Core\Facades\CapellCore;
use Capell\Core\ThemeStudio\Assets\ThemeTokenRenderer;
use Capell\Core\ThemeStudio\Data\BrandProfileData;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\ThemePlatform\Health\ThemePlatformHealthCheck;
use Capell\ThemePlatform\PlatformThemeServiceProvider;

it('defines the platform renderer contract', function (): void {
    $definition = PlatformThemeServiceProvider::definition();

    expect($definition->package)->toBe('capell-app/theme-platform')
        ->and($definition->key)->toBe(PlatformThemeServiceProvider::THEME_KEY)
        ->and($definition->name)->toBe('Platform')
        ->and($definition->description)->toContain('Near-black surfaces')
        ->and($definition->tags)->toContain('Dark SaaS', 'Product System', 'Workflows', 'Automation', 'Security')
        ->and($definition->bestFit)->toContain('Product-led SaaS', 'Workflow platforms', 'Technical operations tools')
        ->and($definition->includedSections)->toContain('hero', 'workflow-rails', 'changelog-integrations', 'security-proof', 'newsletter', 'cta')
        ->and($definition->assets)->toBe([])
        ->and($definition->presets)->toHaveCount(2)
        ->and($definition->presets[0]->key)->toBe('platform')
        ->and($definition->runtime->value)->toBe('blade')
        ->and($definition->extends)->toBe('default')
        ->and(ThemePlatformHealthCheck::compatibleCapellApiVersion())->toBe('^1.0');
});

it('ships dark presets that pass the runtime token contrast gate', function (): void {
    $renderer = new ThemeTokenRenderer;

    foreach (PlatformThemeServiceProvider::definition()->presets as $preset) {
        $brand = (new BrandProfileData)->merge($preset->values);

        expect($renderer->contrastIssues($brand))->toBe([], "Platform preset [{$preset->key}] must not fall back to Foundation tokens.");
    }
});

it('registers Platform as definition-only with no legacy renderer', function (): void {
    CapellCore::clearPackages();
    CapellCore::forcePackageInstalled(PlatformThemeServiceProvider::$packageName);

    $registry = new ThemeRegistry;
    $provider = new PlatformThemeServiceProvider(app());
    $provider->boot($registry);

    expect($registry->has(PlatformThemeServiceProvider::THEME_KEY))->toBeTrue();

    CapellCore::clearPackages();
});

it('registers Platform theme assets when the package is installed', function (): void {
    CapellCore::clearPackages();
    CapellCore::forcePackageInstalled(PlatformThemeServiceProvider::$packageName);

    $registry = new ThemeRegistry;
    $provider = new PlatformThemeServiceProvider($this->app);
    $provider->boot($registry);

    $packageImports = CapellCore::getVendorAssetsForType(VendorAssetEnum::TailwindImport)
        ->where('packageName', PlatformThemeServiceProvider::$packageName)
        ->pluck('value')
        ->all();

    $packageSources = CapellCore::getVendorAssetsForType(VendorAssetEnum::TailwindSource)
        ->where('packageName', PlatformThemeServiceProvider::$packageName)
        ->pluck('value')
        ->all();

    expect($packageImports)->toContain('resources/css/theme-platform.css')
        ->and($packageSources)->toContain('resources/views/**/*.blade.php');

    CapellCore::clearPackages();
});

it('keeps the health-check view inventory aligned with the shared widget dispatcher', function (): void {
    $result = (new ThemePlatformHealthCheck)->requiredViewsCheck();

    expect($result->passed)->toBeTrue()
        ->and($result->message)->toBe('All required theme Blade views are present.');
});

it('keeps the inherited layout-native hero readable on the dark Platform surface', function (): void {
    $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-platform.css');

    expect($css)->toContain('.theme-hero h1')
        ->and($css)->toContain('color: var(--theme-foreground, #f4f6ff);')
        ->and($css)->toContain('.capell-page-content')
        ->and($css)->toContain('.capell-widget-hero h2')
        ->and($css)->toContain('.capell-widget-hero > section > div');
});

it('keeps compact chrome touch-safe without clipping the footer reveal', function (): void {
    $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/css/theme-platform.css');

    expect($css)
        ->toContain('@media (max-width: 1023px)')
        ->toContain('.dps-shell .capell-mobile-nav')
        ->toContain('min-block-size: 2.75rem;')
        ->toContain('.dps-section:not(.dps-footer)');
});
