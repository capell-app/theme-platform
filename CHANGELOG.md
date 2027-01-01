# Changelog

## Unreleased

- The form of a widget no longer offers words, buttons or a picture that its page does not show. What was already filled in stays.
- With Privacy Centre, the **Cookie settings** link stands with the legal links at the foot of the page.
- The space between the sections is about a third smaller on a wide window.
- The picture that opens a page's text stands beside the words as soon as there is room for both, also on a tablet. The other half of the page was empty.
- The search page and the opening have the ground of the other pages, light and dark. In dark mode search was brown.
- The title of a page is never too large for its column. A long word could break in the middle.
- The header stays on one line with a long name or long menu words. What does not fit goes into the menu.
- Links in written text keep this theme's own colour in dark mode.
- With the Daylight look, a site's own logo can be read on the header and footer. They are dark in light mode too, and the logo was chosen for a pale page.
- The picture that opens a page's text stays inside its column on a phone. In a layout with side space its right edge was cut off.
- The colours window of the visual editor says what **Primary colour** is for: the evening backgrounds, and links and small marks on pale sections.
- The form of a section shows its words, buttons and picture first. Style, time of day, background colours and the small line are under **Look**, the screen of the product has a group of its own, and the way back is offered on every page but the home page, or where it holds words.
- The theme's listing names Form Builder, which the contact page of its demo uses when it is installed.
- The label above a heading is as large as the text of its section. It was a little smaller.
- A section in a narrow column of a page puts its cards, lists and words under each other. They were squeezed side by side, because the section went by the width of the window.
- Page widgets can be read in light and dark, on the page and on a background colour of their own.
- A background colour that you choose for the page's own text now shows.
- The theme has a new look. A page can follow one working day: it opens on a night photograph with a screen of the product, and the background of each section goes from dusk to daylight.
- Every section has fields of its own in Layout Builder, for its words, pictures, links, time of day and background. Until now a section could only be filled in through its stored data. This needs Layout Builder 1.0.67 or later.
- New section: a small bar chart. You type in the numbers, and a screen reader reads them as a table.
- The links of the demo work on a site that stands under a path, such as `example.test/shop`, and in each language. They led to the root of the domain, where there was no page. A demo that is installed already keeps its old links; install the demo on a new site to get the new ones.
- Running the demo again keeps what you changed. Each site now has demo sections of its own, so an edit on one site no longer shows on another, and a second run refreshes only the sections, pages and layouts that nobody has touched. At its end the command says how many it left alone. Demos installed before this version stay as they are.
- New styles for older sections: a photograph behind the opening words, steps as a timetable, one customer's words as a quote, a wide picture, and a price in the closing words.
- The colours and typefaces of the Platform look changed. Ember and Daylight keep their colours and take the new shapes.
- The demo is a new sample business with its own pages, photographs and three stories.

### Upgrade note: the look changes, your content stays

- Words, pictures, links and menus that you stored are still shown, and saving a section in the new fields keeps them.
- If your own styles use class names such as `.dps-window-bar` or `.dps-fragment`, check them against the new views. Those names are gone.
- The pictures of the old demo stay in your media library if you installed it.

### Earlier changes

- The demo wording has no em dashes.
- The last of an odd number of cards fills its row, in the agents section, the listing and the card grids.
- Demo pages are named by their own title. The site name stood in every page title, and Capell adds it to the browser title already.
- Sections drop labels such as "System hero" unless you write your own, a hero without a picture draws no empty frame, and the newsletter section stays away when Newsletter is absent.
- Every page shows the site's own name, logo, menus, footer text, contact details and social links. A block prints only the words you gave it, so its small heading and button labels no longer appear by themselves.
- The theme's own styles work as soon as it is applied, without building the front end again, and the site's own stylesheet stays linked.
- The logo suits the colour behind it. On a dark header or footer your inverted logo is shown. Without one, the ordinary logo stands on a white plate.
- Requires Theme Foundation 1.0.67 or later, which has a class this theme uses.
- Your own pages take the colours of the chosen palette between the header and footer. In light mode their headings were nearly white on a pale page.
- The phone menu closes with Escape and when a visitor chooses a link.

### Upgrade note: your header and footer now come from your site

- The header and footer show your site's own logo, menus and contact details. If you added your own menu or contact block to the header or footer in Layout Builder, both now appear. Remove your block to show them once.
- On your own pages these class names are gone: `.dps-navbar` and `.dps-footer`, and every name that begins with them, such as `.dps-navbar-links` and `.dps-footer-grid`. If your own styles use them, use `.dps-site-header` and `.dps-site-footer` instead. Pages of the theme's demo keep the old names.
- If your project has its own copy of the theme's header or footer view, it keeps working and keeps its old look. Compare it with the new view to get your own logo and menus there.
- Update with `composer update capell-app/theme-platform --with-all-dependencies`, so the matching Foundation comes with it. Then run `php artisan capell:upgrade`, which also clears the stored copies of your pages.

## 0.0.x-dev

- Initial Platform theme package.
