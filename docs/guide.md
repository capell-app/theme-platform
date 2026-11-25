# Explain a software product with Platform

Platform is for product teams that want a public site to show a software workflow, integrations and changes over time.

## Install and preview

Use a new site name in a disposable Capell installation. Replace the example domain with a local domain you control.

```sh
composer require capell-app/theme-platform
php artisan capell:theme-platform-demo --sites="Platform trial" --url="https://demo.test"
```

Open **Theme Platform** and preview the product site. Check the product hero and a longer documentation or enquiry page before applying the theme. See [safe demo setup](../../theme-foundation/docs/demo-setup.md) before running the demo command against an existing site.

## Presets and page sections

Platform and Ember are dark presets. Daylight is the light option. Use a system hero with a product image or an integration status table, then add the workflow steps people need to understand the product.

## Settings

Select the preset and adjust shared controls in Theme Studio. Enter the integration statuses, roadmap items and changelog entries in their blocks. Update those sections as the product changes.

## For your editor

Check that the first screen names the product and shows what a user can do. Inspect product images at phone width, remove sample statuses and follow the enquiry call to action after previewing the page.

## Extension points

Arrange the product sections in Layout Builder. Use Newsletter for a product updates sign-up when it is installed. See the [editor overview](overview.admin.md) and [package changelog](../CHANGELOG.md).
