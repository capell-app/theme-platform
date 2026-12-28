<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Enums;

/**
 * The background of a section, named after the hours of a day: from night, through sunrise, to daylight.
 *
 * The owner picks one for each section. It never depends on scrolling or on a script, and each one brings text colours
 * that can be read on it, whichever colours the owner has chosen for the site.
 */
enum SectionTone: string
{
    case Night = 'night';
    case Dusk = 'dusk';
    case Rose = 'rose';
    case Sunrise = 'sunrise';
    case Morning = 'morning';
    case Day = 'day';
    case Lamp = 'lamp';

    /** The stored tone, or the usual one of the section when nothing (or something unknown) is stored. */
    public static function of(mixed $stored, self $usual): self
    {
        return (is_string($stored) ? self::tryFrom($stored) : null) ?? $usual;
    }
}
