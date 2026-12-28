<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Support;

/**
 * A screen of the owner's product, written as text: a title, rows with a value, and one finding.
 *
 * It is real text and not a picture, so it can be translated, searched and read aloud.
 */
final class ProductPanel
{
    /** How a row is marked: a ticked or an empty box, a coloured dot, or nothing. */
    public const array TONES = ['done', 'open', 'ok', 'warn', 'error', 'plain'];

    /** @return array{title: string, time: string, finding: string, rows: list<array{name: string, status: string, detail: string, tone: string}>}|null */
    public static function from(mixed $section): ?array
    {
        $rows = [];

        foreach (SectionContent::rows($section, 'fragment.rows') as $row) {
            $name = SectionContent::words($row, 'name', 'title');

            if ($name === '') {
                continue;
            }

            $tone = data_get($row, 'tone');
            $rows[] = [
                'name' => $name,
                'status' => SectionContent::words($row, 'status'),
                'detail' => SectionContent::words($row, 'detail'),
                'tone' => is_string($tone) && in_array($tone, self::TONES, true) ? $tone : 'plain',
            ];
        }

        $panel = [
            'title' => SectionContent::words($section, 'fragment.title'),
            'time' => SectionContent::words($section, 'fragment.time'),
            'finding' => SectionContent::words($section, 'fragment.finding'),
            'rows' => $rows,
        ];

        return $rows === [] && $panel['title'] === '' && $panel['finding'] === '' ? null : $panel;
    }
}
