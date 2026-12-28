<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Filament\Support;

use Filament\Forms\Components\Field;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

/**
 * What a widget already holds for its form.
 *
 * A section may hold content that is older than the rules of its fields. The rules are for what the owner changes, so
 * such a section can always be saved again.
 */
final class StoredContent
{
    /**
     * Whether the field holds words that are stored in the section already, under any name: rows can be moved, and a
     * field may show what an older name holds.
     */
    public static function isUnchanged(Field $field): bool
    {
        // The raw state: reading the other one asks whether a field is a number, which asks here again.
        $state = $field->getRawState();

        if (blank($state)) {
            return true;
        }

        return is_scalar($state) && array_any(
            Arr::flatten(self::meta($field)),
            static fn (mixed $stored): bool => is_scalar($stored) && trim((string) $stored) === trim((string) $state),
        );
    }

    /** How many rows the longest list of the section has. */
    public static function rows(Field $field): int
    {
        return max(0, ...array_values(array_map(
            static fn (mixed $value): int => is_array($value) && array_is_list($value) ? count($value) : 0,
            self::meta($field),
        )));
    }

    /** Whether the section has something stored under this key, even an empty value. */
    public static function has(Field $field, string $key): bool
    {
        return array_key_exists($key, self::meta($field));
    }

    /** @return array<array-key, mixed> */
    private static function meta(Field $field): array
    {
        $record = $field->getRecord();
        $meta = $record instanceof Model ? $record->getAttribute('meta') : null;

        return is_array($meta) ? $meta : [];
    }
}
