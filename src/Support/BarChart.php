<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Support;

use Illuminate\Support\Number;

/**
 * The numbers of a small bar chart, as the owner typed them, with the height of each bar.
 *
 * A bar has one part or two, one above the other. Every height is a share of the tallest bar.
 *
 * @phpstan-type Bar array{label: string, first: string, second: string, firstHeight: int, secondHeight: int}
 */
final class BarChart
{
    public const int MOST_BARS = 12;

    /** @return array{first: string, second: string, hasSecond: bool, bars: list<Bar>}|null */
    public static function from(mixed $section): ?array
    {
        $rows = array_values(array_filter(
            SectionContent::rows($section, 'bars'),
            static fn (array $row): bool => SectionContent::words($row, 'label') !== '' || self::number($row, 'first') !== null || self::number($row, 'second') !== null,
        ));
        $hasNumber = array_any($rows, static fn (array $row): bool => self::number($row, 'first') !== null || self::number($row, 'second') !== null);

        if (! $hasNumber) {
            return null;
        }

        // A chart of nothing but noughts has no bars, and its table still says so.
        $tallest = max(0.0, ...array_map(static fn (array $row): float => self::height($row, 'first') + self::height($row, 'second'), $rows), ...[0.0]);
        $tallest = $tallest > 0.0 ? $tallest : 1.0;

        return [
            'first' => SectionContent::words($section, 'firstName'),
            'second' => SectionContent::words($section, 'secondName'),
            'hasSecond' => array_any($rows, static fn (array $row): bool => self::number($row, 'second') !== null),
            'bars' => array_map(static fn (array $row): array => [
                'label' => SectionContent::words($row, 'label'),
                'first' => self::written(self::number($row, 'first')),
                'second' => self::written(self::number($row, 'second')),
                'firstHeight' => (int) floor(self::height($row, 'first') / $tallest * 100),
                'secondHeight' => (int) floor(self::height($row, 'second') / $tallest * 100),
            ], $rows),
        ];
    }

    /** @param  array<array-key, mixed>  $row */
    private static function number(array $row, string $key): ?float
    {
        $value = $row[$key] ?? null;

        // What is too large to be a number is left out, like what is no number at all.
        return is_numeric($value) && is_finite((float) $value) ? (float) $value : null;
    }

    /**
     * Less than nothing has no height. The number itself is written as the owner typed it.
     *
     * @param  array<array-key, mixed>  $row
     */
    private static function height(array $row, string $key): float
    {
        return max(0.0, (float) self::number($row, $key));
    }

    private static function written(?float $number): string
    {
        return $number === null ? '' : (string) Number::format($number, maxPrecision: 2, locale: app()->getLocale());
    }
}
