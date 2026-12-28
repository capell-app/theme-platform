<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Support\Demo;

use Capell\Core\Enums\LayoutEnum;
use Capell\Core\Enums\PageTypeEnum;
use Capell\Core\Facades\CapellCore;
use Capell\FoundationTheme\Actions\BuildThemeDemoFormSectionAction;
use Capell\FoundationTheme\Contracts\ProvidesThemeDemoContent;
use Capell\FoundationTheme\Enums\FoundationSectionWidgetComponentEnum;
use Capell\FoundationTheme\Support\Demo\SelfHostedDemoMedia;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageDefinition;
use Capell\ThemePlatform\Enums\WidgetComponentEnum;
use Capell\ThemePlatform\Support\SectionContent;
use Override;

/**
 * The website of "Loafwright", an invented planning tool for small bakeries.
 *
 * Its home page is one working day: it opens in the dark at 3.40am, and the background of each section follows the
 * hours until the shop has closed. Every section is a widget of this theme with its words stored in it, except the
 * contact form, which is Foundation's. The header and the footer are stored with the layout of each page.
 */
final class PlatformDemoContent implements ProvidesThemeDemoContent
{
    private const string BRAND = 'Loafwright';

    private const string HOME_URL = '/theme-platform';

    private const string STORIES_URL = '/theme-platform-directory';

    private const string PRICES_URL = '/theme-platform-cta';

    private const string CONTACT_URL = '/theme-platform-contact';

    private const string PHONE = '01632 960 340';

    private const string EMAIL = 'hello@loafwright.example';

    /** @return array<int, ThemeDemoPageDefinition> */
    #[Override]
    public function definitions(string $themeKey, string $themeName, string $baseUrl): array
    {
        return [
            $this->page('homepage', 'Home', self::BRAND . ', production planning for small bakeries', 'Orders, sales and the weather become one bake list, on the kitchen wall before the first shift.', type: PageTypeEnum::Home, layout: LayoutEnum::Home),
            $this->page('directory', 'Stories', 'Stories from the night shift', 'How bakeries plan, count and sleep a little longer.', layout: LayoutEnum::Results),
            ...array_map(fn (array $story): ThemeDemoPageDefinition => $this->page($story['surface'], $story['title'], $story['title'], $story['summary'], $story['text'], $story['picture']), PlatformDemoStories::all()),
            $this->page('contact', 'Contact', 'Try it in your kitchen', 'Tell us about your bakery, or ring us from 3am.', layout: LayoutEnum::System),
            $this->page('empty', 'No results', 'No story has those words', 'Try one plain word, such as rye or rain, or open the full list.'),
            $this->page('not-found', 'Page not found', 'Nothing on this shelf', 'The page has moved, or the address was typed wrong.', type: PageTypeEnum::NotFound, layout: LayoutEnum::System),
            $this->page('cta', 'Prices', 'One price for each shop', 'What Loafwright costs, and what is in it.'),
        ];
    }

    /**
     * The sections of a page in reading order. Each one is stored as a widget of its own.
     *
     * @return list<array<string, mixed>>
     */
    public function sectionCopy(string $surface): array
    {
        foreach (PlatformDemoStories::all() as $story) {
            if ($story['surface'] === $surface) {
                return $this->story($story);
            }
        }

        return match ($surface) {
            'homepage' => $this->day(),
            'directory' => [
                [
                    'type' => 'hero',
                    'heading' => 'Stories from the night shift',
                    'summary' => 'How bakeries plan, count and sleep a little longer.',
                    'backLabel' => 'Home',
                    'backUrl' => self::HOME_URL,
                ],
                $this->stories(),
                $this->price(),
            ],
            'contact' => [
                [
                    'type' => 'hero',
                    'heading' => 'Try it in your kitchen',
                    'summary' => 'Tell us how you bake. We set up your oven and your recipes with you, on the phone or on the form below.',
                    'actions' => [['label' => 'Ring ' . self::PHONE, 'url' => 'tel:01632960340', 'style' => 'primary']],
                    'backLabel' => 'Home',
                    'backUrl' => self::HOME_URL,
                ],
                $this->form(),
                [
                    'type' => 'system-hero',
                    'tone' => 'day',
                    'heading' => 'What happens next',
                    'summary' => 'We ring you on a weekday between 1pm and 4pm, when the ovens are off.',
                    'image' => self::picture('counter'),
                    'imageAlt' => 'Croissants and pastries on a marble counter',
                    'items' => [
                        ['title' => 'Day 1', 'summary' => 'You tell us your oven, your recipes and your usual week.'],
                        ['title' => 'Day 2', 'summary' => 'Your first bake list is on the tablet at 3am.'],
                        ['title' => 'Day 30', 'summary' => 'You decide. If you stop, your numbers are yours to take along.'],
                    ],
                ],
            ],
            'empty' => [
                [
                    'type' => 'hero',
                    'heading' => 'No story has those words',
                    'summary' => 'Try one plain word, such as rye or rain, or open the full list.',
                    'actions' => [
                        ['label' => 'See every story', 'url' => self::STORIES_URL, 'style' => 'primary'],
                        ['label' => 'Ask us', 'url' => self::CONTACT_URL, 'style' => 'secondary'],
                    ],
                ],
                [...$this->stories(), 'heading' => 'The newest stories'],
            ],
            'not-found' => [
                [
                    'type' => 'hero',
                    'variant' => 'photograph',
                    'heading' => 'Nothing on this shelf',
                    'summary' => 'The page has moved, or the address was typed wrong.',
                    'actions' => [
                        ['label' => 'Back to the start', 'url' => self::HOME_URL, 'style' => 'primary'],
                        ['label' => 'Read the stories', 'url' => self::STORIES_URL, 'style' => 'secondary'],
                    ],
                    'mediaUrl' => self::picture('shelf'),
                    'mediaAlt' => 'Loaves of bread on dark wooden shelves',
                    'caption' => '',
                ],
            ],
            'cta' => [
                [
                    'type' => 'hero',
                    'heading' => 'One price for each shop',
                    'summary' => 'No charge per person, no charge per loaf. The first 30 days cost nothing.',
                    'backLabel' => 'Home',
                    'backUrl' => self::HOME_URL,
                ],
                $this->price(),
                [
                    'type' => 'agents-automation',
                    'heading' => 'Everything is in it',
                    'items' => [
                        ['title' => 'The bake list', 'summary' => 'A new list every night at 3am, on the wall, the tablet and your phone.', 'meta' => 'For each shop'],
                        ['title' => 'The oven plan', 'summary' => 'Up to three ovens, with the order that fits your doughs.', 'meta' => 'Changes when a dough is slow'],
                        ['title' => 'Your till', 'summary' => 'Sales arrive every five minutes. Without a till you type four numbers a day.', 'meta' => 'No new till needed'],
                        ['title' => 'Someone on the phone', 'summary' => 'We answer from 3am, because that is when you need us.', 'meta' => self::PHONE],
                    ],
                ],
                [
                    'type' => 'security-proof',
                    'tone' => 'night',
                    'heading' => 'Your numbers stay yours',
                    'summary' => 'What we keep, and what happens to it when you go.',
                    'items' => [
                        ['title' => 'What we store', 'summary' => 'Your recipes, your sales and your counts. No names of your customers.'],
                        ['title' => 'Who sees it', 'summary' => 'You, and the people you add. We look only when you ask for help.'],
                        ['title' => 'When you stop', 'summary' => 'You download everything as a spreadsheet. We delete our copy after 30 days.'],
                    ],
                ],
                [
                    'type' => 'cta',
                    'tone' => 'rose',
                    'heading' => 'Still guessing baguettes?',
                    'summary' => 'Tell us about your bakery. We ring you when the ovens are off.',
                    'actions' => [['label' => 'Try it for 30 days', 'url' => self::CONTACT_URL, 'style' => 'primary']],
                ],
            ],
            default => [],
        };
    }

    private static function picture(string $group): ?string
    {
        return SelfHostedDemoMedia::poolUrl('bakery', $group, 1);
    }

    /**
     * The home page, from the dark kitchen to the closed shop.
     *
     * @return list<array<string, mixed>>
     */
    private function day(): array
    {
        return [
            [
                'type' => 'hero',
                'variant' => 'photograph',
                'heading' => 'By 3.40am you know what to bake',
                'summary' => 'Loafwright turns orders, sales and the weather into one bake list for small bakeries. It is on the kitchen wall before the first shift.',
                'actions' => [
                    ['label' => 'Try it for 30 days', 'url' => self::CONTACT_URL, 'style' => 'primary'],
                    ['label' => 'Read how others bake', 'url' => self::STORIES_URL, 'style' => 'secondary'],
                ],
                'mediaUrl' => SelfHostedDemoMedia::firstScreenUrl('platform'),
                'mediaAlt' => 'Baskets of bread on a bakery shelf under a single lamp',
                'caption' => '',
                'fragment' => [
                    'title' => "Thursday's bake",
                    'time' => '3.40am',
                    'finding' => 'Rain until noon: 12 fewer baguettes than last Thursday',
                    'rows' => [
                        ['name' => 'White sourdough', 'status' => '64', 'tone' => 'done'],
                        ['name' => 'Seeded rye', 'status' => '28', 'tone' => 'done'],
                        ['name' => 'Baguette', 'status' => '90', 'tone' => 'open'],
                        ['name' => 'Cheese scone', 'status' => '48', 'tone' => 'open'],
                        ['name' => 'Cinnamon bun', 'status' => '72', 'tone' => 'open'],
                    ],
                ],
            ],
            [
                'type' => 'workflow-rails',
                'variant' => 'timetable',
                'tone' => 'dusk',
                'time' => '5.30',
                'heading' => 'One oven, four doughs, no clashes',
                'summary' => 'Give Loafwright your oven and your recipes once. It works out the order, and moves everything along when a dough is slow to rise.',
                'items' => [
                    ['title' => 'Sourdough', 'starts' => '04:00', 'ends' => '05:20'],
                    ['title' => 'Rye', 'starts' => '05:20', 'ends' => '06:10'],
                    ['title' => 'Baguettes', 'starts' => '06:20', 'ends' => '07:00'],
                    ['title' => 'Buns', 'starts' => '07:00', 'ends' => '07:50'],
                ],
            ],
            [
                'type' => 'proof',
                'variant' => 'quote',
                'tone' => 'rose',
                'items' => [
                    ['value' => 'I used to lie awake guessing baguettes. Now the list is on the wall when I come in, and I sleep.', 'label' => 'Agnes Mbeki, Fennel Row bakery, Hexham'],
                ],
            ],
            [
                'type' => 'system-hero',
                'variant' => 'wide',
                'tone' => 'sunrise',
                'time' => '7.30',
                'heading' => 'The shop opens and the count starts',
                'summary' => 'Your till tells Loafwright what sells. When buns run low, the kitchen sees it before the queue does.',
                'image' => self::picture('day'),
                'imageAlt' => 'Bakery counter piled with loaves as the shop opens',
                'fragment' => [
                    'rows' => [
                        ['name' => 'White sourdough', 'status' => '31 left'],
                        ['name' => 'Baguette', 'status' => '44 left'],
                        ['name' => 'Cinnamon bun', 'status' => '6 left', 'tone' => 'error'],
                    ],
                ],
            ],
            [
                'type' => 'bar-chart',
                'tone' => 'morning',
                'time' => '2pm',
                'heading' => "What was left over sets tomorrow's list",
                'summary' => "Count the shelf once, at closing. Tomorrow's numbers change on their own.",
                'firstName' => 'Sold',
                'secondName' => 'Left over',
                'bars' => [
                    ['label' => 'Mon', 'first' => 250, 'second' => 92],
                    ['label' => 'Tue', 'first' => 262, 'second' => 74],
                    ['label' => 'Wed', 'first' => 270, 'second' => 52],
                    ['label' => 'Thu', 'first' => 282, 'second' => 36],
                    ['label' => 'Fri', 'first' => 330, 'second' => 22],
                    ['label' => 'Sat', 'first' => 372, 'second' => 14],
                ],
            ],
            [
                'type' => 'system-hero',
                'tone' => 'night',
                'time' => '8pm',
                'heading' => 'The dough rests, and so do you',
                'summary' => 'The list for tomorrow is written while you sleep. Change it from your phone if the school rings about sandwiches.',
                'image' => self::picture('dough'),
                'imageAlt' => 'A hand lifts wet dough out of a glass bowl',
            ],
            $this->price(),
        ];
    }

    /** @return array<string, mixed> */
    private function price(): array
    {
        return [
            'type' => 'cta',
            'price' => '£38',
            'heading' => 'a month for each shop, everything included',
            'summary' => 'No charge per person. Stop whenever you like. The first 30 days cost nothing.',
            'actions' => [['label' => 'Try it for 30 days', 'url' => self::CONTACT_URL, 'style' => 'primary']],
        ];
    }

    /** @return array<string, mixed> */
    private function stories(?string $except = null): array
    {
        $stories = array_values(array_filter(PlatformDemoStories::all(), static fn (array $story): bool => $story['surface'] !== $except));

        return [
            'type' => 'content-listing',
            'tone' => 'day',
            'items' => array_map(static fn (array $story): array => [
                'title' => $story['title'],
                'summary' => $story['summary'],
                'meta' => $story['date'],
                'url' => self::HOME_URL . '-' . $story['surface'],
                'image' => self::picture($story['picture']),
                'imageAlt' => $story['alt'],
            ], $stories),
        ];
    }

    /**
     * @param  array{surface: string, title: string, summary: string, date: string, author: string, picture: string, alt: string, text: string}  $story
     * @return list<array<string, mixed>>
     */
    private function story(array $story): array
    {
        return [
            [
                'type' => 'hero',
                'kicker' => $story['date'] . ', by ' . $story['author'],
                'heading' => $story['title'],
                'summary' => $story['summary'],
                'backLabel' => 'All stories',
                'backUrl' => self::STORIES_URL,
            ],
            [...$this->stories($story['surface']), 'heading' => 'Read on'],
            $this->price(),
        ];
    }

    /** @return array<string, mixed> */
    private function form(): array
    {
        $section = [
            ...BuildThemeDemoFormSectionAction::run(
                themeKey: 'platform',
                heading: 'Write to us',
                summary: 'How many shops, which oven, and what you bake most. That is enough to begin.',
                fallbackUrl: 'mailto:' . self::EMAIL,
                fallbackLabel: 'Write to us',
                successMessage: 'Thank you. We ring you on the next weekday between 1pm and 4pm.',
            ),
            'type' => 'contact-split',
            'form_name' => 'Your bakery',
            'form_description' => 'Please fill in every field.',
            'fallback_message' => 'Write to ' . self::EMAIL . ' and we ring you back.',
            'address_lines' => [self::BRAND, 'The Old Granary, Mill Wharf', 'Hexham', self::PHONE],
        ];

        $fields = $section['fields'];

        foreach (SectionContent::rows($section, 'fields') as $position => $field) {
            if (SectionContent::words($field, 'name') === 'enquiry_type') {
                data_set($fields, $position . '.label', 'How many shops?');
                data_set($fields, $position . '.options', ['one' => 'One', 'few' => 'Two to five', 'many' => 'More than five']);
            }
        }

        $section['fields'] = $fields;

        if (! CapellCore::isPackageAvailable('capell-app/form-builder')) {
            unset($section['form_handle']);
        }

        return $section;
    }

    private function page(string $surface, string $name, string $title, string $summary, string $content = '', string $picture = 'day', PageTypeEnum $type = PageTypeEnum::Default, LayoutEnum $layout = LayoutEnum::Default): ThemeDemoPageDefinition
    {
        return new ThemeDemoPageDefinition(
            surface: $surface,
            name: self::BRAND . ' ' . $name,
            title: $title,
            slug: ltrim(self::HOME_URL, '/') . match ($surface) {
                'homepage' => '',
                'not-found' => '-404',
                default => '-' . $surface,
            },
            content: $content,
            renderData: [
                'summary' => $summary,
                'page_image' => 'bakery/' . $picture . '-1',
                'navigation' => $this->navigation(),
                'footer' => $this->footer(),
                'sections' => $this->sectionCopy($surface),
            ],
            type: $type,
            layout: $layout,
            containers: $this->containers($surface),
            widgets: $this->widgets($surface),
        );
    }

    /** @return array<string, array<string, mixed>> */
    private function containers(string $surface): array
    {
        $widgets = array_map(static fn (array $section): array => ['widget_key' => $section['key'], 'occurrence' => 1], $this->sections($surface));

        // Every page opens with a section that carries its only main heading, so the text follows without one. Core puts
        // words of its own on an error page without any, and the opening has said it already.
        if ($surface !== 'not-found') {
            array_splice($widgets, 1, 0, [['widget_key' => 'page-content', 'occurrence' => 1, 'meta' => ['page_content' => ['content']]]]);
        }

        return [
            'header' => ['meta' => ['navigation' => $this->navigation()], 'widgets' => []],
            'main' => ['meta' => ['html_class' => 'dps-shell'], 'widgets' => $widgets],
            'footer' => ['meta' => ['footer' => $this->footer()], 'widgets' => []],
        ];
    }

    /** @return list<array{method: string, args?: array<array-key, mixed>}> */
    private function widgets(string $surface): array
    {
        return [
            ['method' => 'pageContentWidget'],
            ...array_map(static fn (array $section): array => [
                'method' => 'bespokeContentWidget',
                'args' => [$section['key'], $section['name'], $section['component'], $section['meta']],
            ], $this->sections($surface)),
        ];
    }

    /** @return list<array{key: string, name: string, component: string, meta: array<string, mixed>}> */
    private function sections(string $surface): array
    {
        $sections = [];
        $times = [];

        foreach ($this->sectionCopy($surface) as $section) {
            $type = is_string($section['type']) ? $section['type'] : '';
            $times[$type] = ($times[$type] ?? 0) + 1;
            $component = $type === 'contact-split'
                ? FoundationSectionWidgetComponentEnum::ContactSplit->value
                : WidgetComponentEnum::from('capell.widget.platform.' . $type)->value;

            $sections[] = [
                'key' => sprintf('platform-%s-%s-%d', $type, $surface, $times[$type]),
                'name' => sprintf('Platform %s (%s)', ucwords(str_replace('-', ' ', $type)), $surface),
                'component' => $component,
                'meta' => $section,
            ];
        }

        return $sections;
    }

    /** @return array<string, mixed> */
    private function navigation(): array
    {
        return [
            'brand' => self::BRAND,
            'homeUrl' => self::HOME_URL,
            'items' => [
                ['label' => 'A working day', 'url' => self::HOME_URL . '#workflow-rails'],
                ['label' => 'Prices', 'url' => self::PRICES_URL],
                ['label' => 'Stories', 'url' => self::STORIES_URL],
                ['label' => 'Contact', 'url' => self::CONTACT_URL],
            ],
            'ctaLabel' => 'Try it free',
            'ctaUrl' => self::CONTACT_URL,
        ];
    }

    /** @return array<string, mixed> */
    private function footer(): array
    {
        return [
            'brand' => self::BRAND,
            'summary' => 'Ring us from 3am:',
            'contactLinks' => [
                ['label' => self::PHONE, 'url' => 'tel:01632960340'],
                ['label' => self::EMAIL, 'url' => 'mailto:' . self::EMAIL],
            ],
            'note' => '© ' . now()->year . ' ' . self::BRAND . ' Ltd',
            'legalLinks' => [
                ['label' => 'What we store', 'url' => self::PRICES_URL . '#security-proof'],
            ],
            'items' => [
                [
                    'title' => 'Product',
                    'links' => [
                        ['label' => 'Oven plan', 'url' => self::HOME_URL . '#workflow-rails'],
                        ['label' => 'Shelf count', 'url' => self::HOME_URL . '#bar-chart'],
                        ['label' => 'Prices', 'url' => self::PRICES_URL],
                    ],
                ],
                [
                    'title' => 'Stories',
                    'links' => array_map(static fn (array $story): array => ['label' => $story['title'], 'url' => self::HOME_URL . '-' . $story['surface']], PlatformDemoStories::all()),
                ],
                [
                    'title' => 'Help',
                    'links' => [
                        ['label' => 'Setting up', 'url' => self::CONTACT_URL . '#system-hero'],
                        ['label' => 'Your numbers', 'url' => self::PRICES_URL . '#security-proof'],
                        ['label' => 'Contact', 'url' => self::CONTACT_URL],
                    ],
                ],
            ],
        ];
    }
}
