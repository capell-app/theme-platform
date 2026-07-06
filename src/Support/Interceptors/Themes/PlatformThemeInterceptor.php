<?php

declare(strict_types=1);

namespace Capell\ThemeStudio\Platform\Support\Interceptors\Themes;

use Capell\Core\Contracts\ModelInterceptors\ThemeInterceptorInterface;
use Capell\Core\Models\Theme;

/**
 * Sets Platform's default header/footer chrome on its own `Theme` row.
 *
 * Registered scoped to `PlatformThemeServiceProvider::THEME_KEY` (see
 * `registerModelInterceptor(Theme::class, self::class, self::THEME_KEY)`),
 * so this only ever runs for a Theme whose `key` is `platform` — mirrors
 * `Capell\ThemeStudio\LiquidGlass\Support\Interceptors\Themes\LiquidGlassThemeInterceptor`
 * exactly. Both an unscoped `FoundationThemeInterceptor` and this scoped
 * interceptor run together for a Platform Theme, merged by
 * `HasModelInterceptors::mergeModelInterceptorData()`.
 *
 * `header_file` / `footer_file` are `x-capell::layout.index`'s own
 * documented per-theme chrome override seam (its `<x-dynamic-component>`
 * fallback) — see `PlatformThemeServiceProvider::registerLayoutAreas()`
 * for why this is used instead of a Blade view-chain override of the
 * `capell::header.index` / `capell::footer.index` class-aliased components.
 */
final class PlatformThemeInterceptor implements ThemeInterceptorInterface
{
    public function beforeCreate(array $data): array
    {
        if (! isset($data['meta']) || ! is_array($data['meta'])) {
            $data['meta'] = [];
        }

        $data['meta'] = array_merge([
            'header_file' => 'capell-theme-platform::header.index',
            'footer_file' => 'capell-theme-platform::footer',
        ], $data['meta']);

        return $data;
    }

    public function afterCreated(Theme $theme, array $data): void {}
}
