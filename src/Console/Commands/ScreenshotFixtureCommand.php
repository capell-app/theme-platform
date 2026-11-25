<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Console\Commands;

use Capell\Core\Models\Theme;
use Capell\Core\ThemeStudio\Settings\ThemeStudioSettings;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\ThemePlatform\PlatformThemeServiceProvider;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;

final class ScreenshotFixtureCommand extends Command
{
    /**
     * Setup and restore run as separate processes on a workbench whose cache
     * store lives for one process only, so the earlier selection is kept in a
     * file rather than the cache.
     */
    private const string PREVIOUS_STATE_FILE = 'framework/capell-theme-platform-screenshot-fixture.json';

    protected $signature = 'capell:theme-platform-screenshot-fixture
        {--force : Confirm an intentional disposable screenshot run}
        {--preset=daylight : The Platform preset to make active for the capture}
        {--restore : Put back the theme and preset that were active before the fixture ran}';

    protected $description = 'Activate a Platform preset through Theme Studio settings for a screenshot run, or restore the previous selection';

    public function handle(ThemeStudioSettings $settings, ThemeRegistry $themes): int
    {
        if (! $this->option('force')) {
            $this->error('Refusing to change Theme Studio settings without --force.');

            return self::FAILURE;
        }

        if ($this->option('restore')) {
            return $this->restore($settings);
        }

        $preset = $this->option('preset');

        if (! is_string($preset) || $themes->definition(PlatformThemeServiceProvider::THEME_KEY)->preset($preset) === null) {
            $this->error('The Platform theme has no preset with that key.');

            return self::FAILURE;
        }

        if (! File::exists($this->previousStatePath())) {
            File::ensureDirectoryExists(dirname($this->previousStatePath()));
            File::put($this->previousStatePath(), (string) json_encode([
                'theme' => $settings->activeTheme,
                'preset' => $settings->activePreset,
                'rows' => Theme::query()
                    ->where('key', PlatformThemeServiceProvider::THEME_KEY)
                    ->get()
                    ->mapWithKeys(static fn (Theme $theme): array => [(int) $theme->id => data_get($theme->meta, 'editor.preset.active')])
                    ->all(),
            ], JSON_THROW_ON_ERROR));
        }

        $settings->activeTheme = PlatformThemeServiceProvider::THEME_KEY;
        $settings->activePreset = $preset;
        $settings->save();

        // A site's Theme row carries its own active preset, which the frontend
        // prefers over the installation-wide setting, so the row follows it.
        foreach (Theme::query()->where('key', PlatformThemeServiceProvider::THEME_KEY)->get() as $theme) {
            $this->setRowPreset($theme, $preset);
        }

        $this->info(sprintf('Platform preset [%s] is active for the screenshot run.', $preset));

        return self::SUCCESS;
    }

    private function restore(ThemeStudioSettings $settings): int
    {
        $previous = File::exists($this->previousStatePath())
            ? json_decode(File::get($this->previousStatePath()), true)
            : null;
        File::delete($this->previousStatePath());

        if (! is_array($previous) || ! is_string($previous['theme'] ?? null) || ! is_string($previous['preset'] ?? null)) {
            $this->info('No earlier Theme Studio selection was recorded, so nothing was restored.');

            return self::SUCCESS;
        }

        $settings->activeTheme = $previous['theme'];
        $settings->activePreset = $previous['preset'];
        $settings->save();

        $rows = is_array($previous['rows'] ?? null) ? $previous['rows'] : [];

        foreach (Theme::query()->where('key', PlatformThemeServiceProvider::THEME_KEY)->get() as $theme) {
            $this->setRowPreset($theme, is_string($rows[(int) $theme->id] ?? null) ? $rows[(int) $theme->id] : null);
        }

        $this->info('Restored the earlier Theme Studio selection.');

        return self::SUCCESS;
    }

    private function previousStatePath(): string
    {
        return storage_path(self::PREVIOUS_STATE_FILE);
    }

    private function setRowPreset(Theme $theme, ?string $preset): void
    {
        $meta = is_array($theme->meta) ? $theme->meta : [];

        if ($preset === null) {
            Arr::forget($meta, 'editor.preset.active');
        } else {
            Arr::set($meta, 'editor.preset.active', $preset);
        }

        $theme->meta = $meta;
        $theme->save();
    }
}
