<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Layout;
use Capell\Core\Models\Page;
use Capell\Core\Models\PageUrl;
use Capell\Core\Models\Theme;
use Capell\Core\Support\Renderables\RenderableRegistry;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Data\ThemeDemoInstallData;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageInstaller;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Support\Creator\WidgetCreator;
use Capell\ThemePlatform\Enums\WidgetComponentEnum;
use Capell\ThemePlatform\PlatformThemeServiceProvider;
use Capell\ThemePlatform\Support\Demo\PlatformDemoContent;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\View;

use function Pest\Laravel\get;

/*
|--------------------------------------------------------------------------
| Platform-owned widgets, header/footer chrome seam
|--------------------------------------------------------------------------
|
| Mirrors LiquidGlassBespokeWidgetsTest exactly. This file does NOT call
| layoutNativeDisableThemeChrome() — the whole point here is to exercise the
| real header/footer chrome path (PlatformThemeInterceptor's
| meta.header_file / meta.footer_file defaults, consumed by
| x-capell::layout.index's <x-dynamic-component> fallback).
|
*/

function bootPlatformThemeForWidgetTests(): void
{
    CapellCore::forcePackageInstalled('capell-app/theme-foundation');
    CapellCore::forcePackageInstalled(PlatformThemeServiceProvider::$packageName);

    View::addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/views');
    Lang::addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/lang');

    $registry = resolve(ThemeRegistry::class);
    $provider = new PlatformThemeServiceProvider(app());
    $provider->register();
    $provider->boot($registry);
}

it('sets header_file and footer_file defaults on a seeded Platform Theme via PlatformThemeInterceptor', function (): void {
    bootPlatformThemeForWidgetTests();

    ThemeDemoPageInstaller::run(
        data: new ThemeDemoInstallData(
            siteNames: ['Platform Chrome Test'],
            languageCodes: ['en'],
            baseUrl: 'https://platform.chrome-test.test',
        ),
        themeKey: PlatformThemeServiceProvider::THEME_KEY,
        themeName: 'Platform',
        contentProvider: new PlatformDemoContent,
    );

    $theme = Theme::query()->where('key', PlatformThemeServiceProvider::THEME_KEY)->firstOrFail();

    expect($theme->meta['header_file'] ?? null)->toBe('capell-theme-platform::header.index')
        ->and($theme->meta['footer_file'] ?? null)->toBe('capell-theme-platform::footer')
        ->and($theme->meta['body_class'] ?? null)->toBe('dps-shell');

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('renders real header and footer chrome on the seeded homepage through the header_file/footer_file seam', function (): void {
    bootPlatformThemeForWidgetTests();

    ThemeDemoPageInstaller::run(
        data: new ThemeDemoInstallData(
            siteNames: ['Platform Chrome Render Test'],
            languageCodes: ['en'],
            baseUrl: 'https://platform.chrome-render-test.test',
        ),
        themeKey: PlatformThemeServiceProvider::THEME_KEY,
        themeName: 'Platform',
        contentProvider: new PlatformDemoContent,
    );

    $homepage = Page::query()
        ->where('meta->theme_demo->theme_key', PlatformThemeServiceProvider::THEME_KEY)
        ->where('meta->theme_demo->surface', 'homepage')
        ->firstOrFail();

    $homepage->loadMissing(['pageUrl.siteDomain', 'translations']);

    $pageUrl = $homepage->pageUrl;

    throw_unless($pageUrl instanceof PageUrl, RuntimeException::class, 'Expected the seeded homepage to have a PageUrl.');

    $response = get($pageUrl->full_url);

    $response->assertOk();

    $html = $response->getContent();

    if ($html === false) {
        throw new RuntimeException('Expected the response to contain HTML.');
    }

    expect($html)->toBeString();

    expect($html)
        ->toContain('class="dps-shell')
        ->toContain('<header')
        ->toContain('<nav')
        ->toContain('<footer')
        ->toContain('id="main-content"')
        ->toContain('id="hero"')
        ->toContain('id="system-hero"')
        ->toContain('id="workflow-rails"')
        ->toContain('id="proof"')
        ->toContain('id="bar-chart"')
        ->toContain('id="cta"')
        ->toContain('Loafwright')
        ->toContain('href="/theme-platform"')
        ->toContain('Stories')
        ->toContain('href="tel:01632960340"')
        ->toContain('Oven plan')
        ->toContain('What we store')
        ->not->toContain('capell-app/theme-platform')
        ->not->toContain('authoring');

    preg_match_all('/ id="([^"]+)"/', $html, $ids);

    expect(substr_count($html, '<h1'))->toBe(1)
        // The home page holds the same kind of section twice.
        ->and(array_values(array_diff_assoc($ids[1], array_unique($ids[1]))))->toBe([]);

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('renders a contact page with a phone number, an address and what happens next', function (): void {
    bootPlatformThemeForWidgetTests();

    ThemeDemoPageInstaller::run(
        data: new ThemeDemoInstallData(
            siteNames: ['Platform Contact Render Test'],
            languageCodes: ['en'],
            baseUrl: 'https://platform.contact-render-test.test',
        ),
        themeKey: PlatformThemeServiceProvider::THEME_KEY,
        themeName: 'Platform',
        contentProvider: new PlatformDemoContent,
    );

    $contact = Page::query()
        ->where('meta->theme_demo->theme_key', PlatformThemeServiceProvider::THEME_KEY)
        ->where('meta->theme_demo->surface', 'contact')
        ->firstOrFail();

    $contact->loadMissing(['pageUrl.siteDomain', 'translations']);

    $pageUrl = $contact->pageUrl;

    throw_unless($pageUrl instanceof PageUrl, RuntimeException::class, 'Expected the seeded contact page to have a PageUrl.');

    $response = get($pageUrl->full_url);
    $response->assertOk();

    $html = $response->getContent();

    if ($html === false) {
        throw new RuntimeException('Expected the response to contain HTML.');
    }

    expect($html)->toBeString();

    expect($html)
        ->toContain('id="hero"')
        ->toContain('id="system-hero"')
        ->toContain('href="tel:01632960340"')
        ->toContain('href="mailto:hello@loafwright.example"')
        ->not->toContain('capell-app/theme-platform')
        ->not->toContain('authoring')
        ->and(substr_count($html, '<h1'))->toBe(1);

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('renders every section of the theme through the shared package wrapper', function (): void {
    bootPlatformThemeForWidgetTests();

    /** @var array<string, array<string, mixed>&array{type: string}> $stored */
    $stored = json_decode((string) file_get_contents(dirname(__DIR__) . '/Fixtures/sections-made-before.json'), true, flags: JSON_THROW_ON_ERROR);
    $sections = [...collect($stored)->keyBy('type')->all(), 'bar-chart' => ['type' => 'bar-chart', 'heading' => 'A chart', 'bars' => [['label' => 'Mon', 'first' => 3]]]];

    foreach (WidgetComponentEnum::cases() as $component) {
        $type = str_replace('capell.widget.platform.', '', $component->value);
        $widget = resolve(WidgetCreator::class)->bespokeContentWidget(
            key: sprintf('platform-%s-render-test-1', $type),
            name: sprintf('Platform %s render test', $type),
            component: $component->value,
            meta: $sections[$type],
        );

        expect(view('capell-theme-platform::widget.section', ['widget' => $widget])->render())
            ->toContain('id="' . $type . '"')
            ->not->toContain('capell-app/theme-platform')
            ->not->toContain('authoring')
            // Without the Newsletter package there is no form to send.
            ->not->toContain('type="email"');
    }

    CapellCore::clearPackages();
});

it('registers every owned component on one wrapper and names missing keys clearly', function (): void {
    bootPlatformThemeForWidgetTests();

    $registry = resolve(RenderableRegistry::class);

    foreach (WidgetComponentEnum::cases() as $component) {
        expect($registry->get('layout-widget', $component->value)->blade)
            ->toBe('capell-theme-platform::widget.section');
    }

    expect(fn () => $registry->get('layout-widget', 'capell.widget.platform.does-not-exist'))
        ->toThrow(InvalidArgumentException::class, 'Renderable [capell.widget.platform.does-not-exist] of type [layout-widget] is not registered.');

    CapellCore::clearPackages();
});

it('seeds real Layout containers and a page-content Widget through ThemeDemoPageInstaller', function (): void {
    bootPlatformThemeForWidgetTests();

    ThemeDemoPageInstaller::run(
        data: new ThemeDemoInstallData(
            siteNames: ['Platform Definition Test'],
            languageCodes: ['en'],
            baseUrl: 'https://platform.definition-test.test',
        ),
        themeKey: PlatformThemeServiceProvider::THEME_KEY,
        themeName: 'Platform',
        contentProvider: new PlatformDemoContent,
    );

    $homepage = Page::query()
        ->where('meta->theme_demo->theme_key', PlatformThemeServiceProvider::THEME_KEY)
        ->where('meta->theme_demo->surface', 'homepage')
        ->firstOrFail();
    $site = $homepage->site()->firstOrFail();

    $layout = $homepage->layout;

    throw_unless($layout instanceof Layout, RuntimeException::class, 'Expected the seeded homepage to have a Layout.');

    $key = static fn (string $key): string => WidgetCreator::keyForSite($key, $site);
    $widgetsOf = static fn (Layout $layout): array => array_column((array) data_get($layout->containers, 'main.widgets'), 'widget_key');

    expect(data_get($layout->containers, 'header.meta.navigation.homeUrl'))->toBe('/theme-platform')
        ->and(data_get($layout->containers, 'header.widgets'))->toBe([])
        ->and(data_get($layout->containers, 'main.meta.html_class'))->toBe('dps-shell')
        ->and($widgetsOf($layout))->toBe([
            $key('platform-hero-homepage-1'),
            'page-content',
            $key('platform-workflow-rails-homepage-1'),
            $key('platform-proof-homepage-1'),
            $key('platform-system-hero-homepage-1'),
            $key('platform-bar-chart-homepage-1'),
            $key('platform-system-hero-homepage-2'),
            $key('platform-cta-homepage-1'),
        ])
        ->and(data_get($layout->containers, 'footer.meta.footer.items'))->toHaveCount(3)
        ->and(data_get($layout->containers, 'footer.widgets'))->toBe([])
        ->and(Widget::query()->firstWhere('key', 'page-content'))->toBeInstanceOf(Widget::class);

    // Two pictures of the day on one page are two widgets, each with its own words.
    expect(Widget::query()->where('key', $key('platform-system-hero-homepage-1'))->firstOrFail()->meta['time'] ?? null)->toBe('7.30')
        ->and(Widget::query()->where('key', $key('platform-system-hero-homepage-2'))->firstOrFail()->meta['time'] ?? null)->toBe('8pm')
        ->and(Widget::query()->where('key', $key('platform-bar-chart-homepage-1'))->firstOrFail()->component)->toBe(WidgetComponentEnum::BarChart->value);

    $contact = Page::query()
        ->where('meta->theme_demo->theme_key', PlatformThemeServiceProvider::THEME_KEY)
        ->where('meta->theme_demo->surface', 'contact')
        ->firstOrFail();

    $contactLayout = $contact->layout;

    throw_unless($contactLayout instanceof Layout, RuntimeException::class, 'Expected the seeded contact page to have a Layout.');

    expect(data_get($contactLayout->containers, 'header.meta.navigation.ctaUrl'))->toBe('/theme-platform-contact')
        ->and($widgetsOf($contactLayout))->toBe([$key('platform-hero-contact-1'), 'page-content', $key('platform-contact-split-contact-1'), $key('platform-system-hero-contact-1')])
        ->and(data_get($contact->meta, 'theme_demo.render_data.sections'))->toBeNull();

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('installs the demo twice without a second copy of a page or a section, and leaves another site alone', function (): void {
    bootPlatformThemeForWidgetTests();
    $other = Page::factory()->create(['name' => 'Page of another site']);
    $before = $other->refresh()->toArray();
    $install = static fn (): mixed => ThemeDemoPageInstaller::run(
        data: new ThemeDemoInstallData(siteNames: ['Platform Twice Test'], languageCodes: ['en'], baseUrl: 'https://platform.twice-test.test'),
        themeKey: PlatformThemeServiceProvider::THEME_KEY,
        themeName: 'Platform',
        contentProvider: new PlatformDemoContent,
    );

    $install();
    $counts = [Page::query()->count(), Widget::query()->count(), Layout::query()->count()];
    $install();

    expect([Page::query()->count(), Widget::query()->count(), Layout::query()->count()])->toBe($counts)
        ->and($other->refresh()->toArray())->toBe($before);

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('creates a bespoke content widget through WidgetCreator with caller-supplied key, component, and meta', function (): void {
    bootPlatformThemeForWidgetTests();

    $widget = resolve(WidgetCreator::class)->bespokeContentWidget(
        key: 'platform-changelog-integrations-standalone-test-1',
        name: 'Standalone changelog test',
        component: WidgetComponentEnum::ChangelogIntegrations->value,
        meta: ['heading' => 'Test heading', 'items' => []],
    );

    expect($widget)->toBeInstanceOf(Widget::class)
        ->and($widget->key)->toBe('platform-changelog-integrations-standalone-test-1')
        ->and($widget->component)->toBe(WidgetComponentEnum::ChangelogIntegrations->value)
        ->and($widget->meta['heading'] ?? null)->toBe('Test heading');

    CapellCore::clearPackages();
});
