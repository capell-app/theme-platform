# Theme Platform

<!-- prettier-ignore-start -->

A software company gets a home page that tells one working day of its customers. It opens at night, with a photograph and a screen of the product written as text, and the background changes from dusk to daylight as you read down the page.

Every section can carry a time of day and one of seven backgrounds. You choose the background for each section, and the text on it stays readable.

You place the sections in Layout Builder, the page builder, and fill in their words and pictures there. There are sections for a timetable, a customer's words, wide pictures and one price, and for a small bar chart. Others hold updates, plans, safeguards and a list of pages. The bar chart draws up to 12 bars from numbers you type in, and a screen reader reads them as a table.

A section left empty shows nothing. The exceptions are the list of pages, which says nothing has been published yet, and the newsletter section, which needs the Newsletter package.

Platform, the default look, is night plum with dawn rose and lamp yellow. Ember is dark, in burnt orange. Daylight is the light look, with ink text on a pale blue-white page. Each look has a dark mode.

- **Price and availability:** Check current availability and price on the [Capell Marketplace listing](https://capell.app/marketplace/extensions/theme-platform).
- **Licence:** Published under MIT in `composer.json`.
- **Requires:** `PHP ^8.4`, `capell-app/core ^1.0.87`, `capell-app/theme-foundation ^1.0.67`, `capell-app/frontend ^1.0`, `capell-app/layout-builder ^1.0.68`.
- **Install:** `composer require capell-app/theme-platform`.

## Quick Start

1. Install the package: `composer require capell-app/theme-platform`.
2. See it working on a disposable site: run `php artisan capell:theme-platform-demo --sites="Theme demo"`. Choose a new site name so the demo never touches a customer site.
3. Run `php artisan list` and verify the package command signatures are registered.

## For Developers

The layout-native provider registers typed bespoke widget keys through the shared Layout Builder pipeline.

## Configure

- **Commands:** `php artisan capell:theme-platform-demo`, `php artisan capell:theme-platform-screenshot-fixture`.

## Limits And Pitfalls

- Install the required Capell packages at the versions in `composer.json`: `capell-app/core ^1.0.87`, `capell-app/theme-foundation ^1.0.67`, `capell-app/frontend ^1.0`, `capell-app/layout-builder ^1.0.68`.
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

Read [CHANGELOG.md](CHANGELOG.md) before upgrading.

### Unreleased: Upgrade note: the look changes, your content stays

- Words, pictures, links and menus that you stored are still shown, and saving a section in the new fields keeps them.
- If your own styles use class names such as `.dps-window-bar` or `.dps-fragment`, check them against the new views. Those names are gone.
- The pictures of the old demo stay in your media library if you installed it.

### Unreleased: Upgrade note: your header and footer now come from your site

- The header and footer show your site's own logo, menus and contact details. If you added your own menu or contact block to the header or footer in Layout Builder, both now appear. Remove your block to show them once.
- On your own pages these class names are gone: `.dps-navbar` and `.dps-footer`, and every name that begins with them, such as `.dps-navbar-links` and `.dps-footer-grid`. If your own styles use them, use `.dps-site-header` and `.dps-site-footer` instead. Pages of the theme's demo keep the old names.
- If your project has its own copy of the theme's header or footer view, it keeps working and keeps its old look. Compare it with the new view to get your own logo and menus there.
- Update with `composer update capell-app/theme-platform --with-all-dependencies`, so the matching Foundation comes with it. Then run `php artisan capell:upgrade`, which also clears the stored copies of your pages.

## Next Steps

- [Package docs](docs/README.md)
- [Overview](docs/overview.md)
- [Troubleshooting](#troubleshooting)
- [Developer reference](docs/reference.md)
- [Marketplace assets](docs/assets/marketplace/)
- [Capell content language plan](../../docs/CONTENT_LANGUAGE_PLAN.md)
- [Capell documentation design system](../../docs/DESIGN_SYSTEM.md)
- [Capell and package ERD notes](../../docs/erd/capell-and-package-erds.md)
- Related packages: [Foundation Theme](../theme-foundation/README.md), [Layout Builder](../layout-builder/README.md), [Form Builder](../form-builder/README.md), [Newsletter](../newsletter/README.md).

<!-- prettier-ignore-end -->
