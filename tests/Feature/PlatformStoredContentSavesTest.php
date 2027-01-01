<?php

declare(strict_types=1);

use Capell\Core\Facades\CapellCore;
use Capell\Core\Models\Blueprint;
use Capell\Core\Models\Layout;
use Capell\Core\Models\Page;
use Capell\Core\Models\Site;
use Capell\Core\ThemeStudio\Theme\ThemeRegistry;
use Capell\FoundationTheme\Providers\FoundationThemeServiceProvider;
use Capell\LayoutBuilder\Livewire\Filament\LayoutBuilder;
use Capell\LayoutBuilder\Models\Widget;
use Capell\LayoutBuilder\Testing\WidgetFormRules;
use Capell\Tests\Support\Concerns\CreatesAdminUser;
use Capell\ThemePlatform\Enums\SectionTone;
use Capell\ThemePlatform\Enums\WidgetComponentEnum;
use Capell\ThemePlatform\PlatformThemeServiceProvider;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\View;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

/*
 * A section may hold content that is older than its fields. An owner who changes something else must be able to save
 * it, and nothing that was stored may be lost.
 */

uses(CreatesAdminUser::class);

beforeEach(function (): void {
    CapellCore::forcePackageInstalled(FoundationThemeServiceProvider::$packageName);
    CapellCore::forcePackageInstalled(PlatformThemeServiceProvider::$packageName);
    View::addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/views');
    Lang::addNamespace('capell-theme-platform', dirname(__DIR__, 2) . '/resources/lang');
    $provider = new PlatformThemeServiceProvider(app());
    $provider->register();
    $provider->boot(resolve(ThemeRegistry::class));

    test()->actingAsAdmin();
});

afterEach(function (): void {
    CapellCore::clearPackages();
    resolve(ThemeRegistry::class)->reset();
});

/**
 * Opens a section that holds this content in the panel of the visual editor.
 *
 * @param  array<string, mixed>  $meta
 * @return array{Testable, Widget}
 */
function platformOpenedSection(string $component, array $meta): array
{
    $site = Site::factory()->create();
    $widget = Widget::factory()->create([
        'key' => 'section',
        'blueprint_id' => Blueprint::factory()->create(['type' => 'widget'])->getKey(),
        'meta' => ['component' => $component, ...$meta],
    ]);
    $layout = Layout::factory()->site($site)->create(['containers' => ['main' => ['widgets' => [['widget_key' => 'section', 'occurrence' => 1]]]]]);
    $page = Page::factory()->create(['site_id' => $site->getKey(), 'layout_id' => $layout->getKey()]);
    $editor = Livewire::test(LayoutBuilder::class, ['layoutId' => $layout->getKey(), 'siteId' => $site->getKey(), 'pageId' => $page->getKey(), 'pageClass' => Page::class])
        ->call('openInspectorWidget', 'main', 0);

    return [$editor, $widget];
}

/** Whether every stored value is still in what was saved; a form may add empty fields, and give rows new keys. */
function platformStillHolds(mixed $saved, mixed $stored): bool
{
    if (! is_array($stored)) {
        return $saved === $stored;
    }

    $saved = is_array($saved) ? (array_is_list($stored) ? array_values($saved) : $saved) : [];

    return array_all($stored, fn ($value, $key): bool => array_key_exists($key, $saved) && platformStillHolds($saved[$key], $value));
}

/** @return array<string, array{array<string, mixed>&array{type: string}}> */
function platformStoredSections(): array
{
    /** @var array<string, array<string, mixed>&array{type: string}> $stored */
    $stored = json_decode((string) file_get_contents(__DIR__ . '/../Fixtures/sections-made-before.json'), true, flags: JSON_THROW_ON_ERROR);

    return array_map(static fn (array $section): array => [$section], $stored);
}

it('saves a section made before the redesign, and keeps every stored value', function (array $section): void {
    $component = 'capell.widget.platform.' . $section['type'];
    $section['keptByNobody'] = 'an older key';

    expect(WidgetComponentEnum::tryFrom($component))->not->toBeNull();

    [$editor, $widget] = platformOpenedSection($component, $section);
    $editor->call('saveInspectorWidget')->assertHasNoErrors();

    expect(platformStillHolds($widget->refresh()->meta, $section))->toBeTrue('Lost something: ' . json_encode($widget->meta));
})->with(platformStoredSections());

it('shows the words of an older key in its field, and an emptied field stays empty', function (): void {
    [$editor, $widget] = platformOpenedSection(WidgetComponentEnum::Hero->value, ['title' => 'Older title', 'description' => 'Older words', 'primary_label' => 'Older button', 'primary_url' => '/older']);

    $editor->assertSet('inspectorWidgetData.meta.heading', 'Older title')
        ->assertSet('inspectorWidgetData.meta.summary', 'Older words')
        ->set('inspectorWidgetData.meta.summary', '')
        ->set('inspectorWidgetData.meta.actions', [])
        ->call('saveInspectorWidget')
        ->assertHasNoErrors();

    $html = html_entity_decode(view('capell-theme-platform::sections.hero', ['section' => $widget->refresh()->meta])->render());

    expect($html)->toContain('Older title')->not->toContain('Older words')->not->toContain('Older button');
});

it('refuses an unsafe address that the owner types, and keeps the one that was stored', function (): void {
    [$editor, $widget] = platformOpenedSection(WidgetComponentEnum::Hero->value, ['heading' => 'Heading', 'actions' => [['label' => 'Try it', 'url' => '/try']]]);
    $rows = $editor->get('inspectorWidgetData.meta.actions');

    $editor->set('inspectorWidgetData.meta.actions.' . array_key_first(is_array($rows) ? $rows : []) . '.url', 'javascript:alert(1)')
        ->call('saveInspectorWidget')
        ->assertHasErrors();

    expect(json_encode($widget->refresh()->meta, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES))->not->toContain('javascript:')->toContain('/try');
});

it('saves the time, the background and the numbers of a bar chart', function (): void {
    [$editor, $widget] = platformOpenedSection(WidgetComponentEnum::BarChart->value, ['heading' => 'Left over', 'bars' => [['label' => 'Mon', 'first' => 30, 'second' => 4]]]);
    $row = static fn (): string => 'inspectorWidgetData.meta.bars.' . array_key_first((array) $editor->get('inspectorWidgetData.meta.bars'));

    // The numbers stand beside the page, the look in the full-screen form.
    $editor->set($row() . '.first', '44.5')
        ->call('editInspectorWidgetFullScreen')
        ->set('mountedActions.0.data.meta.time', '2pm')
        ->set('mountedActions.0.data.meta.tone', SectionTone::Lamp->value)
        ->callMountedAction()
        ->assertHasNoActionErrors();

    $html = view('capell-theme-platform::sections.bar-chart', ['section' => $widget->refresh()->meta])->render();

    expect($html)->toContain('dps-tone-lamp')->toContain('2pm')->toContain('44.5');

    $editor->set($row() . '.first', 'many')->call('saveInspectorWidget')->assertHasErrors();
});

it('shows at most six fields of a section at first, and no name twice', function (WidgetComponentEnum $component): void {
    // Bug caught: the hero's panel was 2,400 pixels long, with two groups named Look and two named Picture.
    expect(WidgetFormRules::broken(platformOpenedSection($component->value, ['heading' => 'Heading'])[0]->instance()))->toBe([]);
})->with(WidgetComponentEnum::cases());

it('says in the panel of a hero what is chosen, and how much its product screen holds', function (): void {
    // Bug caught: seventeen fields at once for a heading, a line, two buttons and a picture.
    [$editor] = platformOpenedSection(WidgetComponentEnum::Hero->value, ['heading' => 'Heading', 'variant' => 'photograph', 'backLabel' => 'To the start', 'fragment' => ['rows' => [['name' => 'Rye'], ['name' => 'Spelt']]]]);
    $line = static fn (string $words): string => 'title="' . e($words) . '"';

    // Its style is changed in the full-screen form, and the panel names what is chosen there.
    expect($editor->html())
        ->toContain(e(__('capell-theme-platform::widget_form.style') . ': ' . __('capell-theme-platform::widget_form.style_photograph')))
        ->toContain($line('To the start'))
        ->toContain($line('2 rows'));
});
