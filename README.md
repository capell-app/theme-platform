# Theme Platform

<!-- prettier-ignore-start -->

## What This Plugin Adds

Theme Platform is an **Available**, **No schema impact** Capell theme in the **Capell Themes** product group. It ships as `capell-app/theme-platform` and extends these surfaces: frontend.

Theme Platform adds product presentation for workflows, planning roadmaps, changelogs, and security proof. Product content stays in Capell and Layout Builder; the theme controls its public rendering.

Editors can compose product pages in Layout Builder, and visitors see a dark product interface with roadmap, workflow, and assurance sections.

Evidence: [`src/PlatformThemeServiceProvider.php`](src/PlatformThemeServiceProvider.php), [`resources/views/widget/section.blade.php`](resources/views/widget/section.blade.php), [`resources/views/sections/planning-roadmap.blade.php`](resources/views/sections/planning-roadmap.blade.php), [`capell.json`](capell.json), [`tests/Feature/PlatformBespokeWidgetsTest.php`](tests/Feature/PlatformBespokeWidgetsTest.php), [`tests/Unit/PublicOutputSafetyTest.php`](tests/Unit/PublicOutputSafetyTest.php).

Status details:

- Status: Available
- Tier: premium
- Bundle: themes
- Composer package: `capell-app/theme-platform`
- Namespace: `Capell\ThemePlatform`
- Theme key: `platform`

## Why It Matters

**For developers:** The layout-native provider registers typed bespoke widget keys through the shared Layout Builder pipeline.

**For teams:** Product teams can explain capabilities, plans, releases, and security in one consistent public presentation without duplicating source copy.

Evidence: [`src/PlatformThemeServiceProvider.php`](src/PlatformThemeServiceProvider.php), [`src/Enums/WidgetComponentEnum.php`](src/Enums/WidgetComponentEnum.php), [`tests/Unit/PlatformThemeDefinitionTest.php`](tests/Unit/PlatformThemeDefinitionTest.php), [`resources/views/widget/section.blade.php`](resources/views/widget/section.blade.php), [`resources/views/sections/planning-roadmap.blade.php`](resources/views/sections/planning-roadmap.blade.php), [`tests/Unit/PlatformDemoContentCopyPreservationTest.php`](tests/Unit/PlatformDemoContentCopyPreservationTest.php).

## Screens And Workflow

Screenshot contract: `docs/screenshots.json`.

![Platform Homepage](docs/screenshots/platform-homepage.webp)

![Platform Landing page](docs/screenshots/platform-landing.webp)

Desktop, tablet, and mobile variants remain defined in the screenshot contract; this list groups them by workflow.

- Platform Homepage (frontend, required evidence).
- Platform Landing page (frontend, required evidence).
- Platform List page (frontend, required evidence).
- Platform Search results (frontend, required evidence).
- Platform Demo enquiry (frontend, required evidence).
- Platform Page Not Found (frontend, supplementary evidence).
- Platform Call To Action (frontend, supplementary evidence).

## Technical Shape

### Service providers

- `Capell\ThemePlatform\PlatformThemeServiceProvider`

### Actions

- `InstallPlatformThemeDemoAction`

### Command signatures

- `capell:theme-platform-demo`

### Console command classes

- `DemoCommand`

### Manifest contributions

- `admin-page: Capell\ThemePlatform\Manifest\ThemeManagementPageContribution`

### Health checks

- `Capell\ThemePlatform\Health\ThemePlatformHealthCheck`

### Blade views

- `packages/theme-platform/resources/views/footer.blade.php`
- `packages/theme-platform/resources/views/header/index.blade.php`
- `packages/theme-platform/resources/views/page.blade.php`
- `packages/theme-platform/resources/views/sections/agents-automation.blade.php`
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

## Install Impact

- Required packages: `capell-app/core`, `capell-app/theme-foundation`, `capell-app/frontend`, `capell-app/layout-builder`.
- Admin navigation: declares `admin-page: ThemeManagementPageContribution`; each Filament page or resource controls its own navigation visibility.
- Admin/editor extensions: none declared.
- Permissions: no package permission declarations or Shield gates detected; host access rules still apply.
- Public routes: none declared.
- Database changes: no package migrations declared.
- Config: no package config files.
- Settings: no package settings declared.
- Queues or schedules: none declared.
- Cache tags: `theme-platform`.
- Commands: `capell:theme-platform-demo`.

## Common Pitfalls

- Keep required Capell packages on compatible v4 releases: `capell-app/core`, `capell-app/theme-foundation`, `capell-app/frontend`, `capell-app/layout-builder`.
- Keep public Blade and cached HTML free of authoring markers, model IDs, permissions, signed editor URLs, and lazy database queries.
- Custom write integrations must preserve invalidation for `theme-platform` cache tags.

## Troubleshooting

| Symptom | Likely cause | Check | Fix |
| --- | --- | --- | --- |
| Package surface is missing after install | Provider or manifest is not loaded | Confirm `capell.json`, package `composer.json`, and provider registration | Reinstall the package, refresh Composer autoload, and clear host caches |
| Public output leaks unexpected state | Render data, cache variation, or authoring boundary has regressed | Check public Blade, cache tags, and public-output safety tests | Move data loading out of Blade and rerun the package public-output tests |

## Quick Start

1. Install the package: `composer require capell-app/theme-platform`.
2. See it working: run `php artisan capell:theme-platform-demo`.
3. Open `/theme-platform` and confirm the public output renders without admin state.

## Next Steps

- [Package docs](docs/README.md)
- [Overview](docs/overview.md)
- [Troubleshooting](#troubleshooting)
- [Screenshot contract](docs/screenshots.json)
- [Marketplace assets](docs/assets/marketplace/)
- [Capell content language plan](../../docs/CONTENT_LANGUAGE_PLAN.md)
- [Capell documentation design system](../../docs/DESIGN_SYSTEM.md)
- [Capell and package ERD notes](../../docs/erd/capell-and-package-erds.md)
- Related packages: [Theme Foundation](../theme-foundation/README.md), [Layout Builder](../layout-builder/README.md), [Newsletter](../newsletter/README.md).
- Focused tests: `vendor/bin/pest packages/theme-platform/tests --configuration=phpunit.xml`.

<!-- prettier-ignore-end -->
