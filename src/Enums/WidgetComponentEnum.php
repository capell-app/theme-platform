<?php

declare(strict_types=1);

namespace Capell\ThemePlatform\Enums;

/**
 * Platform-owned layout-builder widget component keys.
 *
 * Every buyer-visible main-content section has its own package key. The
 * shared registry therefore never needs a theme-aware override and booting
 * Platform cannot change another theme's rendering. Navigation and footer
 * remain on the scoped Theme chrome interceptor rather than this enum.
 */
enum WidgetComponentEnum: string
{
    case Hero = 'capell.widget.platform.hero';
    case SystemHero = 'capell.widget.platform.system-hero';
    case ChangelogIntegrations = 'capell.widget.platform.changelog-integrations';
    case WorkflowRails = 'capell.widget.platform.workflow-rails';
    case AgentsAutomation = 'capell.widget.platform.agents-automation';
    case PlanningRoadmap = 'capell.widget.platform.planning-roadmap';
    case SecurityProof = 'capell.widget.platform.security-proof';
    case Proof = 'capell.widget.platform.proof';
    case BarChart = 'capell.widget.platform.bar-chart';
    case ContentListing = 'capell.widget.platform.content-listing';
    case Newsletter = 'capell.widget.platform.newsletter';
    case Cta = 'capell.widget.platform.cta';

    /** The icon in the Add widget window. */
    public function icon(): string
    {
        return match ($this) {
            self::Hero => 'heroicon-o-rocket-launch',
            self::SystemHero => 'heroicon-o-photo',
            self::ChangelogIntegrations => 'heroicon-o-megaphone',
            self::WorkflowRails => 'heroicon-o-clock',
            self::AgentsAutomation => 'heroicon-o-sparkles',
            self::PlanningRoadmap => 'heroicon-o-map',
            self::SecurityProof => 'heroicon-o-shield-check',
            self::Proof => 'heroicon-o-chat-bubble-left-right',
            self::BarChart => 'heroicon-o-chart-bar',
            self::ContentListing => 'heroicon-o-list-bullet',
            self::Newsletter => 'heroicon-o-envelope',
            self::Cta => 'heroicon-o-cursor-arrow-rays',
        };
    }
}
