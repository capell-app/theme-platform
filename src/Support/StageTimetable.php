<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Support;

use Carbon\CarbonImmutable;

/**
 * Steps with a start and an end, laid out on the hours between them.
 *
 * @phpstan-type Stage array{title: string, summary: string, from: string, to: string, start: int, width: int}
 */
final class StageTimetable
{
    private const int DAY = 1440;

    private const int MOST_NAMED_HOURS = 6;

    /**
     * @param  list<array<array-key, mixed>>  $items
     * @return array{hours: list<string>, stages: list<Stage>, untimed: list<array<array-key, mixed>>}|null
     */
    public static function from(array $items): ?array
    {
        $timed = [];
        $untimed = [];

        foreach ($items as $item) {
            $from = self::minutes(data_get($item, 'starts'));
            $to = self::minutes(data_get($item, 'ends'));

            if ($from === null || $to === null || $from === $to) {
                $untimed[] = $item;

                continue;
            }

            // A step may run past midnight.
            $timed[] = ['item' => $item, 'from' => $from, 'to' => $to < $from ? $to + self::DAY : $to];
        }

        if ($timed === []) {
            return null;
        }

        $first = intdiv(min(array_column($timed, 'from')), 60) * 60;
        $hours = (int) ceil((max(array_column($timed, 'to')) - $first) / 60);
        // Only some hours are named when there are many, so that they fit on a phone. All lie equally far apart.
        $step = (int) ceil($hours / self::MOST_NAMED_HOURS);
        $named = (int) ceil($hours / $step);
        $length = $named * $step * 60;

        return [
            'hours' => array_map(static fn (int $hour): string => self::clock($first + $hour * $step * 60), range(0, $named - 1)),
            'stages' => array_map(static fn (array $stage): array => [
                'title' => SectionContent::words($stage['item'], 'title', 'name'),
                'summary' => SectionContent::words($stage['item'], 'summary', 'description'),
                'from' => self::clock($stage['from']),
                'to' => self::clock($stage['to']),
                'start' => (int) round(($stage['from'] - $first) / $length * 100),
                'width' => max(1, (int) round(($stage['to'] - $stage['from']) / $length * 100)),
            ], $timed),
            'untimed' => $untimed,
        ];
    }

    /** The time of a step that is not on the timetable, in the words that its owner typed. */
    public static function typed(mixed $item): string
    {
        $from = SectionContent::words($item, 'starts');
        $to = SectionContent::words($item, 'ends');

        return match (true) {
            $to === '' => $from,
            $from === '' => (string) __('capell-theme-platform::sections.timetable.until', ['to' => $to]),
            default => (string) __('capell-theme-platform::sections.timetable.from_to', ['from' => $from, 'to' => $to]),
        };
    }

    /** Minutes since midnight of a stored time such as `04:30`. */
    private static function minutes(mixed $time): ?int
    {
        if (! is_string($time) || preg_match('/^([01]?\d|2[0-3]):([0-5]\d)(?::\d{2})?$/', trim($time), $match) !== 1) {
            return null;
        }

        return (int) $match[1] * 60 + (int) $match[2];
    }

    /** A time as the reader's language writes it, without the minutes at a full hour. */
    private static function clock(int $minutes): string
    {
        $format = $minutes % 60 === 0 ? 'hour_format' : 'minute_format';

        return CarbonImmutable::today('UTC')->addMinutes($minutes % self::DAY)
            ->format((string) __('capell-theme-platform::sections.timetable.' . $format));
    }
}
