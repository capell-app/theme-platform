<?php

declare(strict_types=1);

use Capell\Core\Models\Layout;
use Capell\Core\Models\Site;
use Capell\Core\Models\Theme;
use Capell\Frontend\Contracts\FrontendContextReader;
use Capell\Frontend\Facades\Frontend;
use Capell\Frontend\Support\State\FrontendState;
use Illuminate\Support\Facades\View;

beforeEach(function (): void {
    View::addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/views');
});

it('leaves the navigation of a header container the editor hid out of the header', function (bool $hidden): void {
    $theme = Theme::factory()->defaultMeta()->create();
    $site = Site::factory()->theme($theme)->withTranslations()->create();
    $layout = Layout::factory()->site($site)->make(['containers' => [
        'header' => [
            'meta' => [
                ...($hidden ? ['hidden' => true] : []),
                'navigation' => ['items' => [['label' => 'Owner pricing link', 'url' => '/pricing']]],
            ],
            'widgets' => [],
        ],
    ]]);

    Frontend::clearResolvedInstance(FrontendContextReader::class);
    app()->instance(FrontendContextReader::class, (new FrontendState)->withSite($site)->withLayout($layout)->withTheme($theme));

    $html = view('capell-theme-platform::header.index')->render();

    // The shown row proves the link renders from the container, so its absence means the hide worked.
    expect(str_contains($html, 'Owner pricing link'))->toBe(! $hidden);
})->with(['shown container' => false, 'hidden container' => true]);
