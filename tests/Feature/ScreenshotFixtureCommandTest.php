<?php

declare(strict_types=1);

use Capell\Core\Actions\CreateThemeAction;
use Capell\Core\Facades\CapellCore;
use Capell\Core\ThemeStudio\Settings\ThemeStudioSettings;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Support\Themes\ThemeStudioActiveTheme;
use Capell\ThemePlatform\Console\Commands\ScreenshotFixtureCommand;
use Capell\ThemePlatform\PlatformThemeServiceProvider;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Cache;

beforeEach(function (): void {
    CapellCore::clearPackages();
    CapellCore::forcePackageInstalled('capell-app/theme-foundation');
    CapellCore::forcePackageInstalled(PlatformThemeServiceProvider::$packageName);

    $provider = new PlatformThemeServiceProvider(app());
    $provider->register();
    $provider->boot(resolve(ThemeRegistry::class));

    resolve(Kernel::class)->registerCommand(resolve(ScreenshotFixtureCommand::class));
});

it('refuses to change Theme Studio settings without --force', function (): void {
    $before = resolve(ThemeStudioSettings::class)->activePreset;

    $this->artisan('capell:theme-platform-screenshot-fixture')->assertFailed();

    expect(resolve(ThemeStudioSettings::class)->activePreset)->toBe($before);
});

it('makes the Daylight preset the active Platform preset and then restores the earlier selection', function (): void {
    $settings = resolve(ThemeStudioSettings::class);
    $settings->activeTheme = 'corporate';
    $settings->activePreset = 'boardroom';
    $settings->save();

    $this->artisan('capell:theme-platform-screenshot-fixture', ['--force' => true, '--preset' => 'daylight'])->assertSuccessful();

    expect(resolve(ThemeStudioActiveTheme::class)->current())->toBe(['theme' => 'platform', 'preset' => 'daylight']);

    // The screenshot runner calls setup and restore as separate processes on a
    // workbench whose cache store is the per-process array driver.
    Cache::flush();

    $this->artisan('capell:theme-platform-screenshot-fixture', ['--force' => true, '--restore' => true])->assertSuccessful();

    expect(resolve(ThemeStudioActiveTheme::class)->current())->toBe(['theme' => 'corporate', 'preset' => 'boardroom']);
});

it('rejects a preset the Platform theme does not ship', function (): void {
    $this->artisan('capell:theme-platform-screenshot-fixture', ['--force' => true, '--preset' => 'no-such-preset'])->assertFailed();
});

it('moves a site theme row to the preset too, because the frontend prefers the row over the setting', function (): void {
    $theme = CreateThemeAction::run(key: PlatformThemeServiceProvider::THEME_KEY, name: 'Platform', activePreset: 'platform');

    $this->artisan('capell:theme-platform-screenshot-fixture', ['--force' => true, '--preset' => 'daylight'])->assertSuccessful();

    expect(data_get($theme->fresh()?->meta, 'editor.preset.active'))->toBe('daylight');

    $this->artisan('capell:theme-platform-screenshot-fixture', ['--force' => true, '--restore' => true])->assertSuccessful();

    expect(data_get($theme->fresh()?->meta, 'editor.preset.active'))->toBe('platform');
});
