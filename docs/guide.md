# Explain a software product with Platform

Platform is for product teams that want to show when in the day their software helps, and what it costs.

## Install and preview

Use a new site name in a disposable Capell installation. Replace the example domain with a local domain you control.

```sh
composer require capell-app/theme-platform
php artisan capell:theme-platform-demo --sites="Platform trial" --url="https://demo.test"
```

Open **Theme Platform** and preview the product site. Check the home page, a story and the contact page before applying the theme. See [safe demo setup](../../theme-foundation/docs/demo-setup.md) before running the demo command against an existing site.

## Presets and page sections

Platform and Ember are dark presets. Daylight is the light option. Every section has a background of its own, from night to daylight, and it may carry a time of day. A page reads best when the backgrounds follow the hours.

| Section           | Use it for                                                                                         |
| ----------------- | -------------------------------------------------------------------------------------------------- |
| Opening           | A photograph behind the words, or a picture beside them, with a screen of the product.             |
| Steps             | What happens one after the other, as rows or as a timetable with a start and an end for each step. |
| Facts or a quote  | A customer's words, or a few short facts.                                                          |
| Picture and words | A wide picture above the words, or a picture beside them.                                          |
| Bar chart         | Up to 12 bars with one or two numbers each.                                                        |
| Closing words     | One price, a sentence and a button.                                                                |

## Settings

Select the preset and adjust shared controls in Theme Studio. Fill in the words, pictures and numbers of each section in Layout Builder. A field left empty prints nothing.

## For your editor

Check that the first screen names the product and shows what a user can do. Look at the pictures at phone width, replace the sample words and prices, and follow the main button to the page it leads to.

## Extension points

Arrange the product sections in Layout Builder. Use Newsletter for a product updates sign-up when it is installed. See the [editor overview](overview.admin.md) and [package changelog](../CHANGELOG.md).
