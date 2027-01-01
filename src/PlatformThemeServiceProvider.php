<?php

declare(strict_types=1);

namespace Capell\ThemePlatform;

use Capell\Core\Data\RenderableDefinitionData;
use Capell\Core\Enums\FrontendRuntime;
use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Theme;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Data\ThemeDefinitionData;
use Capell\Core\ThemeStudio\Data\ThemePresetData;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Support\Assets\PackagedThemeStylesheet;
use Capell\FoundationTheme\Support\Editor\StandardThemeEditorSchema;
use Capell\FoundationTheme\Support\Providers\AbstractThemeServiceProvider;
use Capell\FoundationTheme\Support\Providers\RegistersLayoutNativeThemeDefaults;
use Capell\FoundationTheme\Support\Providers\RegistersOptionalThemeSectionAvailability;
use Capell\FoundationTheme\Support\Providers\RegistersWidgetPickerCopy;
use Capell\LayoutBuilder\Contracts\Extenders\WidgetContentExtender;
use Capell\ThemePlatform\Enums\WidgetComponentEnum;
use Capell\ThemePlatform\Filament\Extenders\PlatformWidgetContentExtender;
use Capell\ThemePlatform\Providers\ConsoleServiceProvider;
use Capell\ThemePlatform\Support\Interceptors\Themes\PlatformThemeInterceptor;
use Override;

final class PlatformThemeServiceProvider extends AbstractThemeServiceProvider
{
    use RegistersLayoutNativeThemeDefaults;
    use RegistersOptionalThemeSectionAvailability;
    use RegistersWidgetPickerCopy;

    public const string THEME_KEY = 'platform';

    public const string CSS_SOURCE = 'resources/css/theme-platform.css';

    public const string CSS_CONDITION = 'theme-css:platform';

    public static string $packageName = 'capell-app/theme-platform';

    public static function definition(): ThemeDefinitionData
    {
        return new ThemeDefinitionData(
            key: self::THEME_KEY,
            name: 'Platform',
            description: 'For software products, with a large photograph, the product on a screen and one price.',
            package: self::$packageName,
            previewImage: '/vendor/capell/themes/platform.webp',
            tags: ['Product', 'Software', 'Photography', 'Pricing', 'Bar chart'],
            bestFit: ['Software for one trade', 'Workflow products', 'Planning and ordering tools', 'Subscription products', 'Products used through the working day'],
            presets: [
                new ThemePresetData(
                    key: self::THEME_KEY,
                    name: 'Platform',
                    description: 'Night plum, dawn rose and lamp yellow, with a heavy serif for headings.',
                    previewImage: '/vendor/capell/themes/platform.webp',
                    values: [
                        'primaryColor' => '#e58aa0',
                        'accentColor' => '#ffb54a',
                        'neutralColor' => '#d6ecfa',
                        'surfaceColor' => '#1c1a38',
                        'foregroundColor' => '#fffaf2',
                        'headingFont' => 'source-serif',
                        'bodyFont' => 'source-sans',
                        'spacing' => 'balanced',
                        'alignment' => 'left',
                        'cardStyle' => 'bordered',
                        'navigationStyle' => 'prominent',
                        'layoutPresentation' => 'editorial',
                        'windowChrome' => 'titlebar',
                        'motionIntensity' => 'subtle',
                        'mediaTreatment' => 'illustrated',
                        'radius' => 'md',
                        'headingScale' => 'balanced',
                        'cardDensity' => 'spacious',
                    ],
                ),
                new ThemePresetData(
                    key: 'ember',
                    name: 'Ember',
                    description: 'Warm charcoal and glowing amber, with tighter spacing and larger headings.',
                    previewImage: '/vendor/capell/themes/platform.webp',
                    values: [
                        'primaryColor' => '#d96f3d',
                        'accentColor' => '#ff9d5c',
                        'neutralColor' => '#e9c9ae',
                        'surfaceColor' => '#0f0a07',
                        'foregroundColor' => '#fdf1e6',
                        'spacing' => 'compact',
                        'alignment' => 'left',
                        'cardStyle' => 'flat',
                        'navigationStyle' => 'prominent',
                        'layoutPresentation' => 'editorial',
                        'windowChrome' => 'titlebar',
                        'motionIntensity' => 'energetic',
                        'mediaTreatment' => 'illustrated',
                        'radius' => 'sm',
                        'headingScale' => 'expressive',
                        'cardDensity' => 'compact',
                    ],
                    typePairing: 'archivo+inter',
                ),
                new ThemePresetData(
                    key: 'daylight',
                    name: 'Daylight',
                    description: 'Pale from the first screen, with ink text and blue accents.',
                    previewImage: '/vendor/capell/themes/platform.webp',
                    values: [
                        'primaryColor' => '#3a4bc4',
                        'accentColor' => '#4252d6',
                        'neutralColor' => '#4b5266',
                        'surfaceColor' => '#f7f8fc',
                        'foregroundColor' => '#14161f',
                        'headingFont' => 'sora',
                        'bodyFont' => 'inter',
                        'spacing' => 'balanced',
                        'alignment' => 'left',
                        'cardStyle' => 'bordered',
                        'navigationStyle' => 'prominent',
                        'layoutPresentation' => 'editorial',
                        'windowChrome' => 'titlebar',
                        'motionIntensity' => 'subtle',
                        'mediaTreatment' => 'illustrated',
                        'radius' => 'md',
                        'headingScale' => 'balanced',
                        'cardDensity' => 'spacious',
                    ],
                ),
            ],
            includedSections: ['navigation', 'hero', 'system-hero', 'workflow-rails', 'agents-automation', 'planning-roadmap', 'changelog-integrations', 'security-proof', 'proof', 'bar-chart', 'content-listing', 'newsletter', 'cta', 'footer'],
            assets: ['css' => PackagedThemeStylesheet::publicPath(self::THEME_KEY)],
            runtime: FrontendRuntime::Blade,
            frontend: [
                'colourUses' => ['primaryColor' => 'capell-theme-platform::theme.primary_colour_use'],
                'runtime' => ['uses_foundation_script' => true],
                'editor' => StandardThemeEditorSchema::withExtraTokens(
                    groups: ['identity' => ['windowChrome']],
                    tokens: ['windowChrome' => ['options' => ['none', 'frame', 'titlebar']]],
                ),
            ],
            extends: 'default',
        );
    }

    #[Override]
    public function register(): void
    {
        parent::register();

        $this->app->register(ConsoleServiceProvider::class);
        $this->app->tag(PlatformWidgetContentExtender::class, WidgetContentExtender::TAG);
    }

    #[Override]
    protected function bootTheme(ThemeRegistry $registry): void
    {
        $this->registerOptionalThemeSectionAvailability(
            viewName: 'capell-theme-platform::widget.section',
            packageBySection: ['newsletter' => 'capell-app/newsletter'],
        );

        $booted = $this->bootLayoutNativeThemeDefaults(
            registry: $registry,
            packageName: self::$packageName,
            translationNamespace: 'capell-theme-platform',
            translationsPath: __DIR__ . '/../resources/lang',
            viewNamespace: 'capell-theme-platform',
            viewsPath: __DIR__ . '/../resources/views',
            cssSource: self::CSS_SOURCE,
            cssCondition: self::CSS_CONDITION,
            definition: self::definition(),
            registerThemeRenderables: function (): void {
                $this->registerThemeRenderables();
            },
        );

        if (! $booted) {
            return;
        }

        // After the theme's translations are loaded, so the registry reads them even when it was resolved first.
        $this->registerWidgetPickerCopy('capell-theme-platform', 'Platform', array_column(WidgetComponentEnum::cases(), 'value', 'name'), static fn (string $key, string $field): mixed => trans('capell-theme-platform::widget_picker.' . $key . '.' . $field), array_combine(array_column(WidgetComponentEnum::cases(), 'name'), array_map(static fn (WidgetComponentEnum $widget): string => $widget->icon(), WidgetComponentEnum::cases())), []);

        $this->registerModelInterceptors();
    }

    /**
     * Register only Platform-owned keys; shared Foundation widget keys remain
     * untouched. One wrapper dispatches each persisted section payload to a
     * package-owned view after validating its enum-backed type.
     */
    private function registerThemeRenderables(): void
    {
        $registry = resolve(RenderableRegistry::class);

        foreach (WidgetComponentEnum::cases() as $widgetComponent) {
            $registry->register(new RenderableDefinitionData(
                key: $widgetComponent->value,
                type: 'layout-widget',
                blade: 'capell-theme-platform::widget.section',
            ));
        }
    }

    /**
     * Registers {@see PlatformThemeInterceptor}, scoped to
     * `self::THEME_KEY` so it only fires for a Theme row keyed
     * `platform` — see that class's docblock for why this is scoped
     * (unlike `FoundationThemeInterceptor`, which is unscoped) and for the
     * `header_file` / `footer_file` defaults it sets.
     */
    private function registerModelInterceptors(): void
    {
        CapellCore::registerModelInterceptor(Theme::class, interceptorClass: PlatformThemeInterceptor::class, key: self::THEME_KEY);
        $this->registerThemeChrome(self::THEME_KEY, PlatformThemeInterceptor::HEADER, PlatformThemeInterceptor::FOOTER);
    }
}
