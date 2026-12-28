<?php

declare(strict_types=1);

use Capell\Frontend\Facades\Frontend;
use Capell\Frontend\Support\State\FrontendState;
use Capell\Tests\Support\UnfilledThemeSections;
use Capell\ThemePlatform\Enums\SectionTone;
use Capell\ThemePlatform\Support\BarChart;
use Capell\ThemePlatform\Support\StageTimetable;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/** @param  array<string, mixed>  $section */
function platformSection(array $section): string
{
    $type = is_string($section['type']) ? $section['type'] : '';

    $html = UnfilledThemeSections::for(dirname(__DIR__, 2))->render('sections.' . $type, $section);

    // How the view is laid out in its file is of no interest here.
    return html_entity_decode((string) preg_replace(['/\s*([<>])\s*/', '/\s+/'], ['$1', ' '], $html), ENT_QUOTES | ENT_HTML5);
}

/** @return array<string, array{array<string, mixed>&array{type: string}}> */
function platformSectionsMadeBefore(): array
{
    /** @var array<string, array<string, mixed>&array{type: string}> $stored */
    $stored = json_decode((string) file_get_contents(dirname(__DIR__) . '/Fixtures/sections-made-before.json'), true, flags: JSON_THROW_ON_ERROR);

    return array_map(static fn (array $section): array => [$section], $stored);
}

/** @return list<array<string, mixed>> */
function platformEntries(int $number): array
{
    return array_map(static fn (int $entry): array => ['title' => 'Entry ' . $entry, 'summary' => 'Words of entry ' . $entry, 'value' => 'Value ' . $entry, 'label' => 'Label ' . $entry, 'first' => $entry, 'image' => '/picture-' . $entry . '.webp'], range(1, $number));
}

beforeEach(function (): void {
    app('translator')->addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/lang');
});

it('still shows every word, link and picture of a section made before the redesign', function (array $section): void {
    $html = platformSection($section);

    expect($html)->not->toBeEmpty();

    // The form of the newsletter is only there with its package, so its own words are looked at in a test of their own.
    $without = $section['type'] === 'newsletter' ? ['email_label', 'button', 'note'] : [];

    array_walk_recursive($section, function (mixed $value, string|int $key) use ($html, $without): void {
        if (! in_array($key, ['type', 'tone', 'style', 'action', ...$without], true)) {
            expect($html)->toContain(is_string($value) ? $value : '');
        }
    });
})->with(platformSectionsMadeBefore());

it('keeps the words of a stored newsletter form', function (): void {
    Route::has('capell-newsletter.subscribe') || Route::post('/newsletter/subscribe', static fn (): string => 'subscribed')->name('capell-newsletter.subscribe');
    Route::getRoutes()->refreshNameLookups();

    expect(platformSection(platformSectionsMadeBefore()['a newsletter'][0]))
        ->toContain('Old email label')
        ->toContain('Old letter button')
        ->toContain('Old letter note');
});

it('marks the link of the page that is open, and none on a not-found page', function (): void {
    $menu = ['type' => 'navigation', 'items' => [['label' => 'Home', 'url' => '/'], ['label' => 'Prices', 'url' => '/prices']]];

    Frontend::swap(new FrontendState);
    expect(platformSection($menu))->toContain('href="/" aria-current="page"')->not->toContain('href="/prices" aria-current');

    // The stored not-found page is drawn as a request for the home page.
    Frontend::swap((new FrontendState)->markAsError());
    expect(platformSection($menu))->not->toContain('aria-current');
});

it('leaves no empty frame where a picture may not be drawn', function (): void {
    $refused = 'https://pictures.elsewhere.test/refused.webp';

    expect(platformSection(['type' => 'hero', 'heading' => 'Heading', 'mediaUrl' => $refused]))->toContain('Heading')->not->toContain('<figure')
        ->and(platformSection(['type' => 'system-hero', 'heading' => 'Heading', 'image' => $refused]))->not->toContain('<figure')->not->toContain($refused)
        ->and(platformSection(['type' => 'content-listing', 'items' => [['title' => 'Entry', 'image' => $refused]]]))->toContain('Entry')->not->toContain($refused);
});

it('draws an uploaded picture on a site without https', function (): void {
    config(['app.url' => 'http://localhost:8200', 'filesystems.disks.public.url' => 'http://localhost:8200/storage']);
    Storage::forgetDisk('public');

    $upload = ['pictureUpload' => 'theme-platform/shop.webp'];

    foreach ([['type' => 'hero', 'heading' => 'Heading', ...$upload], ['type' => 'system-hero', 'heading' => 'Heading', ...$upload], ['type' => 'content-listing', 'items' => [['title' => 'Entry', ...$upload]]]] as $section) {
        expect(platformSection($section))->toMatch('~<img[^>]* src="http://localhost:8200/storage/theme-platform/shop\.webp"~');
    }
});

it('gives the links below a link to the phone menu', function (): void {
    $html = platformSection(['type' => 'navigation', 'items' => [
        ['label' => 'Bread', 'url' => '/bread', 'children' => [['label' => 'Rye', 'url' => '/bread/rye'], ['label' => 'Unsafe', 'url' => 'javascript:alert(1)']]],
        ['label' => 'Only a group', 'children' => [['label' => 'Below it', 'url' => '/below']]],
    ]]);

    expect($html)->toContain('href="/bread/rye"')->toContain('Only a group')->toContain('href="/below"')->not->toContain('javascript:')
        ->and(substr_count($html, '<li>'))->toBe(1);
});

it('leaves out the heading and the words that an entry does not have', function (): void {
    expect(platformSection(['type' => 'content-listing', 'items' => [['meta' => '9 October']]]))->toContain('9 October')->not->toContain('<h3></h3>')->not->toContain('<p></p>');
});

it('reads the older name of a key when a form left the newer one empty', function (): void {
    $html = platformSection(['type' => 'hero', 'heading' => null, 'title' => 'Kept title', 'summary' => '', 'description' => 'Kept words', 'actions' => [], 'primary_label' => 'Kept button', 'primary_url' => '/kept']);

    expect($html)->toContain('Kept title')->toContain('Kept words')->toContain('href="/kept"');
});

it('stands every section on the background its owner chose', function (): void {
    foreach (SectionTone::cases() as $tone) {
        expect(platformSection(['type' => 'proof', 'tone' => $tone->value, 'items' => platformEntries(2)]))->toContain('dps-tone-' . $tone->value . '"');
    }

    // Something unknown, or nothing, gives the usual background of that section.
    expect(platformSection(['type' => 'cta', 'heading' => 'Words', 'tone' => 'no-such-tone']))->toContain('dps-tone-lamp')
        ->and(platformSection(['type' => 'hero', 'heading' => 'Words']))->toContain('dps-tone-night');
});

it('draws the time of day only where one was typed', function (string $type): void {
    $section = ['type' => $type, 'heading' => 'Heading', 'items' => platformEntries(2), 'bars' => platformEntries(2)];

    expect(platformSection([...$section, 'time' => '5.30']))->toContain('<p class="dps-time">5.30</p>')
        ->and(platformSection([...$section, 'time' => '3.40am']))->toContain('<p class="dps-time dps-time-wide">3.40am</p>')
        ->and(platformSection([...$section, 'time' => 'Early afternoon']))->toContain('dps-time-long')
        ->and(platformSection([...$section, 'time' => '']))->not->toContain('dps-time');
})->with(['hero', 'system-hero', 'workflow-rails', 'proof', 'bar-chart', 'cta', 'content-listing']);

it('writes the screen of the product as text, with the state of a row in words', function (): void {
    $html = platformSection(['type' => 'hero', 'heading' => 'Heading', 'fragment' => [
        'title' => "Thursday's bake",
        'time' => '3.40am',
        'rows' => [['name' => 'Rye', 'status' => '28', 'tone' => 'done'], ['name' => 'Baguette', 'status' => '0', 'tone' => 'made up'], ['name' => '']],
        'finding' => 'Rain until noon',
    ]]);

    foreach (['done', 'open', 'ok', 'warn', 'error'] as $mark) {
        expect(platformSection(['type' => 'hero', 'fragment' => ['rows' => [['name' => 'Rye', 'tone' => $mark]]]]))
            ->toContain('<span class="sr-only">' . __('capell-theme-platform::sections.panel.' . $mark) . '</span>');
    }

    expect($html)->toContain("Thursday's bake")->toContain('3.40am')->toContain('Rain until noon')
        ->toContain(__('capell-theme-platform::sections.panel.done'))
        ->toContain('<span class="dps-panel-value">0</span>')
        ->toContain('dps-panel-row-plain')
        ->and(substr_count($html, 'class="dps-panel-row '))->toBe(2);
});

it('draws a bar chart that can be read as a table', function (): void {
    $section = ['type' => 'bar-chart', 'heading' => 'What was left', 'firstName' => 'Sold', 'secondName' => 'Left over', 'bars' => [
        ['label' => 'Mon', 'first' => '30', 'second' => 10],
        ['label' => 'Tue', 'first' => 20, 'second' => null],
        ['label' => 'Wed', 'first' => 1234.5, 'second' => -4],
    ]];
    $html = platformSection($section);

    expect($html)->toContain('<caption>What was left</caption>')
        ->toContain('<th scope="col">Sold</th>')
        ->toContain('<th scope="col">Left over</th>')
        ->toContain('<th scope="row">Mon</th><td>30</td><td>10</td>')
        ->toContain('<th scope="row">Tue</th><td>20</td><td></td>')
        ->toContain('<th scope="row">Wed</th><td>1,234.5</td><td>-4</td>')
        ->not->toContain('style=');

    // Numbers without a name are still read out.
    expect(platformSection(array_replace($section, ['secondName' => ''])))->toContain(__('capell-theme-platform::sections.chart.second_number'))->toContain('<td>10</td>');

    app()->setLocale('de');

    expect(platformSection($section))->toContain('1.234,5');
});

it('measures every bar against the tallest one', function (): void {
    $chart = BarChart::from(['bars' => [['label' => 'A', 'first' => 50, 'second' => 50], ['label' => 'B', 'first' => 25], ['first' => 'many']]]);

    expect($chart['bars'] ?? [])->toHaveCount(2)
        ->and(array_column($chart['bars'] ?? [], 'firstHeight'))->toBe([50, 25])
        ->and(array_column($chart['bars'] ?? [], 'secondHeight'))->toBe([50, 0])
        // Noughts are numbers: the chart is drawn without bars. A number too large to be one is left out.
        ->and(BarChart::from(['bars' => [['label' => 'A', 'first' => 0]]])['bars'][0] ?? [])->toMatchArray(['first' => '0', 'firstHeight' => 0])
        ->and(BarChart::from(['bars' => [['label' => 'A', 'first' => '1e999'], ['label' => 'B', 'first' => 2]]])['bars'][0] ?? [])->toMatchArray(['first' => '', 'firstHeight' => 0])
        ->and(BarChart::from(['bars' => [['label' => 'A', 'first' => -4]]])['bars'][0] ?? [])->toMatchArray(['first' => '-4', 'firstHeight' => 0])
        ->and(BarChart::from(['bars' => [['label' => 'A']]]))->toBeNull()
        ->and(BarChart::from(['bars' => 'nothing']))->toBeNull();
});

it('lays steps out on the hours of the day, and keeps the ones without a time', function (): void {
    $timetable = StageTimetable::from([
        ['title' => 'Sourdough', 'starts' => '04:00', 'ends' => '06:00'],
        ['title' => 'Buns', 'starts' => '6:30', 'ends' => '08:00'],
        ['title' => 'Sweep', 'starts' => 'later'],
    ]);

    expect($timetable['hours'] ?? [])->toBe(['4am', '5am', '6am', '7am'])
        ->and(array_map(static fn (array $stage): array => [$stage['title'], $stage['from'], $stage['to'], $stage['start'], $stage['width']], $timetable['stages'] ?? []))
        ->toBe([['Sourdough', '4am', '6am', 0, 50], ['Buns', '6.30am', '8am', 63, 38]])
        ->and(array_column($timetable['untimed'] ?? [], 'title'))->toBe(['Sweep']);

    // A step may run past midnight, and a long day names only some of its hours.
    $night = StageTimetable::from([['title' => 'Night', 'starts' => '22:00', 'ends' => '02:00'], ['title' => 'Day', 'starts' => '08:00', 'ends' => '20:00']]);

    expect(count($night['hours'] ?? []))->toBeLessThanOrEqual(6)
        ->and(StageTimetable::from([['title' => 'Sweep']]))->toBeNull();

    $html = platformSection(['type' => 'workflow-rails', 'variant' => 'timetable', 'items' => [['title' => 'Rye', 'summary' => 'Slow heat', 'starts' => '04:00', 'ends' => '05:00'], ['title' => 'Sweep']]]);

    expect($html)->toContain('4am to 5am')->toContain('Slow heat')->toContain('Sweep')->not->toContain('style=');

    // A time that the timetable cannot use is printed as it was typed, and so is one in plain rows.
    $steps = [['title' => 'Rye', 'starts' => '5.30'], ['title' => 'Buns', 'ends' => '08:00'], ['title' => 'Bake', 'starts' => '04:00', 'ends' => '05:00']];

    foreach (['timetable', 'rows'] as $variant) {
        expect(platformSection(['type' => 'workflow-rails', 'variant' => $variant, 'items' => $steps]))
            ->toContain('<p class="dps-rows-time">5.30</p>')
            ->toContain('<p class="dps-rows-time">until 08:00</p>')
            ->toContain($variant === 'rows' ? '04:00 to 05:00' : '4am to 5am');
    }

    app()->setLocale('de');

    expect(StageTimetable::from([['title' => 'Rye', 'starts' => '16:30', 'ends' => '17:00']])['stages'][0]['from'] ?? '')->toBe('16:30 Uhr');
});

it('draws one, two and twelve entries, with long words and without pictures', function (string $type): void {
    foreach ([1, 2, 12] as $number) {
        $html = platformSection(['type' => $type, 'items' => platformEntries($number), 'bars' => platformEntries($number)]);

        expect($html)->toContain(in_array($type, ['proof', 'bar-chart'], true) ? 'Label ' . $number : 'Entry ' . $number);
    }

    $long = str_repeat('Donaudampfschifffahrt', 6);
    $html = platformSection(['type' => $type, 'items' => [['title' => $long, 'value' => $long]], 'bars' => [['label' => $long, 'first' => 4]]]);

    expect($html)->toContain($long)->not->toContain('<img');
})->with(['system-hero', 'workflow-rails', 'agents-automation', 'planning-roadmap', 'changelog-integrations', 'security-proof', 'proof', 'content-listing', 'bar-chart']);

it('leaves out an unsafe address and keeps the words beside it', function (): void {
    $html = platformSection(['type' => 'content-listing', 'items' => [['title' => 'Kept words', 'url' => 'javascript:alert(1)', 'image' => 'javascript:alert(2)']]])
        . platformSection(['type' => 'hero', 'heading' => 'Heading', 'backLabel' => 'Back', 'backUrl' => 'javascript:alert(3)', 'actions' => [['label' => 'Go', 'url' => 'javascript:alert(4)']]])
        . platformSection(['type' => 'footer', 'brand' => 'Shop', 'contactLinks' => [['label' => 'Ring us', 'url' => 'javascript:alert(5)']]]);

    expect($html)->toContain('Kept words')->toContain('Ring us')->not->toContain('javascript:');
});

it('escapes what an owner typed', function (): void {
    $html = UnfilledThemeSections::for(dirname(__DIR__, 2))->render('sections.bar-chart', ['heading' => '<b>x</b>', 'time' => '<i>', 'firstName' => '<u>', 'bars' => [['label' => '<script>', 'first' => 3]]]);

    expect($html)->not->toContain('<b>')->not->toContain('<i>')->not->toContain('<u>')->not->toContain('<script>');
});

it('links the phone number, the address and the small print of a footer', function (): void {
    $html = platformSection(['type' => 'footer', 'brand' => 'Shop', 'contactLinks' => [['label' => '01632 960 340', 'url' => 'tel:01632960340']], 'legalLinks' => [['label' => 'Privacy', 'url' => '/privacy']], 'columns' => [['heading' => 'Help', 'links' => ['Only words', ['title' => 'Contact', 'href' => '/contact']]]]]);

    expect($html)->toContain('href="tel:01632960340"')->toContain('href="/privacy"')->toContain('Only words')->toContain('href="/contact"');
});
