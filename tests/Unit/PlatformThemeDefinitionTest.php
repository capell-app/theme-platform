<?php

declare(strict_types=1);

use Capell\Core\Enums\VendorAssetEnum;
use Capell\Core\Facades\CapellCore;
use Capell\Core\ThemeStudio\Assets\ThemeTokenRenderer;
use Capell\Core\ThemeStudio\Data\BrandProfileData;
use Capell\Core\ThemeStudio\Data\ThemeFrontendBuildAssetsData;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\Tests\Support\RenderedDocument;
use Capell\ThemePlatform\Health\ThemePlatformHealthCheck;
use Capell\ThemePlatform\PlatformThemeServiceProvider;

it('defines the platform renderer contract', function (): void {
    $definition = PlatformThemeServiceProvider::definition();

    expect($definition->package)->toBe('capell-app/theme-platform')
        ->and($definition->key)->toBe(PlatformThemeServiceProvider::THEME_KEY)
        ->and($definition->name)->toBe('Platform')
        ->and(collect($definition->presets)->every(fn ($preset): bool => str_contains($definition->description, $preset->name)))->toBeTrue()
        ->and($definition->tags)->toContain('Dark SaaS', 'Product System', 'Workflows', 'Automation', 'Security')
        ->and($definition->bestFit)->toContain('Product-led SaaS', 'Workflow platforms', 'Technical operations tools')
        ->and($definition->includedSections)->toContain('hero', 'workflow-rails', 'changelog-integrations', 'security-proof', 'newsletter', 'cta')
        ->and($definition->assets)->toBe([])
        ->and($definition->frontendBuildAssets())->toBeInstanceOf(ThemeFrontendBuildAssetsData::class)
        ->and($definition->frontendBuildAssets()?->cssSource)->toBe('resources/css/theme-platform.css')
        ->and($definition->frontendBuildAssets()?->cssBuildInput)->toBe('resources/css/capell/themes/platform.css')
        ->and($definition->frontendBuildAssets()?->condition)->toBe('theme-css:platform')
        ->and($definition->presets)->toHaveCount(3)
        ->and($definition->presets[0]->key)->toBe('platform')
        ->and($definition->presets[0]->values['primaryColor'])->not->toBe($definition->presets[0]->values['accentColor'])
        ->and($definition->presets[1]->values['primaryColor'])->not->toBe($definition->presets[1]->values['accentColor'])
        ->and($definition->runtime->value)->toBe('blade')
        ->and($definition->extends)->toBe('default')
        ->and(ThemePlatformHealthCheck::compatibleCapellApiVersion())->toBe('^1.0');
});

it('ships presets that pass the runtime token contrast gate', function (): void {
    $renderer = new ThemeTokenRenderer;

    foreach (PlatformThemeServiceProvider::definition()->presets as $preset) {
        $brand = (new BrandProfileData)->merge($preset->values);

        expect($renderer->contrastIssues($brand))->toBe([], "Platform preset [{$preset->key}] must not fall back to Foundation tokens.");
    }
});

it('registers Platform as definition-only with no legacy renderer', function (): void {
    CapellCore::clearPackages();
    CapellCore::forcePackageInstalled('capell-app/theme-foundation');
    CapellCore::forcePackageInstalled(PlatformThemeServiceProvider::$packageName);

    $registry = resolve(ThemeRegistry::class);
    $provider = new PlatformThemeServiceProvider(app());
    $provider->register();
    $provider->boot($registry);

    expect($registry->has(PlatformThemeServiceProvider::THEME_KEY))->toBeTrue();

    CapellCore::clearPackages();
});

it('registers Platform theme assets when the package is installed', function (): void {
    CapellCore::clearPackages();
    CapellCore::forcePackageInstalled('capell-app/theme-foundation');
    CapellCore::forcePackageInstalled(PlatformThemeServiceProvider::$packageName);

    $registry = resolve(ThemeRegistry::class);
    $provider = new PlatformThemeServiceProvider(app());
    $provider->register();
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

it('renders a closed mobile menu with complete links and a contact action', function (): void {
    view()->addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/views');
    app('translator')->addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/lang');
    $document = new RenderedDocument(view('capell-theme-platform::sections.navigation', ['section' => [
        'brand' => 'Platform',
        'items' => [['label' => 'Workflows', 'url' => '/workflows'], ['label' => 'Security', 'url' => '/security']],
        'ctaLabel' => 'Contact us', 'ctaUrl' => '/contact',
    ]])->render());
    $menu = $document->element('//details');
    expect($menu->hasAttribute('open'))->toBeFalse()
        ->and($document->element('//details/summary')->getAttribute('aria-controls'))
        ->toBe($document->element('//details/nav[@id]')->getAttribute('id'))
        ->and($document->elements('//details//a[@href="/workflows"][normalize-space(.)="Workflows"]'))->toHaveCount(1)
        ->and($document->elements('//details//a[@href="/security"][normalize-space(.)="Security"]'))->toHaveCount(1)
        ->and($document->elements('//details//a[@href="/contact"][normalize-space(.)="Contact us"]'))->toHaveCount(1);
});
