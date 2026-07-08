# Platform

<!-- prettier-ignore-start -->

Near-black surfaces, refined borders, and product-UI shells for SaaS that works after dark. Platform is for roadmaps, changelogs, and security proof — the kind of site a product team ships alongside the product. It renders through the shared layout-builder container pipeline.

![The Platform homepage: a fixed header with the Capell wordmark and logo tile, then a full-bleed hero band carrying the page title "Northwind System — The operating surface for product teams", a bold standfirst, and a two-line summary paragraph set left in the container.](screenshots/platform-homepage.png)

## Put it on your site

```bash
composer require capell-app/theme-platform
```

Then, in the admin:

1. Open **System → Themes**. Platform appears as an installed package definition.
2. Choose **Create theme** to turn that definition into a theme record you can edit.
3. Choose **Preview**, pick the site, page, and preset you want to see, and open it in a new tab. The live site is untouched at this point.
4. When you are happy, choose **Apply theme**. Set **Activation scope** to **Global** to change the default theme for every site without its own override, or to **Selected sites** to change only the sites you name.

Applying a theme refreshes the frontend cache keys for the sites it affects, so the change shows immediately.

### Start from the demo content

The demo seeds the Northwind System site — the workflow platform used in every screenshot here — rather than leaving you with an empty shell:

```bash
php artisan capell:theme-platform-demo
```

It takes `--url`, `--languages`, and `--sites`, so you can seed a single site or a whole multilingual set.

## The pages you get

### Customer story

The proof page. Same hero rhythm as the homepage — eyebrow-length title, a claim as the standfirst ("How Helios Robotics cut release lead time in half"), then the qualifying detail underneath. The result is a case study that leads with the number rather than the logo.

![A Platform customer story page: the title "Helios Robotics — Customer Story — Northwind System" above the heading "How Helios Robotics cut release lead time in half" and a short summary of the team size and outcome.](screenshots/platform-landing.png)

### Workflow library

Platform's listing page is a library, not a feed. The hero states what is being browsed and how it is sorted before a single row appears, which is what you want when a visitor is scanning for one integration by name.

![The Platform workflow listing page: the title "Workflows — Northwind System" over the heading "Every workflow in the system" and a line explaining the entries are organised by the surface they touch.](screenshots/platform-listing.png)

### Filtered results, including nothing found

The empty state is a designed page, not a shrug. The title, heading, and body all change to say the filter matched nothing, so the page still reads as part of the product.

![The Platform search results page in its empty state: the title "No matching workflows — Northwind System", the heading "No workflows match that filter", and one line of explanatory text.](screenshots/platform-search.png)

### Contact

The one page that breaks the hero-band pattern, and deliberately. It is a two-column split: a very large display headline and a routed enquiry table on the left — project scoping, support, migration planning, partnerships, each a labelled row — with a white enquiry card floated to the right carrying name, work email, company, a **Topic** select and a message box, under a deep teal **Send enquiry** button. A footer strip states response time, location, and handover.

![The Platform contact page: "Start the right conversation" set very large on the left above four labelled routing rows, with a raised white contact form card on the right containing name, work email, company, topic and message fields and a dark teal Send enquiry button. A thin footer strip shows response time, location and handover.](screenshots/platform-contact.png)

The form fields come from `capell-app/form-builder`, which Platform supports rather than requires.

## On a phone

The container collapses to one column and the hero title wraps to three lines, but the band, the standfirst, and the summary keep their order and their vertical rhythm. The header keeps the logo tile and wordmark rather than hiding behind a burger.

![The Platform homepage on a phone: the logo tile and Capell wordmark in a slim header, then the hero title wrapped over three lines, the standfirst over two, and the summary paragraph filling the narrow column.](screenshots/platform-homepage-mobile.png)

## Before you install

Platform extends the **Foundation** theme (`default`) rather than replacing it, and needs these packages present:

- `capell-app/core`
- `capell-app/theme-foundation`
- `capell-app/frontend`
- `capell-app/layout-builder`

Composer pulls them in. The layout-builder requirement is not optional — Platform's pages are composed from its container pipeline.

If you also install `capell-app/blog`, `capell-app/form-builder`, `capell-app/newsletter`, or `capell-app/shopify-commerce`, Platform has styling for them. It declares no conflicts.

Colours, fonts, and spacing are Theme Studio tokens, so you can change them under **Customize** without editing a Blade file.

---

For the package boundary, runtime surfaces, and troubleshooting, see the [package README](../README.md).

<!-- prettier-ignore-end -->
