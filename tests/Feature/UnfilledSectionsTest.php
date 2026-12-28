<?php

declare(strict_types=1);

use Capell\Tests\Support\UnfilledThemeSections;
use Dom\HTMLDocument;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

/*
 * A section an owner places but does not fill must not publish invented
 * product claims, integrations, versions or links into the demo pages.
 * Content sections render nothing until they carry the owner's own content;
 * chrome sections render only the parts the owner supplied.
 */
beforeEach(function (): void {
    View::addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/views');
});

/**
 * @param  array<string, mixed>  $section
 */
function platformSectionHtml(string $view, array $section): string
{
    /** @var view-string $viewName */
    $viewName = sprintf('capell-theme-platform::sections.%s', $view);

    return view($viewName, ['section' => $section])->render();
}

it('renders hero buttons only for actions with a safe URL', function (): void {
    $html = platformSectionHtml('hero', [
        'heading' => 'Owner headline',
        'actions' => [
            ['label' => 'Has a link', 'url' => '/start'],
            ['label' => 'No link'],
            ['label' => 'Unsafe link', 'url' => 'javascript:alert(1)'],
        ],
    ]);

    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);
    $buttons = $document->querySelectorAll('.dps-actions a');

    expect($buttons)->toHaveCount(1)
        ->and($buttons->item(0)?->getAttribute('href'))->toBe('/start');
});

it('keeps flat primary and secondary hero actions, but only with a URL', function (): void {
    $document = HTMLDocument::createFromString(platformSectionHtml('hero', [
        'heading' => 'Owner headline',
        'primary_label' => 'Start',
        'primary_url' => '/start',
        'secondary_label' => 'No link',
    ]), LIBXML_NOERROR);
    $buttons = $document->querySelectorAll('.dps-actions a');

    expect($buttons)->toHaveCount(1)
        ->and($buttons->item(0)?->getAttribute('href'))->toBe('/start');
});

it('omits the hero kicker, summary, actions and caption the owner did not supply', function (): void {
    $document = HTMLDocument::createFromString(platformSectionHtml('hero', ['heading' => 'Owner headline']), LIBXML_NOERROR);

    expect($document->querySelector('h1')?->textContent)->toBe('Owner headline')
        ->and($document->querySelector('.dps-kicker'))->toBeNull()
        ->and($document->querySelector('.dps-lede'))->toBeNull()
        ->and($document->querySelector('.dps-actions'))->toBeNull()
        ->and($document->querySelector('.dps-caption'))->toBeNull();
});

it('draws the stored screen of the product with its finding and a fixed set of states', function (): void {
    $document = HTMLDocument::createFromString(platformSectionHtml('hero', [
        'heading' => 'Owner headline',
        'mediaUrl' => '/storage/hero.jpg',
        'fragment' => [
            'title' => 'Integrations',
            'finding' => 'One integration needs attention.',
            'rows' => [
                ['name' => 'Halyard Billing', 'status' => 'Connected', 'detail' => 'Synced', 'tone' => 'ok'],
                ['name' => 'Tidewater Alerts', 'status' => 'Needs attention', 'detail' => 'Expires soon', 'tone' => 'warn'],
                ['name' => 'Marlowe Export', 'status' => 'Paused', 'detail' => 'Waiting', 'tone' => 'not-a-tone"><script>'],
                ['name' => '', 'status' => 'Nameless row is dropped'],
            ],
        ],
    ]), LIBXML_NOERROR);

    expect($document->querySelector('.dps-panel-finding')?->textContent)->toContain('One integration needs attention.')
        ->and($document->querySelectorAll('.dps-panel-row'))->toHaveCount(3)
        ->and($document->querySelectorAll('.dps-panel-row-warn'))->toHaveCount(1)
        ->and($document->querySelectorAll('.dps-panel-row-plain'))->toHaveCount(1)
        ->and($document->querySelector('.dps-panel script'))->toBeNull()
        // The owner's picture stays beside the screen.
        ->and($document->querySelector('.dps-window-media'))->not->toBeNull();
});

it('draws the picture alone when the screen of the product is empty', function (): void {
    $document = HTMLDocument::createFromString(platformSectionHtml('hero', [
        'heading' => 'Owner headline',
        'mediaUrl' => '/storage/hero.jpg',
        'fragment' => ['title' => '', 'finding' => '', 'rows' => []],
    ]), LIBXML_NOERROR);

    expect($document->querySelector('.dps-panel'))->toBeNull()
        ->and($document->querySelector('.dps-window-media'))->not->toBeNull();
});

it('keeps a roadmap and cta without a safe URL from rendering dead buttons', function (string $view, array $section): void {
    $document = HTMLDocument::createFromString(platformSectionHtml($view, $section), LIBXML_NOERROR);

    expect($document->querySelector('h2'))->not->toBeNull()
        ->and($document->querySelectorAll('a'))->toHaveCount(0);
})->with([
    'roadmap' => ['planning-roadmap', ['heading' => 'Owner roadmap', 'items' => [['title' => 'Now', 'summary' => 'Owner lane']]]],
    'cta' => ['cta', ['heading' => 'Owner call to action', 'label' => 'Talk to us']],
]);

it('puts no label of its own above the owner section', function (string $view, array $section): void {
    $unlabelled = HTMLDocument::createFromString(platformSectionHtml($view, $section), LIBXML_NOERROR);
    $labelled = HTMLDocument::createFromString(platformSectionHtml($view, [...$section, 'kicker' => 'Owner label']), LIBXML_NOERROR);

    expect($unlabelled->querySelector('section'))->not->toBeNull()
        ->and($unlabelled->querySelector('.dps-kicker'))->toBeNull()
        ->and($labelled->querySelector('.dps-kicker')?->textContent)->toContain('Owner label');
})->with([
    'system-hero' => ['system-hero', ['items' => [['title' => 'Owner item']]]],
    'workflow-rails' => ['workflow-rails', ['items' => [['title' => 'Owner item']]]],
    'agents-automation' => ['agents-automation', ['items' => [['title' => 'Owner item']]]],
    'planning-roadmap' => ['planning-roadmap', ['items' => [['title' => 'Owner item']]]],
    'changelog-integrations' => ['changelog-integrations', ['items' => [['title' => 'Owner item']]]],
    'security-proof' => ['security-proof', ['items' => [['title' => 'Owner item']]]],
    'proof' => ['proof', ['items' => [['title' => 'Owner item']]]],
    'newsletter' => ['newsletter', []],
    'cta' => ['cta', ['heading' => 'Owner call to action']],
]);

it('labels the roadmap button and the evidence list only in the owner words', function (): void {
    $roadmap = HTMLDocument::createFromString(platformSectionHtml('planning-roadmap', ['items' => [['title' => 'Now']], 'url' => '/plans']), LIBXML_NOERROR);
    $evidence = HTMLDocument::createFromString(platformSectionHtml('security-proof', ['items' => [['title' => 'Control']], 'badges' => ['Owner badge']]), LIBXML_NOERROR);

    expect($roadmap->querySelectorAll('a'))->toHaveCount(0)
        ->and($evidence->querySelector('.dps-badge-row')?->hasAttribute('aria-label'))->toBeFalse();
});

it('prints no invented automation notes on owner items', function (): void {
    $document = HTMLDocument::createFromString(platformSectionHtml('agents-automation', [
        'heading' => 'Owner automation',
        'items' => [['title' => 'Owner agent', 'summary' => 'Owner summary']],
    ]), LIBXML_NOERROR);

    expect($document->querySelectorAll('.dps-card .dps-meta'))->toHaveCount(0);
});

it('prints no invented review badges on owner security items', function (): void {
    $document = HTMLDocument::createFromString(platformSectionHtml('security-proof', [
        'heading' => 'Owner security',
        'items' => [['title' => 'Owner control', 'summary' => 'Owner summary']],
    ]), LIBXML_NOERROR);

    expect($document->querySelector('.dps-badge-row'))->toBeNull()
        ->and($document->querySelectorAll('.dps-rows-row'))->toHaveCount(1);
});

it('renders navigation without invented links, brand or demo-page targets', function (): void {
    $html = platformSectionHtml('navigation', []);
    $document = HTMLDocument::createFromString($html, LIBXML_NOERROR);

    expect($document->querySelectorAll('.dps-navbar-links a'))->toHaveCount(0)
        ->and($document->querySelector('.dps-navbar-wordmark'))->toBeNull()
        ->and($document->querySelectorAll('.dps-navbar-actions a'))->toHaveCount(0)
        ->and($html)->not->toContain('/theme-platform');
});

it('links the navigation brand to the site root unless the owner sets a home URL', function (): void {
    $document = HTMLDocument::createFromString(platformSectionHtml('navigation', ['brand' => 'Owner brand', 'ctaLabel' => 'Start']), LIBXML_NOERROR);

    expect($document->querySelector('.dps-navbar-brand')?->getAttribute('href'))->toBe('/')
        ->and($document->querySelector('.dps-navbar-wordmark')?->textContent)->toContain('Owner brand')
        ->and($document->querySelectorAll('.dps-navbar-actions a'))->toHaveCount(0);
});

it('renders footer chrome without invented columns or a base note', function (): void {
    $document = HTMLDocument::createFromString(platformSectionHtml('footer', ['brand' => 'Owner brand']), LIBXML_NOERROR);

    expect($document->querySelectorAll('.dps-footer-grid section'))->toHaveCount(0)
        ->and($document->querySelector('.dps-footer-base'))->toBeNull()
        ->and($document->querySelector('.dps-footer-wordmark')?->textContent)->toContain('Owner brand');
});

it('renders the listing kicker only when the owner supplies one', function (): void {
    $empty = HTMLDocument::createFromString(platformSectionHtml('content-listing', []), LIBXML_NOERROR);
    $kicked = HTMLDocument::createFromString(platformSectionHtml('content-listing', ['kicker' => 'Owner kicker']), LIBXML_NOERROR);

    expect($empty->querySelector('.dps-kicker'))->toBeNull()
        ->and($kicked->querySelector('.dps-kicker')?->textContent)->toContain('Owner kicker');
});

it('renders no empty navigation list when the owner adds no links', function (): void {
    $document = HTMLDocument::createFromString(platformSectionHtml('navigation', ['brand' => 'Owner brand']), LIBXML_NOERROR);

    expect($document->querySelector('.dps-navbar-links'))->toBeNull();
});

it('renders a content listing heading only when the owner supplies one', function (): void {
    $empty = HTMLDocument::createFromString(platformSectionHtml('content-listing', []), LIBXML_NOERROR);
    $headed = HTMLDocument::createFromString(platformSectionHtml('content-listing', ['heading' => 'Owner listing']), LIBXML_NOERROR);

    expect($empty->querySelector('h2'))->toBeNull()
        ->and($headed->querySelector('h2')?->textContent)->toContain('Owner listing');
});

it('renders the footer base note the owner supplies', function (): void {
    $document = HTMLDocument::createFromString(platformSectionHtml('footer', ['note' => 'Owner note']), LIBXML_NOERROR);

    expect($document->querySelector('.dps-footer-base')?->textContent)->toContain('Owner note');
});

it('renders the newsletter form without an invented summary or sending promise', function (): void {
    Route::has('capell-newsletter.subscribe') || Route::post('/newsletter/subscribe', static fn (): string => 'subscribed')->name('capell-newsletter.subscribe');
    Route::getRoutes()->refreshNameLookups();

    $document = HTMLDocument::createFromString(platformSectionHtml('newsletter', []), LIBXML_NOERROR);

    expect($document->querySelector('input[type="email"]'))->not->toBeNull()
        ->and($document->querySelector('.dps-lede'))->toBeNull()
        ->and($document->querySelector('.dps-form-note'))->toBeNull();
});

$unfilled = UnfilledThemeSections::for(dirname(__DIR__, 2));
$sectionsWithoutMarkup = [
    'agents-automation',
    'bar-chart',
    'changelog-integrations',
    'cta',
    'footer',
    'hero',
    'navigation',
    'planning-roadmap',
    'proof',
    'security-proof',
    'system-hero',
    'workflow-rails',
];

it('labels the hero from the kicker field only, never the theme name the demo installer stores', function (string $view): void {
    // Bug caught: the installer stores the theme's own name under `eyebrow`, and the hero printed it above the headline.
    $stored = HTMLDocument::createFromString(platformSectionHtml($view, ['heading' => 'Owner headline', 'eyebrow' => 'Theme name']), LIBXML_NOERROR);
    $labelled = HTMLDocument::createFromString(platformSectionHtml($view, ['heading' => 'Owner headline', 'kicker' => 'Owner label']), LIBXML_NOERROR);

    expect($stored->querySelector('.dps-kicker'))->toBeNull()
        ->and($stored->body?->textContent)->not->toContain('Theme name')
        ->and($labelled->querySelector('.dps-kicker')?->textContent)->toContain('Owner label');
})->with(['hero']);

it('publishes only allowed output when the section is unfilled', function (string $view) use ($unfilled, $sectionsWithoutMarkup): void {
    $unfilled->assertUnfilledOutput($view, $sectionsWithoutMarkup);
})->with($unfilled->views());
