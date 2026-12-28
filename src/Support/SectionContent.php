<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Support;

use Capell\Core\Actions\ResolveImageSourceDataAction;
use Capell\Core\Data\ImageSourceData;
use Capell\Core\Enums\ImageSourceType;
use Capell\Core\Support\Security\PublicUrlSanitizer;
use Capell\Frontend\Facades\Frontend;

/**
 * Reads what an owner stored for a section.
 *
 * A key may have an older name, and a form may leave an empty value under the newer one, so every reader takes the
 * first name that holds something. What is empty is left out here, and the views draw no empty part.
 */
final class SectionContent
{
    /** Where pictures uploaded for a section are kept. */
    public const string DISK = 'public';

    public static function words(mixed $data, string ...$keys): string
    {
        foreach ($keys as $key) {
            $value = data_get($data, $key);

            if (is_scalar($value) && ! is_bool($value) && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        return '';
    }

    /**
     * The rows of a list, without the ones that hold nothing. A row that is stored as plain words becomes a title.
     *
     * @return list<array<array-key, mixed>>
     */
    public static function rows(mixed $section, string ...$keys): array
    {
        foreach ($keys as $key) {
            $stored = data_get($section, $key);

            if (! is_array($stored) || $stored === []) {
                continue;
            }

            $rows = array_map(static fn (mixed $row): array => is_array($row) ? $row : ['title' => $row], array_values($stored));

            return array_values(array_filter($rows, static fn (array $row): bool => array_any(
                $row,
                static fn (mixed $value): bool => is_array($value) ? $value !== [] : filled($value),
            )));
        }

        return [];
    }

    /**
     * The entries of a list, each with its picture, its link and the small words beside it.
     *
     * @return list<array{title: string, summary: string, url: string|null, picture: ImageSourceData|null, alt: string, notes: list<string>}>
     */
    public static function entries(mixed $section, string ...$keys): array
    {
        return array_map(static fn (array $row): array => [
            'title' => self::words($row, 'title', 'name'),
            'summary' => self::words($row, 'summary', 'description'),
            'url' => self::address($row, 'url', 'href'),
            'picture' => self::picture($row, 'image', 'imageUrl'),
            'alt' => self::words($row, 'imageAlt', 'title', 'name'),
            'notes' => array_values(array_unique(array_filter([self::words($row, 'meta'), self::words($row, 'category')]))),
        ], self::rows($section, ...$keys));
    }

    /**
     * The buttons of a section. Each needs words and a safe address.
     *
     * @return list<array{label: string, url: string, quiet: bool}>
     */
    public static function buttons(mixed $section): array
    {
        $stored = self::rows($section, 'actions');

        if ($stored === []) {
            $stored = [
                ['label' => self::words($section, 'primary_label', 'label'), 'url' => self::words($section, 'primary_url', 'primary.href', 'url')],
                ['label' => self::words($section, 'secondary_label'), 'url' => self::words($section, 'secondary_url', 'secondary.href'), 'style' => 'secondary'],
            ];
        }

        $buttons = [];

        foreach ($stored as $button) {
            $label = self::words($button, 'label', 'title');
            $url = self::address($button, 'url', 'href');

            if ($label !== '' && $url !== null) {
                $buttons[] = ['label' => $label, 'url' => $url, 'quiet' => data_get($button, 'style') === 'secondary'];
            }
        }

        return $buttons;
    }

    /** The first of these addresses that is filled in, when it is safe to link to. */
    public static function address(mixed $data, string ...$keys): ?string
    {
        $address = self::words($data, ...$keys);

        return $address === '' ? null : PublicUrlSanitizer::sanitize($address);
    }

    /**
     * An uploaded picture goes before an address that was stored earlier. A picture from a site that this one does not
     * allow is never drawn, so it may not leave an empty frame either.
     */
    public static function picture(mixed $data, string ...$keys): ?ImageSourceData
    {
        $upload = self::words($data, 'pictureUpload');

        // An upload is the site's own, also on a site without https, where Core refuses every full address.
        $source = ResolveImageSourceDataAction::run($upload === ''
            ? self::address($data, ...$keys)
            : ['type' => ImageSourceType::Upload->value, 'path' => $upload, 'disk' => self::DISK]);

        return $source instanceof ImageSourceData && $source->isRenderable() ? $source : null;
    }

    /**
     * Links in a list: words stay when their address is missing or unsafe, and only the link goes.
     *
     * @return list<array{label: string, url: string|null}>
     */
    public static function links(mixed $data, string $key): array
    {
        $links = [];

        foreach (self::rows($data, $key) as $link) {
            $label = self::words($link, 'label', 'title');

            if ($label !== '') {
                $links[] = ['label' => $label, 'url' => self::address($link, 'url', 'href')];
            }
        }

        return $links;
    }

    /**
     * The links of a menu, each with the links below it. One without an address stays when it has links below.
     *
     * @return list<array{label: string, url: string|null, active: bool, children: list<array{label: string, url: string|null, active: bool}>}>
     */
    public static function menu(mixed $section): array
    {
        $currentPath = self::currentPath();
        $menu = [];

        foreach (self::rows($section, 'items') as $item) {
            $label = self::words($item, 'label', 'title');
            $url = self::address($item, 'url', 'href');
            $children = array_map(
                static fn (array $link): array => ['label' => $link['label'], 'url' => $link['url'], 'active' => $link['url'] !== null && $link['url'] === $currentPath],
                self::links($item, 'children'),
            );

            if ($label !== '' && ($url !== null || $children !== [])) {
                $menu[] = ['label' => $label, 'url' => $url, 'active' => $url !== null && $url === $currentPath, 'children' => $children];
            }
        }

        return $menu;
    }

    /** The address of the page that is drawn. The stored not-found page is drawn as a request for the home page, and is no link's own page. */
    public static function currentPath(): ?string
    {
        return rescue(static fn (): bool => Frontend::isError(), false, false) ? null : '/' . trim(request()->path(), '/');
    }
}
