# Theme Platform

<!-- prettier-ignore-start -->

## What This Plugin Adds

Theme Platform is an **Available**, **No schema impact** Capell theme in the **Capell Themes** product group. It ships as `capell-app/theme-platform` and extends these surfaces: frontend.

Near-black surfaces, refined borders, and product-UI shells for SaaS that works after dark. Roadmaps, changelogs, and security proof - all glowing quietly. Renders through the shared layout-builder container pipeline.

After install, admins can select the theme through the core theme management surface. Editors keep using normal Capell content workflows while the package controls public presentation.

Status details:

- Status: Available
- Tier: premium
- Bundle: themes
- Composer package: `capell-app/theme-platform`
- Namespace: `Capell\ThemePlatform`
- Theme key: `platform`

## Why It Matters

**For developers:** The package gives developers package-owned service providers, Actions, and Blade views instead of pushing this behaviour into core or application code.

**For teams:** Near-black surfaces, refined borders, and product-UI shells for SaaS that works after dark.

## Screens And Workflow

Screenshot contract: `docs/screenshots.json`.

![Platform Homepage](docs/screenshots/platform-homepage.png)

![Platform Landing page](docs/screenshots/platform-landing.png)

- Platform Homepage (frontend, required).
- Platform Homepage - Tablet (frontend, optional).
- Platform Homepage - Mobile (frontend, optional).
- Platform Landing page (frontend, required).
- Platform Landing page - Tablet (frontend, optional).
- Platform Landing page - Mobile (frontend, optional).
- Platform List page (frontend, required).
- Platform List page - Tablet (frontend, optional).
- Platform List page - Mobile (frontend, optional).
- Platform Search results (frontend, required).
- Platform Search results - Tablet (frontend, optional).
- Platform Search results - Mobile (frontend, optional).
- Platform Contact form (frontend, required).
- Platform Contact form - Tablet (frontend, optional).
- Platform Contact form - Mobile (frontend, optional).
- Platform Page Not Found (frontend, optional).
- Platform Page Not Found - Tablet (frontend, optional).
- Platform Page Not Found - Mobile (frontend, optional).
- Platform Call To Action (frontend, optional).
- Platform Call To Action - Tablet (frontend, optional).
- Platform Call To Action - Mobile (frontend, optional).

## Technical Shape

- Service providers: `Capell\ThemePlatform\PlatformThemeServiceProvider`.
- Actions: `InstallPlatformThemeDemoAction`.
- Command signatures: `capell:theme-platform-demo`.
- Console command classes: `DemoCommand`.
- Manifest contributions: `admin-page: Capell\ThemePlatform\Manifest\ThemeManagementPageContribution`.
- Health checks: `Capell\ThemePlatform\Health\ThemePlatformHealthCheck`.
- Blade views: `packages/theme-platform/resources/views/footer.blade.php`, `packages/theme-platform/resources/views/header/index.blade.php`, `packages/theme-platform/resources/views/page.blade.php`, `packages/theme-platform/resources/views/sections/agents-automation.blade.php`, `packages/theme-platform/resources/views/sections/changelog-integrations.blade.php`, `packages/theme-platform/resources/views/sections/content-listing.blade.php`, `packages/theme-platform/resources/views/sections/cta.blade.php`, `packages/theme-platform/resources/views/sections/footer.blade.php`, `packages/theme-platform/resources/views/sections/hero.blade.php`, `packages/theme-platform/resources/views/sections/navigation.blade.php`, `packages/theme-platform/resources/views/sections/newsletter.blade.php`, `packages/theme-platform/resources/views/sections/planning-roadmap.blade.php`, `and 8 more`.
- Cache tags: `theme-platform`.

## Data Model

This theme has no schema impact. It relies on core Capell site, page, locale, and theme records instead of declaring package-owned tables.

## Install Impact

- Admin navigation: contributes admin extension points through `capell.json`.
- Permissions: none declared in `capell.json`.
- Public routes: none detected in package route files.
- Database changes: no package migrations declared.
- Settings: no package settings declared.
- Queues or schedules: none detected in standard package paths.
- Cache tags: `theme-platform`.
- Commands: `capell:theme-platform-demo`.

## Common Pitfalls

- Keep public Blade and cached HTML free of authoring markers, model IDs, permissions, signed editor URLs, and lazy database queries.
- Keep `composer.json`, `composer.local.json`, `capell.json`, docs, screenshots, and tests aligned when the package surface changes.

## Troubleshooting

| Symptom | Likely cause | Check | Fix |
| --- | --- | --- | --- |
| Package surface is missing after install | Provider or manifest is not loaded | Confirm `capell.json`, package `composer.json`, and provider registration | Reinstall the package, refresh Composer autoload, and clear host caches |
| Background work does not run | Queue worker or scheduled command is not active | Check package jobs, commands, and host scheduler configuration | Start the queue or scheduler, then run the focused command or package test |
| Public output leaks unexpected state | Render data, cache variation, or authoring boundary has regressed | Check public Blade, cache tags, and public-output safety tests | Move data loading out of Blade and rerun the package public-output tests |

## Quick Start

1. Install the package: `composer require capell-app/theme-platform`.
2. Run the required setup: `php artisan capell:theme-platform-demo`.
3. Verify the package provider is registered and the related frontend, command, or extension point is active.

## Next Steps

- [Package docs](docs/README.md)
- [Overview](docs/overview.md)
- [Screenshot contract](docs/screenshots.json)
- [Marketplace assets](docs/assets/marketplace/)
- [Capell content language plan](../../docs/CONTENT_LANGUAGE_PLAN.md)
- [Capell documentation design system](../../docs/DESIGN_SYSTEM.md)
- [Capell and package ERD notes](../../docs/erd/capell-and-package-erds.md)
- Related packages: [Theme Foundation](../theme-foundation/README.md), [Layout Builder](../layout-builder/README.md), [Newsletter](../newsletter/README.md).
- Focused tests: `vendor/bin/pest packages/theme-platform/tests --configuration=phpunit.xml`.

<!-- prettier-ignore-end -->
