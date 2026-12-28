<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Support\Demo;

/**
 * The stories on the demo site, the newest first. Every one is a page of its own with its full text.
 *
 * @phpstan-type Story array{surface: string, title: string, summary: string, date: string, author: string, picture: string, alt: string, text: string}
 */
final class PlatformDemoStories
{
    /** @return list<Story> */
    public static function all(): array
    {
        return [
            [
                'surface' => 'detail',
                'title' => 'Forty loaves in the bin, every week',
                'summary' => 'Fennel Row in Hexham threw away a tray a day and called it normal. Then Agnes began to count.',
                'date' => '12 November 2026',
                'author' => 'Rosa Whitlock',
                'picture' => 'dough',
                'alt' => 'A hand lifts wet dough out of a glass bowl',
                'text' => <<<'HTML'
                    <p>Agnes Mbeki has baked in Hexham for nineteen years. She knew that Friday sells more than Monday, and that nobody buys a baguette in the rain. What she did not know was how much she threw away, because nobody at Fennel Row had time to write it down.</p>
                    <h2>One shelf, one count</h2>
                    <p>In the first week she changed nothing. At closing, whoever swept the floor counted the shelf and typed five numbers into the tablet by the till. That took four minutes. By Saturday the list said forty loaves, most of them baguettes, and most of those from two wet days.</p>
                    <h2>The list got shorter on Mondays</h2>
                    <p>In the second week the bake list began to move. Fewer baguettes on Monday. More seeded rye on Thursday, because the choir meets next door and buys it on the way home. Agnes changed the list by hand whenever she knew better, and the next list took her word for it.</p>
                    <p>What is still left at closing goes to the hostel on Gilesgate. The count is now part of sweeping up, and nobody at Fennel Row calls a full tray normal any more.</p>
                    <h2>What she would do differently</h2>
                    <p>Start with one shelf. Fennel Row tried to count cakes, rolls and bread on the same evening, and gave up on the second day. Bread alone was enough to see the pattern. The cakes came a month later.</p>
                    HTML,
            ],
            [
                'surface' => 'story-rain',
                'title' => 'Why rain sells scones and not baguettes',
                'summary' => 'A wet morning changes what people carry home. What that means for the list you bake from.',
                'date' => '28 October 2026',
                'author' => 'Tom Adeyemi',
                'picture' => 'trays',
                'alt' => 'Trays of buns, rolls and pastries on bakery shelves',
                'text' => <<<'HTML'
                    <p>A baguette is a promise that you will eat soon. When it rains at eight in the morning, fewer people make that promise. They buy something small, eat it under the awning and go home for their coat.</p>
                    <h2>What your till knows</h2>
                    <p>Loafwright lays your own sales beside the weather of each day. If baguettes slow down when it rains on your street, you see it, and if scones make up for it, you see that too. Sliced bread is bought for tomorrow, so the sky has less to say about it.</p>
                    <h2>What to do about it at 3am</h2>
                    <p>The bake list reads the forecast for your street at 2am. When rain is likely before noon it takes a few baguettes off, puts a tray of scones on, and says so at the foot of the list. You can always put them back.</p>
                    HTML,
            ],
            [
                'surface' => 'story-oven',
                'title' => 'Four doughs and one oven',
                'summary' => 'How a shop with a single deck oven gets sourdough, rye, baguettes and buns out before the door opens.',
                'date' => '9 October 2026',
                'author' => 'Rosa Whitlock',
                'picture' => 'shelf',
                'alt' => 'Loaves of bread on dark wooden shelves',
                'text' => <<<'HTML'
                    <p>Most small bakeries have one oven and more recipes than hours. The order matters more than the speed: sourdough wants the first heat, buns want what is left of it.</p>
                    <h2>Start with the hottest</h2>
                    <p>Sourdough goes in at four, when the stone is at its hottest. Rye follows while the oven falls, because it likes a slow finish. Baguettes need steam, so they get the middle slot, after the rye has given off most of its own.</p>
                    <h2>Leave a gap</h2>
                    <p>Dough does not read a clock. Leave ten minutes free before the baguettes. If the sourdough is slow to rise, the whole morning moves by those ten minutes and nothing burns.</p>
                    HTML,
            ],
        ];
    }
}
