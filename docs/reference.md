# Theme Platform reference

<!-- prettier-ignore-start -->

Developer reference for `capell-app/theme-platform`. Start with the [README](../README.md) for what the extension does and how to install it.

## Package Details

Theme Platform is an **Available** Capell theme in the **Capell Themes** product group. It ships as `capell-app/theme-platform` and extends these surfaces: frontend.

- Status: Available
- Tier: free
- Bundle: themes
- Composer package: `capell-app/theme-platform`
- Namespace: `Capell\ThemePlatform`
- Theme key: `platform`

## Technical Shape

### Service providers

- `Capell\ThemePlatform\PlatformThemeServiceProvider`
- `Capell\ThemePlatform\Providers\ConsoleServiceProvider`

### Filament classes

- `PlatformWidgetContentExtender`
- `StoredContent`

### Actions

- `InstallPlatformThemeDemoAction`

### Command signatures

- `capell:theme-platform-demo`
- `capell:theme-platform-screenshot-fixture`

### Console command classes

- `DemoCommand`
- `ScreenshotFixtureCommand`

### Manifest contributions

- `admin-page: Capell\ThemePlatform\Manifest\ThemeManagementPageContribution`
- `console-command: Capell\ThemePlatform\Manifest\ThemePlatformScreenshotFixtureCommandContribution`

### Health checks

- `Capell\ThemePlatform\Health\ThemePlatformHealthCheck`

### Blade views

- `packages/theme-platform/resources/views/components/band.blade.php`
- `packages/theme-platform/resources/views/components/buttons.blade.php`
- `packages/theme-platform/resources/views/components/entries.blade.php`
- `packages/theme-platform/resources/views/components/links.blade.php`
- `packages/theme-platform/resources/views/components/panel.blade.php`
- `packages/theme-platform/resources/views/footer.blade.php`
- `packages/theme-platform/resources/views/header/index.blade.php`
- `packages/theme-platform/resources/views/sections/agents-automation.blade.php`
- `packages/theme-platform/resources/views/sections/bar-chart.blade.php`
- `packages/theme-platform/resources/views/sections/changelog-integrations.blade.php`
- `packages/theme-platform/resources/views/sections/content-listing.blade.php`
- `packages/theme-platform/resources/views/sections/cta.blade.php`
- `packages/theme-platform/resources/views/sections/footer.blade.php`
- `packages/theme-platform/resources/views/sections/hero.blade.php`
- `packages/theme-platform/resources/views/sections/navigation.blade.php`
- `packages/theme-platform/resources/views/sections/newsletter.blade.php`
- `packages/theme-platform/resources/views/sections/planning-roadmap.blade.php`
- `packages/theme-platform/resources/views/sections/proof.blade.php`
- `packages/theme-platform/resources/views/sections/security-proof.blade.php`
- `packages/theme-platform/resources/views/sections/system-hero.blade.php`
- `packages/theme-platform/resources/views/sections/workflow-rails.blade.php`
- `packages/theme-platform/resources/views/widget/section.blade.php`

### Cache tags

- `theme-platform`


## Data Model

This theme has no schema impact. It relies on core Capell site, page, locale, and theme records instead of declaring package-owned tables.

<!-- prettier-ignore-end -->
