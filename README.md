# Theme Platform

<!-- prettier-ignore-start -->

A software company that sells to teams gets a home page where a framed window with a title bar shows the product, beside a headline you write. The window holds a picture you add, or a small table of integrations with a status for each, typed in by you.

Further blocks cover workflow steps, automation, a changelog and a security section. You write every heading and entry, including the label beside each changelog entry and the roadmap columns, such as Now, Next and Later. The small labels above most blocks, such as Security proof, are fixed wording. You place the blocks in Layout Builder, the page builder. A block left empty shows nothing. The exceptions are the latest content list, which says nothing has been published yet, and the newsletter block, which needs the Newsletter package and prints the label Product updates. Without footer blocks of your own, the footer shows only your site title.

Platform, the default look, is dark, with near-white text and periwinkle blue accents on a blue-tinted black. Ember is dark too, in burnt orange and light orange on a brown-tinted black. Daylight is the light look, with ink text on a pale blue-white page.

- **Price and availability:** Check current availability and price on the [Capell Marketplace listing](https://capell.app/extensions/theme-platform).
- **Licence:** Check the licence terms on the [Capell Marketplace listing](https://capell.app/extensions/theme-platform).
- **Requires:** `PHP ^8.4`, `capell-app/core ^1.0.72`, `capell-app/theme-foundation ^1.0`, `capell-app/frontend ^1.0`, `capell-app/layout-builder ^1.0`.
- **Install:** `composer require capell-app/theme-platform`.

## Quick Start

1. Install the package: `composer require capell-app/theme-platform`.
2. See it working on a disposable site: run `php artisan capell:theme-platform-demo --sites="Theme demo"`. Choose a new site name for your demo; keep customer sites for the Preview → Apply workflow above.
3. Run `php artisan list` and verify the package command signatures are registered.

## For Developers

The layout-native provider registers typed bespoke widget keys through the shared Layout Builder pipeline.

## Configure

- **Commands:** `php artisan capell:theme-platform-demo`, `php artisan capell:theme-platform-screenshot-fixture`.

## Limits And Pitfalls

- Install the required Capell packages at the versions in `composer.json`: `capell-app/core ^1.0.72`, `capell-app/theme-foundation ^1.0`, `capell-app/frontend ^1.0`, `capell-app/layout-builder ^1.0`.
- Keep public Blade and cached HTML free of authoring markers, model IDs, permissions, signed editor URLs, and lazy database queries.
- Custom write integrations must preserve invalidation for `theme-platform` cache tags.

## Screens And Workflow

![Platform Homepage](docs/screenshots/platform-homepage.webp)

![Platform Homepage in the Daylight preset](docs/screenshots/platform-homepage-daylight.webp)

- Platform Homepage (frontend).
- Platform Homepage in the Daylight preset (frontend).
- Platform Landing page (frontend).
- Platform List page (frontend).
- Platform Search results (frontend).
- Platform Demo enquiry (frontend).
- Platform Page Not Found (frontend).
- Platform Call To Action (frontend).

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
- Commands: `capell:theme-platform-demo`, `capell:theme-platform-screenshot-fixture`.

## Troubleshooting

| Symptom | Likely cause | Check | Fix |
| --- | --- | --- | --- |
| Package surface is missing after install | Provider or manifest is not loaded | Confirm `capell.json`, package `composer.json`, and provider registration | Reinstall the package, refresh Composer autoload, and clear host caches |
| Public output leaks unexpected state | Render data, cache variation, or authoring boundary has regressed | Check public Blade, cache tags, and public-output safety tests | Move data loading out of Blade and rerun the package public-output tests |

## Upgrading

No manual steps between minor versions.

Read [CHANGELOG.md](CHANGELOG.md) before upgrading.

## Next Steps

- [Package docs](docs/README.md)
- [Overview](docs/overview.md)
- [Troubleshooting](#troubleshooting)
- [Developer reference](docs/reference.md)
- [Marketplace assets](docs/assets/marketplace/)
- [Capell content language plan](../../docs/CONTENT_LANGUAGE_PLAN.md)
- [Capell documentation design system](../../docs/DESIGN_SYSTEM.md)
- [Capell and package ERD notes](../../docs/erd/capell-and-package-erds.md)
- Related packages: [Foundation Theme](../theme-foundation/README.md), [Layout Builder](../layout-builder/README.md), [Newsletter](../newsletter/README.md).

<!-- prettier-ignore-end -->
