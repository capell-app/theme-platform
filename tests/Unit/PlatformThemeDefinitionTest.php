<?php

declare(strict_types=1);

use Capell\Core\Enums\VendorAssetEnum;
use Capell\Core\Facades\CapellCore;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\ThemeStudio\Platform\Health\ThemePlatformHealthCheck;
use Capell\ThemeStudio\Platform\PlatformThemeServiceProvider;

it('defines the platform renderer contract', function (): void {
    $definition = PlatformThemeServiceProvider::definition();

    expect($definition->package)->toBe('capell-app/theme-platform')
        ->and($definition->key)->toBe(PlatformThemeServiceProvider::THEME_KEY)
        ->and($definition->name)->toBe('Platform')
        ->and($definition->description)->toContain('Near-black surfaces')
        ->and($definition->tags)->toContain('Dark SaaS', 'Product System', 'Workflows', 'Automation', 'Security')
        ->and($definition->bestFit)->toContain('Product-led SaaS', 'Workflow platforms', 'Technical operations tools')
        ->and($definition->assets)->toBe(['css' => 'vendor/capell/themes/platform.css'])
        ->and($definition->presets)->toHaveCount(2)
        ->and($definition->presets[0]->key)->toBe('platform')
        ->and($definition->runtime->value)->toBe('blade')
        ->and($definition->extends)->toBe('default')
        ->and(ThemePlatformHealthCheck::compatibleCapellApiVersion())->toBe('^4.0');
});

it('registers Platform as definition-only with no legacy renderer', function (): void {
    CapellCore::clearPackages();
    CapellCore::forcePackageInstalled(PlatformThemeServiceProvider::$packageName);

    $registry = new ThemeRegistry;
    $provider = new PlatformThemeServiceProvider(app());
    $provider->boot($registry);

    expect($registry->hasRenderer(PlatformThemeServiceProvider::THEME_KEY))->toBeFalse();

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
