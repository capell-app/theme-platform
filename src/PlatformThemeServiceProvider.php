<?php

declare(strict_types=1);

namespace Capell\ThemePlatform;

use Capell\Core\Data\RenderableDefinitionData;
use Capell\Core\Enums\FrontendRuntime;
use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Theme;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Data\ThemeDefinitionData;
use Capell\Core\ThemeStudio\Data\ThemeFrontendBuildAssetsData;
use Capell\Core\ThemeStudio\Data\ThemePresetData;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Support\Editor\StandardThemeEditorSchema;
use Capell\FoundationTheme\Support\Providers\AbstractThemeServiceProvider;
use Capell\FoundationTheme\Support\Providers\RegistersLayoutNativeThemeDefaults;
use Capell\FoundationTheme\Support\Providers\RegistersOptionalThemeSectionAvailability;
use Capell\FoundationTheme\Support\Providers\RegistersWidgetPickerCopy;
use Capell\ThemePlatform\Enums\WidgetComponentEnum;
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

    public const string CSS_BUILD_INPUT = 'resources/css/capell/themes/platform.css';

    public const string CSS_CONDITION = 'theme-css:platform';

    public static string $packageName = 'capell-app/theme-platform';

    public static function definition(): ThemeDefinitionData
    {
        return new ThemeDefinitionData(
            key: self::THEME_KEY,
            name: 'Platform',
            description: 'Dark product-UI shells with refined borders for SaaS, in the default Platform look, an Ember variant and a light Daylight variant. Roadmaps, changelogs and security proof sit in the same product windows.',
            package: self::$packageName,
            previewImage: '/vendor/capell/themes/platform.webp',
            tags: ['Dark SaaS', 'Product System', 'Workflows', 'Automation', 'Security'],
            bestFit: ['Product-led SaaS', 'Workflow platforms', 'Technical operations tools', 'AI-assisted work products', 'Team planning systems'],
            presets: [
                new ThemePresetData(
                    key: self::THEME_KEY,
                    name: 'Platform',
                    description: 'Platform visual preset for near-black surfaces, refined grey borders, soft functional glows, detailed product UI shells, workflow rails, automation, planning roadmaps, changelog, integrations, customer proof, and security.',
                    previewImage: '/vendor/capell/themes/platform.webp',
                    values: [
                        'primaryColor' => '#6478ed',
                        'accentColor' => '#8b9cff',
                        'neutralColor' => '#c8cedf',
                        'surfaceColor' => '#090a10',
                        'foregroundColor' => '#f4f6ff',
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
                new ThemePresetData(
                    key: 'ember',
                    name: 'Ember',
                    description: 'Ember visual preset for warm charcoal surfaces, molten amber accents, and a denser, high-energy operations console for automation, incident response, and security workflows.',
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
                    description: 'Daylight visual preset for pale surfaces, ink text and the same product windows, workflow rails and roadmaps as Platform, for teams that present on light screens.',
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
            includedSections: ['navigation', 'hero', 'system-hero', 'workflow-rails', 'agents-automation', 'planning-roadmap', 'changelog-integrations', 'security-proof', 'proof', 'content-listing', 'newsletter', 'cta', 'footer'],
            assets: [],
            runtime: FrontendRuntime::Blade,
            frontend: [
                'editor' => StandardThemeEditorSchema::withExtraTokens(
                    groups: ['identity' => ['windowChrome']],
                    tokens: ['windowChrome' => ['options' => ['none', 'frame', 'titlebar']]],
                ),
                'assets' => new ThemeFrontendBuildAssetsData(
                    cssSource: self::CSS_SOURCE,
                    cssBuildInput: self::CSS_BUILD_INPUT,
                    condition: self::CSS_CONDITION,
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
        $this->registerWidgetPickerCopy('capell-theme-platform', 'Platform', array_column(WidgetComponentEnum::cases(), 'value', 'name'), static fn (string $key, string $field): mixed => trans('capell-theme-platform::widget_picker.' . $key . '.' . $field));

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
