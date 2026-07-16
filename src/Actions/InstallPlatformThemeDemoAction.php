<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Actions;

use Capell\FoundationTheme\Contracts\InstallsThemeDemo;
use Capell\FoundationTheme\Data\ThemeDemoInstallData;
use Capell\FoundationTheme\Support\Demo\ThemeDemoPageInstaller;
use Capell\ThemePlatform\Support\Demo\PlatformDemoContent;
use Lorisleiva\Actions\Concerns\AsFake;
use Lorisleiva\Actions\Concerns\AsObject;

final class InstallPlatformThemeDemoAction implements InstallsThemeDemo
{
    use AsFake;
    use AsObject;

    public function handle(ThemeDemoInstallData $data): int
    {
        return ThemeDemoPageInstaller::run($data, 'platform', 'Platform', new PlatformDemoContent);
    }
}
