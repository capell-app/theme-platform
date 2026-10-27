<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Support\Interceptors\Themes;

use Capell\Core\Contracts\ModelInterceptors\ThemeInterceptorInterface;
use Capell\Core\Models\Theme;

/**
 * Sets Platform's default header/footer chrome on its own `Theme` row.
 *
 * Registered scoped to `PlatformThemeServiceProvider::THEME_KEY` (see
 * `registerModelInterceptor(Theme::class, self::class, self::THEME_KEY)`),
 * so this only ever runs for a Theme whose `key` is `platform` — mirrors
 * `Capell\ThemeLiquidGlass\Support\Interceptors\Themes\LiquidGlassThemeInterceptor`
 * exactly. Both an unscoped `FoundationThemeInterceptor` and this scoped
 * interceptor run together for a Platform Theme, merged by
 * `HasModelInterceptors::mergeModelInterceptorData()`.
 *
 * `header_file` / `footer_file` are `x-capell::layout.index`'s own
 * documented per-theme chrome override seam (its `<x-dynamic-component>`
 * fallback) — see `PlatformThemeServiceProvider::boot()`
 * for why this is used instead of a Blade view-chain override of the
 * `capell::header.index` / `capell::footer.index` class-aliased components.
 */
final class PlatformThemeInterceptor implements ThemeInterceptorInterface
{
    public const string HEADER = 'capell-theme-platform::header.index';

    public const string FOOTER = 'capell-theme-platform::footer';

    public function beforeCreate(array $data): array
    {
        if (! isset($data['meta']) || ! is_array($data['meta'])) {
            $data['meta'] = [];
        }

        $data['meta'] = array_merge([
            'header_file' => self::HEADER,
            'footer_file' => self::FOOTER,
            // `.dps-shell` must cover editor-created pages, not only the demo
            // containers that seed their own `html_class`; the body component's
            // `$theme->getMeta('body_class')` seam is the theme-owned scope.
            'body_class' => 'dps-shell',
        ], $data['meta']);

        return $data;
    }

    public function afterCreated(Theme $theme, array $data): void {}
}
