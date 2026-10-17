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
        ->toContain('id="agents-automation"')
        ->toContain('id="planning-roadmap"')
        ->toContain('id="changelog-integrations"')
        ->toContain('id="security-proof"')
        ->toContain('id="proof"')
        ->toContain('id="cta"')
        ->toContain('Northwind System')
        ->toContain('href="/theme-platform"')
        ->toContain('Workflows')
        ->toContain('Request a demo')
        ->toContain('Product')
        ->toContain('Trust')
        ->toContain('Company')
        ->not->toContain('capell-app/theme-platform')
        ->not->toContain('authoring');

    expect(substr_count($html, '<h1'))->toBe(1);

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('renders a complete contact journey with direct contact and query-free newsletter paths', function (): void {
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

    $hasNewsletterForm = str_contains($html, 'data-newsletter-form');
    $hasNewsletterFallback = str_contains($html, 'data-newsletter-unavailable');

    expect($html)
        ->toContain('id="hero"')
        ->toContain('id="system-hero"')
        ->toContain('id="security-proof"')
        ->toContain('id="newsletter"')
        ->toContain('href="mailto:solutions@northwind-system.example"')
        ->not->toContain('capell-app/theme-platform')
        ->not->toContain('authoring')
        ->and($hasNewsletterForm || $hasNewsletterFallback)->toBeTrue()
        ->and(substr_count($html, '<h1'))->toBe(1);

    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

it('renders every Platform-owned section through the shared package wrapper', function (): void {
    bootPlatformThemeForWidgetTests();

    $demoContent = new PlatformDemoContent;
    $sectionsByType = collect(['homepage', 'directory', 'detail', 'contact', 'empty', 'not-found', 'cta'])
        ->flatMap(static fn (string $surface): array => $demoContent->sectionCopy($surface))
        ->keyBy('type');
    $renderedByType = [];

    foreach (WidgetComponentEnum::cases() as $component) {
        $type = str_replace('capell.widget.platform.', '', $component->value);
        $section = $sectionsByType->get($type);

        throw_unless(is_array($section), RuntimeException::class, sprintf('Expected a [%s] Platform section.', $type));

        $widget = resolve(WidgetCreator::class)->bespokeContentWidget(
            key: sprintf('platform-%s-render-test-1', $type),
            name: sprintf('Platform %s render test', $type),
            component: $component->value,
            meta: $section,
        );
        $html = view('capell-theme-platform::widget.section', ['widget' => $widget])->render();

        expect($html)
            ->not->toBe('')
            ->not->toContain('capell-app/theme-platform')
            ->not->toContain('authoring');

        $renderedByType[$type] = $html;
    }

    expect($renderedByType)->toHaveCount(count(WidgetComponentEnum::cases()));

    expect($renderedByType['changelog-integrations'])
        ->toContain('Changelog and integrations, always in sync')
        ->toContain('Linked to your repos');

    expect($renderedByType['workflow-rails'])->toContain('Triage rail');

    expect($renderedByType['security-proof'])
        ->toContain('Identity and access')
        ->toContain('Configuration walkthrough')
        ->toContain('aria-label="Procurement evidence categories"')
        ->not->toContain('SOC 2 Type II')
        ->not->toContain('99.95% uptime');

    expect($renderedByType['newsletter'])
        ->toContain('Prefer to just follow along?')
        ->toContain('data-newsletter-unavailable')
        ->not->toContain('<form')
        ->toContain('type="email"');

    CapellCore::clearPackages();
});

it('creates distinctly-keyed security-proof widgets per surface so copy does not clobber across surfaces', function (): void {
    bootPlatformThemeForWidgetTests();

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

    // Page-specific demo layouts keep repeated section types isolated across
    // surfaces even when their semantic LayoutEnum is the same.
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

    $layout = $homepage->layout;

    throw_unless($layout instanceof Layout, RuntimeException::class, 'Expected the seeded homepage to have a Layout.');

    expect(data_get($layout->containers, 'header.meta.navigation.homeUrl'))->toBe('/theme-platform')
        ->and(data_get($layout->containers, 'header.widgets'))->toBe([])
        ->and(data_get($layout->containers, 'main.meta.html_class'))->toBe('dps-shell')
        ->and(data_get($layout->containers, 'main.widgets'))->toBe([
            ['widget_key' => 'platform-hero-homepage-1', 'occurrence' => 1],
            [
                'widget_key' => 'page-content',
                'occurrence' => 1,
                'meta' => ['page_content' => ['content']],
            ],
            ['widget_key' => 'platform-system-hero-homepage-1', 'occurrence' => 1],
            ['widget_key' => 'platform-workflow-rails-homepage-1', 'occurrence' => 1],
            ['widget_key' => 'platform-agents-automation-homepage-1', 'occurrence' => 1],
            ['widget_key' => 'platform-planning-roadmap-homepage-1', 'occurrence' => 1],
            ['widget_key' => 'platform-changelog-integrations-homepage-1', 'occurrence' => 1],
            ['widget_key' => 'platform-security-proof-homepage-1', 'occurrence' => 1],
            ['widget_key' => 'platform-proof-homepage-1', 'occurrence' => 1],
            ['widget_key' => 'platform-cta-homepage-1', 'occurrence' => 1],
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
            ['widget_key' => 'platform-hero-contact-1', 'occurrence' => 1],
            [
                'widget_key' => 'page-content',
                'occurrence' => 1,
                'meta' => ['page_content' => ['content']],
            ],
            ['widget_key' => 'platform-system-hero-contact-1', 'occurrence' => 1],
            ['widget_key' => 'platform-security-proof-contact-1', 'occurrence' => 1],
            ['widget_key' => 'platform-newsletter-contact-1', 'occurrence' => 1],
        ])
        ->and(data_get($contactLayout->containers, 'footer.meta.footer.columns'))->toHaveCount(3);

    $newsletterWidget = Widget::query()->where('key', 'platform-newsletter-contact-1')->firstOrFail();
    expect($newsletterWidget->component)->toBe('capell.widget.platform.newsletter')
        ->and($newsletterWidget->meta['heading'] ?? null)->toBe('Prefer to just follow along?')
        ->and(data_get($contact->meta, 'theme_demo.render_data.sections'))->toBeNull();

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
