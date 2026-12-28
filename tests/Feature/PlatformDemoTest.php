<?php

declare(strict_types=1);

use Capell\FoundationTheme\Support\Demo\ThemeDemoPageDefinition;
use Capell\LayoutBuilder\Filament\Components\Forms\Widget\WidgetPicture;
use Capell\ThemePlatform\Enums\WidgetComponentEnum;
use Capell\ThemePlatform\Filament\Extenders\PlatformWidgetContentExtender;
use Capell\ThemePlatform\Support\Demo\PlatformDemoContent;
use Capell\ThemePlatform\Support\SectionContent;
use Filament\Forms\Components\Field;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Support\Arr;

/** @return array<string, ThemeDemoPageDefinition> */
function platformDemoPages(): array
{
    return collect((new PlatformDemoContent)->definitions('platform', 'Platform', 'https://example.test'))->keyBy('surface')->all();
}

/**
 * The keys of a language file, with a dot between the levels.
 *
 * @return list<array-key>
 */
function platformWords(string $language, string $file): array
{
    return array_keys(Arr::dot((array) require dirname(__DIR__, 2) . sprintf('/resources/lang/%s/%s', $language, $file)));
}

it('links the demo only to pages that it installs', function (): void {
    $pages = platformDemoPages();
    $addresses = array_map(static fn (ThemeDemoPageDefinition $page): string => '/' . $page->slug, array_values($pages));

    foreach ($pages as $page) {
        $words = json_encode([$page->widgets, $page->content, $page->containers], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        preg_match_all('~"(?:url|homeUrl|ctaUrl|backUrl)":"(/[^"#]*)|href=\\\\?"(/[^"#\\\\]*)~', $words, $links);

        expect(array_values(array_diff(array_filter([...$links[1], ...$links[2]]), $addresses)))->toBe([]);
    }
});

it('tells the home page as one day, with a customer before the middle and no two shapes alike side by side', function (): void {
    $sections = (new PlatformDemoContent)->sectionCopy('homepage');
    $shapes = array_map(static fn (array $section): string => implode('/', [SectionContent::words($section, 'type'), SectionContent::words($section, 'variant')]), $sections);

    expect(array_values(array_filter(array_column($sections, 'time'))))->toBe(['5.30', '7.30', '2pm', '8pm'])
        ->and(array_search('proof/quote', $shapes, true))->toBeLessThan(count($shapes) / 2)
        ->and(count(array_unique($shapes)))->toBeGreaterThanOrEqual(5);

    foreach (array_slice($shapes, 1) as $index => $shape) {
        expect($shape)->not->toBe($shapes[$index]);
    }
});

it('gives every story a date, a writer, a picture and a full text', function (): void {
    foreach (['detail', 'story-rain', 'story-oven'] as $surface) {
        $page = platformDemoPages()[$surface];

        expect(str_word_count(strip_tags($page->content)))->toBeGreaterThan(100)
            ->and($page->content)->not->toContain('<h1')
            ->and(data_get((new PlatformDemoContent)->sectionCopy($surface), '0.kicker'))->toMatch('/\d{4}, by /');
    }
});

it('claims no results that a customer had', function (): void {
    $quotes = array_filter((new PlatformDemoContent)->sectionCopy('homepage'), static fn (array $section): bool => ($section['variant'] ?? null) === 'quote');
    $stories = implode(' ', array_map(static fn (ThemeDemoPageDefinition $page): string => $page->content, platformDemoPages()));

    expect($quotes)->toHaveCount(1)
        ->and(json_encode(array_column($quotes, 'items'), JSON_THROW_ON_ERROR))->not->toMatch('/\d|\b(?:two|three|four|five|six|ten|twenty|thirty|forty|fifty|hundred|half|twice|per cent)\b/i')
        ->and($stories)->not->toMatch('/\b(?:before|after [a-z]+ (?:days|weeks|months)):|year of sales|shops that use/i');
});

it('says every word of the theme in German too', function (): void {
    foreach (['generic.php', 'sections.php', 'widget_form.php', 'widget_picker.php'] as $file) {
        expect(platformWords('de', $file))->toBe(platformWords('en', $file));
    }
});

it('has a field for every key that the demo stores in a section', function (): void {
    foreach (array_keys(platformDemoPages()) as $surface) {
        foreach ((new PlatformDemoContent)->sectionCopy($surface) as $section) {
            $component = WidgetComponentEnum::tryFrom('capell.widget.platform.' . SectionContent::words($section, 'type'));

            if ($component === null) {
                continue;
            }

            $fields = platformFieldKeys((new PlatformWidgetContentExtender)->contentComponents(Schema::make(), $component->value));

            expect(array_values(array_diff(array_keys($section), ['type', 'eyebrow'], $fields)))->toBe([]);
        }
    }
});

/**
 * The key of every field, also of those in a closed group.
 *
 * @return list<string>
 */
function platformFieldKeys(mixed $components): array
{
    $keys = [];

    foreach (is_array($components) ? $components : [] as $component) {
        if ($component instanceof Field) {
            $keys[] = explode('.', $component->getName())[1] ?? '';
        } elseif ($component instanceof WidgetPicture) {
            $keys = [...$keys, ...platformFieldKeys($component->allComponents())];
        } elseif ($component instanceof Component) {
            $keys = [...$keys, ...platformFieldKeys($component->getDefaultChildComponents())];
        }
    }

    return $keys;
}
