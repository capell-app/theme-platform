<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Providers\FoundationThemeServiceProvider;
use Capell\LayoutBuilder\Actions\ResolveWidgetPickerPreviewAction;
use Capell\LayoutBuilder\Data\WidgetPickerPreviewData;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Support\Creator\TypeCreator;
use Capell\ThemePlatform\PlatformThemeServiceProvider;
use Illuminate\Support\Facades\Lang;

function platformPickerBoot(): void
{
    CapellCore::forcePackageInstalled(FoundationThemeServiceProvider::$packageName);
    CapellCore::forcePackageInstalled(PlatformThemeServiceProvider::$packageName);
    Lang::addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/lang');

    $provider = new PlatformThemeServiceProvider(app());
    $provider->register();
    $provider->boot(resolve(ThemeRegistry::class));
}

function platformPickerDone(): void
{
    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
}

function platformPickerCard(string $component, string $storedName): WidgetPickerPreviewData
{
    $widget = new Widget(['key' => 'picker-check', 'name' => $storedName, 'component' => $component, 'status' => true]);
    $widget->setRelation('image', null);
    $widget->setRelation('blueprint', resolve(TypeCreator::class)->defaultWidgetType());

    return ResolveWidgetPickerPreviewAction::run($widget);
}

it('gives every Platform widget a plain name and description in the Add widget picker', function (): void {
    platformPickerBoot();
    $components = array_keys(resolve(RenderableRegistry::class)->allForType('layout-widget'));
    $components = array_values(array_filter($components, static fn (string $key): bool => str_starts_with($key, 'capell.widget.platform.')));

    $generic = __('capell-layout-builder::type.default_widget_description');

    expect($components)->not->toBeEmpty();

    foreach ($components as $component) {
        // Named as the demo content names it, e.g. "Platform Hero (home)".
        $card = platformPickerCard($component, 'Platform Some-section (home)');

        // Bug caught: Platform widgets showed the shared fallback text and an internal "Platform X (surface)" name.
        expect($card->description)->not->toBe('')
            ->and($card->description)->not->toBe($generic)
            ->and($card->description)->not->toContain('general-purpose')
            ->and($card->name)->not->toStartWith('Platform ')
            ->and($card->name)->toContain('(Home)');
    }

    platformPickerDone();
});

it('keeps the name an editor gave a Platform widget', function (): void {
    platformPickerBoot();
    $component = collect(resolve(RenderableRegistry::class)->allForType('layout-widget'))
        ->keys()
        ->first(static fn (string $key): bool => str_starts_with($key, 'capell.widget.platform.'), '');

    expect(platformPickerCard($component, 'Spring banner')->name)->toBe('Spring banner');

    platformPickerDone();
});
