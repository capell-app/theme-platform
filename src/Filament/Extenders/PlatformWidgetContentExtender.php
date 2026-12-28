<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Filament\Extenders;

use Capell\LayoutBuilder\Contracts\Extenders\WidgetContentExtender;
use Capell\LayoutBuilder\Enums\ActionLinkEnum;
use Capell\LayoutBuilder\Filament\Components\Forms\Widget\WidgetPart;
use Capell\LayoutBuilder\Filament\Components\Forms\Widget\WidgetPicture;
use Capell\LayoutBuilder\Filament\Components\Forms\WidgetFileUpload;
use Capell\ThemePlatform\Enums\SectionTone;
use Capell\ThemePlatform\Enums\WidgetComponentEnum;
use Capell\ThemePlatform\Filament\Support\StoredContent;
use Capell\ThemePlatform\Support\BarChart;
use Capell\ThemePlatform\Support\SectionContent;
use Closure;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Override;

/**
 * What an owner fills in for each of this theme's sections, in the visual editor and on the widget's own screen. What a
 * section says and shows is in sight; how it is drawn, and what few sections use, is in a closed part: {@see WidgetPart}.
 *
 * Every field may stay empty: the section then leaves that part out. Some words may be stored under an older name. The
 * field then shows them, and the older name stays in a hidden field until the owner empties the field, so that nothing
 * is lost and nothing comes back. Every rule is for a value that the owner changes: see {@see StoredContent}.
 */
final class PlatformWidgetContentExtender implements WidgetContentExtender
{
    private const string LINK_PATTERN = '/^(?:\/(?!\/)|#|https?:\/\/|mailto:|tel:)/i';

    /** @return list<Component> */
    #[Override]
    public function contentComponents(Schema $schema, string $component): array
    {
        $widget = WidgetComponentEnum::tryFrom($component);

        return match ($widget) {
            WidgetComponentEnum::Hero => $this->opening(),
            WidgetComponentEnum::SystemHero => $this->pictureRow(),
            WidgetComponentEnum::WorkflowRails => $this->steps(),
            WidgetComponentEnum::AgentsAutomation => [...$this->words(), $this->items([
                ...$this->titleAndText(),
                ...$this->line('meta', 'small_print', 'category'),
                ...$this->line('care_note', 'second_small_print'),
            ]), $this->look(SectionTone::Day)],
            WidgetComponentEnum::PlanningRoadmap => [...$this->words(), $this->items($this->titleAndText()), ...$this->buttons(), $this->look(SectionTone::Morning)],
            WidgetComponentEnum::ChangelogIntegrations => [...$this->words(), ...$this->entries('stories'), $this->look(SectionTone::Day)],
            WidgetComponentEnum::ContentListing => [...$this->words(), ...$this->entries('posts'), $this->look(SectionTone::Day)],
            WidgetComponentEnum::SecurityProof => $this->safeguards(),
            WidgetComponentEnum::Proof => $this->proof(),
            WidgetComponentEnum::BarChart => $this->barChart(),
            WidgetComponentEnum::Newsletter => [
                ...$this->words(),
                ...$this->line('meta.email_label', 'email_label'),
                ...$this->line('meta.button', 'button_words'),
                ...$this->line('meta.note', 'small_print'),
                $this->look(SectionTone::Rose),
            ],
            WidgetComponentEnum::Cta => [
                ...$this->line('meta.price', 'price', limit: 40, hint: 'price_hint'),
                ...$this->words(),
                ...$this->buttons(),
                $this->look(SectionTone::Lamp),
            ],
            null => [],
        };
    }

    /** The rules of a field hold for a value that the owner changes, never for the one that is stored. */
    private static function isChanged(Field $component): bool
    {
        return ! StoredContent::isUnchanged($component);
    }

    /** Fills a list, and gives every row a key of its own, so that it stays the same row wherever it is moved. */
    private static function fill(Repeater $component, mixed $rows): void
    {
        $component->state(is_array($rows) ? array_values($rows) : []);
        $component->hydrateItems();
    }

    /** @return list<Component> */
    private function opening(): array
    {
        return [
            ...$this->words(),
            ...$this->buttons(),
            $this->picture('meta.', 'mediaUrl', 'mediaAlt', ['media_url'], ['media_alt'], [
                // The description of the picture was printed under it before there was a caption.
                TextInput::make('meta.caption')
                    ->label($this->word('caption'))
                    ->maxLength($this->limit(255))
                    ->afterStateHydrated(static function (TextInput $component, mixed $state, Get $get): void {
                        if (blank($state) && ! StoredContent::has($component, 'caption')) {
                            $component->state($get('meta.mediaAlt') ?: $get('meta.media_alt'));
                        }
                    }),
            ]),
            $this->panel(),
            WidgetPart::group($this->word('back'), [
                ...$this->line('meta.backLabel', 'back_label'),
                $this->link('meta.backUrl', 'back_link'),
            ], WidgetPart::belowHomePage()),
            $this->look(SectionTone::Night, $this->choice('meta.variant', 'style', ['window' => 'style_window', 'photograph' => 'style_photograph'])),
        ];
    }

    /** @return list<Component> */
    private function pictureRow(): array
    {
        return [
            ...$this->words(),
            ...$this->buttons(),
            $this->picture('meta.', 'image', 'imageAlt', ['imageUrl']),
            $this->items($this->titleAndText()),
            $this->panel(),
            $this->look(SectionTone::Sunrise, $this->choice('meta.variant', 'style', ['beside' => 'style_beside', 'wide' => 'style_wide'])),
        ];
    }

    /** @return list<Component> */
    private function steps(): array
    {
        return [
            ...$this->words(),
            $this->items([
                ...$this->titleAndText(),
                ...$this->line('starts', 'starts', limit: 8, hint: 'starts_hint'),
                ...$this->line('ends', 'ends', limit: 8),
            ]),
            $this->look(SectionTone::Dusk, $this->choice('meta.variant', 'style', ['rows' => 'style_rows', 'timetable' => 'style_timetable'])),
        ];
    }

    /** @return list<Component> */
    private function safeguards(): array
    {
        return [
            ...$this->words(),
            $this->list('meta.badges', 'badges', 'add_badge', $this->line('title', 'label'), 'title')
                // A badge is stored as plain words.
                ->afterStateHydrated(static function (Repeater $component, mixed $state): void {
                    self::fill($component, array_map(static fn (mixed $badge): mixed => is_array($badge) ? $badge : ['title' => $badge], is_array($state) ? $state : []));
                })
                ->dehydrateStateUsing(static fn (mixed $state): array => array_map(
                    static fn (mixed $badge): mixed => is_array($badge) && array_keys($badge) === ['title'] ? $badge['title'] : $badge,
                    array_values(is_array($state) ? $state : []),
                )),
            ...$this->line('meta.evidence_label', 'badges_label', hint: 'badges_label_hint'),
            $this->items([...$this->titleAndText(), ...$this->line('meta', 'small_print')]),
            $this->look(SectionTone::Night),
        ];
    }

    /** @return list<Component> */
    private function proof(): array
    {
        return [
            ...$this->words(),
            $this->items([
                ...$this->paragraph('value', 'proof_value', 'title'),
                ...$this->paragraph('label', 'proof_label', 'summary'),
            ], 'value'),
            $this->look(SectionTone::Morning, $this->choice('meta.variant', 'style', ['figures' => 'style_figures', 'quote' => 'style_quote'])),
        ];
    }

    /** @return list<Component> */
    private function barChart(): array
    {
        $number = fn (string $path, string $word): TextInput => TextInput::make($path)->label($this->word($word))->numeric()->minValue(0);

        return [
            ...$this->words(),
            ...$this->line('meta.firstName', 'first_name', hint: 'first_name_hint'),
            ...$this->line('meta.secondName', 'second_name', hint: 'second_name_hint'),
            $this->list('meta.bars', 'bars', 'add_bar', [
                ...$this->line('label', 'bar_label', limit: 40, hint: 'bar_label_hint'),
                $number('first', 'first_number'),
                $number('second', 'second_number'),
            ], 'label')->maxItems(static fn (Repeater $component): int => max(BarChart::MOST_BARS, StoredContent::rows($component))),
            $this->look(SectionTone::Morning, Toggle::make('meta.showNumbers')->label($this->word('show_numbers'))),
        ];
    }

    /**
     * What every section says first.
     *
     * @return list<Component>
     */
    private function words(): array
    {
        return [
            ...$this->line('meta.heading', 'heading', 'meta.title'),
            ...$this->paragraph('meta.summary', 'summary', 'meta.description'),
        ];
    }

    /** How a section is drawn: its style, its colours, and the time and the small line above the heading. */
    private function look(SectionTone $usual, Component ...$style): WidgetPart
    {
        return WidgetPart::look(
            ...array_values($style),
            ...[
                Select::make('meta.tone')
                    ->label($this->word('tone'))
                    ->options(array_combine(
                        array_column(SectionTone::cases(), 'value'),
                        array_map(fn (SectionTone $tone): string => $this->word('tone_' . $tone->value), SectionTone::cases()),
                    ))
                    ->in($this->known(array_column(SectionTone::cases(), 'value')))
                    ->placeholder($this->word('tone_' . $usual->value))
                    ->native(false),
                ...$this->line('meta.time', 'time', limit: 20, hint: 'time_hint'),
                ...$this->line('meta.kicker', 'kicker'),
            ],
        );
    }

    /** @return list<Component> */
    private function titleAndText(): array
    {
        return [...$this->line('title', 'title', 'name'), ...$this->paragraph('summary', 'text', 'description')];
    }

    /** @return list<Component> */
    private function entries(string $olderName): array
    {
        return [
            $this->items([
                ...$this->titleAndText(),
                ...$this->line('meta', 'date_or_price'),
                ...$this->line('category', 'category'),
                $this->link('url', 'link', 'href'),
                ...$this->older('url', 'href'),
                $this->picture('', 'image', 'imageAlt', ['imageUrl']),
            ], olderName: $olderName),
            ...$this->older('meta.items', 'meta.' . $olderName),
        ];
    }

    /** A screen of the owner's product, written as text. Every style of the sections that have it draws it. */
    private function panel(): WidgetPart
    {
        return WidgetPart::group($this->word('panel'), [
            ...$this->line('meta.fragment.title', 'panel_title', hint: 'panel_hint'),
            ...$this->line('meta.fragment.time', 'panel_time', limit: 40),
            $this->list('meta.fragment.rows', 'panel_rows', 'add_row', [
                ...$this->line('name', 'row_name', 'title'),
                ...$this->line('status', 'row_status', limit: 80),
                ...$this->line('detail', 'row_detail'),
                $this->choice('tone', 'row_tone', ['plain' => 'row_plain', 'done' => 'row_done', 'open' => 'row_open', 'ok' => 'row_ok', 'warn' => 'row_warn', 'error' => 'row_error']),
            ], 'name'),
            ...$this->paragraph('meta.fragment.finding', 'panel_finding'),
        ]);
    }

    /**
     * The buttons. Older sections hold the words and the address of one or two buttons under names of their own.
     *
     * Layout Builder edits the same list under "Details", where every button must say what it leads to, so a stored
     * button with an address is marked as a link, and what is chosen there is kept here.
     *
     * @return list<Component>
     */
    private function buttons(): array
    {
        $older = ['meta.primary_label', 'meta.primary_url', 'meta.primary.href', 'meta.label', 'meta.url', 'meta.secondary_label', 'meta.secondary_url', 'meta.secondary.href'];

        return [
            $this->list('meta.actions', 'buttons', 'add_button', [
                ...$this->line('label', 'button_words', 'title'),
                $this->link('url', 'link', 'href'),
                ...$this->older('url', 'href'),
                $this->choice('style', 'button_style', ['primary' => 'button_main', 'secondary' => 'button_quiet']),
                Hidden::make('type')->default(ActionLinkEnum::Link->value),
                ...array_map(Hidden::make(...), ['pageable_type', 'pageable_id', 'site_id', 'video_url', 'icon', 'color', 'target']),
            ], 'label')->afterStateHydrated(static function (Repeater $component, mixed $state, Get $get): void {
                $first = ['label' => $get('meta.primary_label') ?: $get('meta.label'), 'url' => $get('meta.primary_url') ?: $get('meta.primary.href') ?: $get('meta.url'), 'style' => 'primary'];
                $second = ['label' => $get('meta.secondary_label'), 'url' => $get('meta.secondary_url') ?: $get('meta.secondary.href'), 'style' => 'secondary'];

                $older = array_filter([$first, $second], static fn (array $button): bool => filled($button['label']) || filled($button['url']));

                self::fill($component, array_map(
                    static fn (mixed $button): mixed => is_array($button) ? [...$button, 'type' => $button['type'] ?? ActionLinkEnum::Link->value] : $button,
                    is_array($state) && $state !== [] ? $state : $older,
                ));
            }),
            ...$this->older('meta.actions', ...$older),
        ];
    }

    /**
     * A picture: one that is uploaded here goes before an address.
     *
     * @param  list<string>  $olderAddresses
     * @param  list<string>  $olderWords
     * @param  list<Component>  $more
     */
    private function picture(string $in, string $address, string $words, array $olderAddresses, array $olderWords = [], array $more = []): WidgetPicture
    {
        $names = static fn (array $keys): array => array_values(array_map(static fn (string $key): string => $in . $key, $keys));

        return WidgetPicture::make(
            WidgetFileUpload::make($in . 'pictureUpload')
                ->label($this->word('picture'))
                ->disk(SectionContent::DISK)
                ->directory('theme-platform')
                ->visibility('public')
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/avif']),
            description: $this->line($in . $words, 'picture_alt', $names($olderWords), hint: 'picture_alt_hint'),
            more: [
                $this->link($in . $address, 'picture_address', ...$names($olderAddresses))->helperText($this->word('picture_address_hint')),
                ...$this->older($in . $address, ...$names($olderAddresses)),
                ...$more,
            ],
            address: $in . $address,
        );
    }

    /**
     * @param  list<string>|string  $older  names that the same words may be stored under
     * @return list<Component>
     */
    private function line(string $path, string $word, array|string $older = [], int $limit = 255, ?string $hint = null): array
    {
        return [
            $this->shows(TextInput::make($path)->label($this->word($word))->maxLength($this->limit($limit)), (array) $older)
                ->helperText($hint === null ? null : $this->word($hint)),
            ...$this->older($path, ...(array) $older),
        ];
    }

    /** @return list<Component> */
    private function paragraph(string $path, string $word, string ...$older): array
    {
        return [
            $this->shows(Textarea::make($path)->label($this->word($word))->rows(3)->maxLength($this->limit(1000)), $older),
            ...$this->older($path, ...$older),
        ];
    }

    /** A page of this site, a full address, a phone number or an email address. */
    private function link(string $path, string $word, string ...$older): TextInput
    {
        return $this->shows(TextInput::make($path), $older)
            ->label($this->word($word))
            ->maxLength($this->limit(2048))
            ->regex(static fn (Field $component): ?string => self::isChanged($component) ? self::LINK_PATTERN : null)
            ->validationMessages(['regex' => $this->word('link_invalid')]);
    }

    /**
     * Shows what an older name holds while nothing is stored under the field's own.
     *
     * @template TField of Field
     *
     * @param  TField  $field
     * @param  array<array-key, string>  $older
     * @return TField
     */
    private function shows(Field $field, array $older): Field
    {
        return $field->afterStateHydrated(static function (Field $component, mixed $state, Get $get) use ($older): void {
            foreach ($older as $name) {
                if (blank($state) && is_scalar($get($name))) {
                    $state = $get($name);
                    $component->state($state);
                }
            }
        });
    }

    /**
     * Keeps what is stored under an older name for as long as the field that shows it is filled.
     *
     * @return list<Component>
     */
    private function older(string $path, string ...$names): array
    {
        return array_map(static fn (string $name): Hidden => Hidden::make($name)
            ->dehydrateStateUsing(static fn (mixed $state, Get $get): mixed => filled($get($path)) ? $state : null), array_values($names));
    }

    /** @param  array<string, string>  $options  what is stored, and the word for it; the first one is the usual choice */
    private function choice(string $path, string $word, array $options): Select
    {
        return Select::make($path)
            ->label($this->word($word))
            ->options(array_map($this->word(...), $options))
            ->in($this->known(array_keys($options)))
            ->placeholder($this->word($options[array_key_first($options)]))
            ->native(false);
    }

    /** @param  list<Component>  $fields */
    private function items(array $fields, string $title = 'title', ?string $olderName = null): Repeater
    {
        $items = $this->list('meta.items', 'items', 'add_item', $fields, $title);

        return $olderName === null ? $items : $items->afterStateHydrated(static function (Repeater $component, mixed $state, Get $get) use ($olderName): void {
            $older = $get('meta.' . $olderName);

            self::fill($component, blank($state) && is_array($older) ? $older : $state);
        });
    }

    /** @param  list<Component>  $fields */
    private function list(string $path, string $word, string $addWord, array $fields, string $title): Repeater
    {
        return Repeater::make($path)
            ->label($this->word($word))
            ->schema($fields)
            ->addActionLabel($this->word($addWord))
            ->defaultItems(0)
            ->reorderable()
            ->collapsed()
            ->itemLabel(static fn (array $state): ?string => is_scalar($state[$title] ?? null) && filled($state[$title]) ? (string) $state[$title] : null);
    }

    /** A length that stored words may already be past. */
    private function limit(int $limit): Closure
    {
        return static fn (Field $component): ?int => self::isChanged($component) ? $limit : null;
    }

    /**
     * The known choices, and the stored one when it is not among them.
     *
     * @param  list<string>  $choices
     */
    private function known(array $choices): Closure
    {
        return static fn (Select $component): array => [...$choices, ...(StoredContent::isUnchanged($component) ? [$component->getRawState()] : [])];
    }

    private function word(string $key): string
    {
        return (string) __('capell-theme-platform::widget_form.' . $key);
    }
}
