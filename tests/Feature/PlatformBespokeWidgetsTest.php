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
| Platform bespoke widgets, header/footer chrome seam
|--------------------------------------------------------------------------
|
| Mirrors LiquidGlassBespokeWidgetsTest exactly. This file does NOT call
| layoutNativeDisableThemeChrome() — the whole point here is to exercise the
| real header/footer chrome path (PlatformThemeInterceptor's
| meta.header_file / meta.footer_file defaults, consumed by
| x-capell::layout.index's <x-dynamic-component> fallback).
|
*/

function bootPlatformThemeForBespokeWidgetTests(): void
{
    CapellCore::forcePackageInstalled(PlatformThemeServiceProvider::$packageName);

    View::addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/views');
    Lang::addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/lang');

    $registry = resolve(ThemeRegistry::class);
    $provider = new PlatformThemeServiceProvider(app());
    $provider->register();
    $provider->boot($registry);
}

/**
 * @param  list<array<string, mixed>>  $sections
 * @return array<string, mixed>
 */
function nightShiftSectionOfType(array $sections, string $type): array
{
    $section = collect($sections)->firstWhere('type', $type);

    throw_unless(is_array($section), RuntimeException::class, sprintf('Expected a [%s] section in the demo copy under test.', $type));

    return $section;
}

it('sets header_file and footer_file defaults on a seeded Platform Theme via PlatformThemeInterceptor', function (): void {
    bootPlatformThemeForBespokeWidgetTests();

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
        ->and($theme->meta['footer_file'] ?? null)->toBe('capell-theme-platform::footer');

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('renders real header and footer chrome on the seeded homepage through the header_file/footer_file seam', function (): void {
    bootPlatformThemeForBespokeWidgetTests();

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

    expect($html)->toBeString();

    expect($html)
        ->toContain('class="dps-shell')
        ->toContain('<header')
        ->toContain('<nav')
        ->toContain('<footer')
        ->toContain('id="main-content"')
        ->toContain('Northwind System')
        ->toContain('href="/theme-platform"')
        ->toContain('Workflows')
        ->toContain('Request a demo')
        ->toContain('Product')
        ->toContain('Trust')
        ->toContain('Company')
        ->not->toContain('capell-app/theme-platform')
        ->not->toContain('authoring');

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('renders each bespoke widget view with real seeded copy and expected content fragments', function (): void {
    bootPlatformThemeForBespokeWidgetTests();

    $demoContent = new PlatformDemoContent;
    $homepageCopy = $demoContent->sectionCopy('homepage');
    $contactCopy = $demoContent->sectionCopy('contact');
    $changelogSection = nightShiftSectionOfType($homepageCopy, 'changelog-integrations');
    $workflowRailsSection = nightShiftSectionOfType($homepageCopy, 'workflow-rails');
    $securityProofSection = nightShiftSectionOfType($homepageCopy, 'security-proof');
    $newsletterSection = nightShiftSectionOfType($contactCopy, 'newsletter');

    $changelogWidget = resolve(WidgetCreator::class)->bespokeContentWidget(
        key: 'platform-changelog-integrations-render-test-1',
        name: 'Changelog render test',
        component: WidgetComponentEnum::ChangelogIntegrations->value,
        meta: $changelogSection,
    );
    $workflowRailsWidget = resolve(WidgetCreator::class)->bespokeContentWidget(
        key: 'platform-workflow-rails-render-test-1',
        name: 'Workflow rails render test',
        component: WidgetComponentEnum::WorkflowRails->value,
        meta: $workflowRailsSection,
    );
    $securityProofWidget = resolve(WidgetCreator::class)->bespokeContentWidget(
        key: 'platform-security-proof-render-test-1',
        name: 'Security proof render test',
        component: WidgetComponentEnum::SecurityProof->value,
        meta: $securityProofSection,
    );
    $newsletterWidget = resolve(WidgetCreator::class)->bespokeContentWidget(
        key: 'platform-newsletter-render-test-1',
        name: 'Newsletter render test',
        component: WidgetComponentEnum::Newsletter->value,
        meta: $newsletterSection,
    );

    $changelogHtml = view('capell-theme-platform::widget.changelog-integrations', ['widget' => $changelogWidget])->render();
    $workflowRailsHtml = view('capell-theme-platform::widget.workflow-rails', ['widget' => $workflowRailsWidget])->render();
    $securityProofHtml = view('capell-theme-platform::widget.security-proof', ['widget' => $securityProofWidget])->render();
    $newsletterHtml = view('capell-theme-platform::widget.newsletter', ['widget' => $newsletterWidget])->render();

    expect($changelogHtml)
        ->toContain('Changelog and integrations, always in sync')
        ->toContain('Linked to your repos')
        ->not->toContain('capell-app/theme-platform');

    expect($workflowRailsHtml)
        ->toContain('Workflows that move work without the busywork')
        ->toContain('Triage rail')
        ->not->toContain('capell-app/theme-platform');

    expect($securityProofHtml)
        ->toContain('Security review, organised for real decisions')
        ->toContain('Identity review')
        ->toContain('Configuration walkthrough')
        ->toContain('aria-label="Procurement evidence categories"')
        ->not->toContain('SOC 2 Type II')
        ->not->toContain('99.95% uptime')
        ->not->toContain('capell-app/theme-platform');

    expect($newsletterHtml)
        ->toContain('Prefer to just follow along?')
        ->toContain('data-newsletter-unavailable')
        ->not->toContain('<form')
        ->toContain('type="email"')
        ->not->toContain('capell-app/theme-platform');

    CapellCore::clearPackages();
});

it('creates distinctly-keyed security-proof widgets per surface so copy does not clobber across surfaces', function (): void {
    bootPlatformThemeForBespokeWidgetTests();

    ThemeDemoPageInstaller::run(
        data: new ThemeDemoInstallData(
            siteNames: ['Platform Widget Keys Test'],
            languageCodes: ['en'],
            baseUrl: 'https://platform.widget-keys-test.test',
        ),
        themeKey: PlatformThemeServiceProvider::THEME_KEY,
        themeName: 'Platform',
        contentProvider: new PlatformDemoContent,
    );

    // `contact` (LayoutEnum::System) is used deliberately here rather than
    // `cta` (LayoutEnum::Default): `ThemeDemoPageInstaller::installLayoutContainers()`
    // resolves `Layout` rows by `layout_key`, which several demo surfaces
    // deliberately share (mirroring LiquidGlassDemoContent's own layout
    // assignments), and only ever writes `containers` once per shared
    // `Layout` row unless `--force` is set — so a later surface sharing an
    // already-seeded `LayoutEnum::Default` row (here, `detail`, which runs
    // first among the default-layout surfaces) never gets its own
    // bespoke widgets seeded. `contact` is the only `LayoutEnum::System`
    // surface that both carries a bespoke `security-proof` section and runs
    // before `not-found` (its only System-layout sibling, which carries no
    // bespoke widgets), so it reliably gets its own widgets seeded.
    $homepageSecurityProof = Widget::query()->where('key', 'platform-security-proof-homepage-1')->firstOrFail();
    $contactSecurityProof = Widget::query()->where('key', 'platform-security-proof-contact-1')->firstOrFail();
    $contactNewsletter = Widget::query()->where('key', 'platform-newsletter-contact-1')->firstOrFail();

    expect($homepageSecurityProof->meta['heading'] ?? null)->toBe('Security review, organised for real decisions')
        ->and($contactSecurityProof->meta['heading'] ?? null)->toBe('The security questions, answered first')
        ->and($contactNewsletter->component)->toBe(WidgetComponentEnum::Newsletter->value)
        ->and($contactNewsletter->meta['heading'] ?? null)->toBe('Prefer to just follow along?')
        ->and($homepageSecurityProof->getKey())->not->toBe($contactSecurityProof->getKey());

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('throws a clear error naming the missing key when a widget references an unregistered bespoke component', function (): void {
    bootPlatformThemeForBespokeWidgetTests();

    $registry = resolve(RenderableRegistry::class);

    expect($registry->get('layout-widget', WidgetComponentEnum::ChangelogIntegrations->value)->blade)
        ->toBe('capell-theme-platform::widget.changelog-integrations');

    expect($registry->get('layout-widget', WidgetComponentEnum::Newsletter->value)->blade)
        ->toBe('capell-theme-platform::widget.newsletter');

    expect(fn () => $registry->get('layout-widget', 'capell.widget.platform.does-not-exist'))
        ->toThrow(InvalidArgumentException::class, 'Renderable [capell.widget.platform.does-not-exist] of type [layout-widget] is not registered.');

    CapellCore::clearPackages();
});

it('seeds real Layout containers and a page-content Widget through ThemeDemoPageInstaller', function (): void {
    bootPlatformThemeForBespokeWidgetTests();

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

    $layout = $homepage->layout;

    throw_unless($layout instanceof Layout, RuntimeException::class, 'Expected the seeded homepage to have a Layout.');

    expect(data_get($layout->containers, 'header.meta.navigation.homeUrl'))->toBe('/theme-platform')
        ->and(data_get($layout->containers, 'header.widgets'))->toBe([])
        ->and(data_get($layout->containers, 'main.meta.html_class'))->toBe('dps-shell')
        ->and(data_get($layout->containers, 'main.widgets'))->toBe([
            ['widget_key' => 'page-content', 'occurrence' => 1],
            ['widget_key' => 'platform-workflow-rails-homepage-1', 'occurrence' => 1],
            ['widget_key' => 'platform-changelog-integrations-homepage-1', 'occurrence' => 1],
            ['widget_key' => 'platform-security-proof-homepage-1', 'occurrence' => 1],
        ])
        ->and(data_get($layout->containers, 'footer.meta.footer.columns'))->toHaveCount(3)
        ->and(data_get($layout->containers, 'footer.widgets'))->toBe([]);

    $widget = Widget::query()->firstWhere('key', 'page-content');

    expect($widget)->toBeInstanceOf(Widget::class);

    $workflowRailsWidget = Widget::query()->where('key', 'platform-workflow-rails-homepage-1')->firstOrFail();

    expect($workflowRailsWidget->component)->toBe('capell.widget.platform.workflow-rails')
        ->and($workflowRailsWidget->meta['heading'] ?? null)->toBe('Workflows that move work without the busywork');

    $changelogWidget = Widget::query()->where('key', 'platform-changelog-integrations-homepage-1')->firstOrFail();

    expect($changelogWidget->component)->toBe('capell.widget.platform.changelog-integrations')
        ->and($changelogWidget->meta['heading'] ?? null)->toBe('Changelog and integrations, always in sync');

    $securityProofWidget = Widget::query()->where('key', 'platform-security-proof-homepage-1')->firstOrFail();

    expect($securityProofWidget->component)->toBe('capell.widget.platform.security-proof')
        ->and($securityProofWidget->meta['heading'] ?? null)->toBe('Security review, organised for real decisions');

    $contact = Page::query()
        ->where('meta->theme_demo->theme_key', PlatformThemeServiceProvider::THEME_KEY)
        ->where('meta->theme_demo->surface', 'contact')
        ->firstOrFail();

    $contactLayout = $contact->layout;

    throw_unless($contactLayout instanceof Layout, RuntimeException::class, 'Expected the seeded contact page to have a Layout.');

    expect(data_get($contactLayout->containers, 'header.meta.navigation.ctaUrl'))->toBe('/theme-platform-contact')
        ->and(data_get($contactLayout->containers, 'main.meta.html_class'))->toBe('dps-shell')
        ->and(data_get($contactLayout->containers, 'main.widgets'))->toBe([
            ['widget_key' => 'page-content', 'occurrence' => 1],
            ['widget_key' => 'platform-security-proof-contact-1', 'occurrence' => 1],
            ['widget_key' => 'platform-newsletter-contact-1', 'occurrence' => 1],
        ])
        ->and(data_get($contactLayout->containers, 'footer.meta.footer.columns'))->toHaveCount(3);

    $newsletterWidget = Widget::query()->where('key', 'platform-newsletter-contact-1')->firstOrFail();

    expect($newsletterWidget->component)->toBe('capell.widget.platform.newsletter')
        ->and($newsletterWidget->meta['heading'] ?? null)->toBe('Prefer to just follow along?');

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('creates a bespoke content widget through WidgetCreator with caller-supplied key, component, and meta', function (): void {
    bootPlatformThemeForBespokeWidgetTests();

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
