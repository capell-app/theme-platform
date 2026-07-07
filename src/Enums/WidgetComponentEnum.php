<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Enums;

use Capell\ThemePlatform\PlatformThemeServiceProvider;

/**
 * Platform's own bespoke layout-builder widget component keys.
 *
 * These are registered against the shared, cross-package
 * `Capell\Core\Support\Renderables\RenderableRegistry` (type
 * `layout-widget`) by {@see PlatformThemeServiceProvider}, mirroring the
 * pattern `Capell\ThemeLiquidGlass\Enums\WidgetComponentEnum`
 * established for the reference layout-native theme conversion.
 *
 * These four are Platform's own bespoke, non-foundation sections
 * (changelog/integrations, workflow rails, security proof, newsletter) —
 * the theme's most distinctive product-UI shells. `navigation` / `footer`
 * are wired separately through `PlatformThemeInterceptor`'s `header_file` /
 * `footer_file` Theme defaults, not through this enum. `hero` /
 * `system-hero` / `agents-automation` / `planning-roadmap` / `proof` /
 * `content-listing` / `cta` are NOT given bespoke widget treatment in this
 * conversion — see
 * `PlatformThemeServiceProvider::registerLayoutAreas()`'s "NOTE on scope"
 * for why, mirroring Liquid Glass's own documented scope decision.
 */
enum WidgetComponentEnum: string
{
    case ChangelogIntegrations = 'capell.widget.platform.changelog-integrations';
    case WorkflowRails = 'capell.widget.platform.workflow-rails';
    case SecurityProof = 'capell.widget.platform.security-proof';
    case Newsletter = 'capell.widget.platform.newsletter';
}
