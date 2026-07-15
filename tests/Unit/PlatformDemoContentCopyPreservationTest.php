<?php

declare(strict_types=1);

use Capell\FoundationTheme\Support\Demo\ThemeDemoPageDefinition;
use Capell\ThemePlatform\Support\Demo\PlatformDemoContent;

/**
 * Proves the section-builder→layout-builder conversion did not silently
 * lose or alter approved Platform demo copy. Unverifiable buyer claims
 * deliberately retired by the commercial-readiness pass are excluded.
 *
 * Mirrors LiquidGlassBespokeWidgetsTest's copy-preservation coverage.
 * Rather than re-typing the pre-conversion strings a second time (which
 * would only prove this test file agrees with itself), every literal
 * heading/summary/title string below was extracted directly from the
 * pre-conversion `PlatformDemoContent.php` blob at git revision
 * d82e48b10 (`packages/theme-platform/src/Support/Demo/PlatformDemoContent.php`,
 * the last commit before this conversion touched the file — verify with
 * `git show d82e48b10:packages/theme-platform/src/Support/Demo/PlatformDemoContent.php`).
 * This test asserts every one of those literals still appears, byte-for-byte,
 * in the post-conversion class source. If a future edit accidentally drops
 * or rewords a recovered string, this test fails.
 *
 * @return list<string>
 */
function nightShiftPreConversionCopyLiterals(): array
{
    return [
        'One dark surface for the whole product team',
        'Northwind System brings inboxes, issues, roadmaps, automation, integrations, and security into a single workspace teams operate in all day.',
        'Northwind System is the dark operating surface where product teams run workflows, automation, roadmaps, and security proof from one place.',
        'The dark operating surface your product team runs on',
        'Triage the inbox, move issues, ship the roadmap, and let automation handle the rest. Northwind System keeps every workflow in one fast, near-black workspace built for focus.',
        'A workspace built around how teams actually ship',
        'Three connected surfaces — work, planning, and automation — that keep engineers, PMs, and operators in the same context.',
        'Workflows that move work without the busywork',
        'Rails for triage, review, release, and incident response — each one a clear path through the system.',
        'Agents and automation that do the repetitive work',
        'Set the rules once. Automation routes issues, drafts updates, and closes the loop while the team stays focused.',
        'Planning and roadmap that stay honest',
        'Every roadmap item traces back to the work in flight, so the plan never drifts from reality.',
        'Changelog and integrations, always in sync',
        'Ship notes write themselves and every tool the team relies on is wired in.',
        'Security review, organised for real decisions',
        'Identity, audit, data handling, and reliability evidence arranged around the questions security teams ask first.',
        'What teams can evaluate in one guided pilot',
        'Concrete workflow signals to verify before expanding beyond the first team.',
        'See your team in the system',
        'Book a 30-minute walkthrough and we will map your workflows onto Northwind System live.',
        'Every workflow in the system',
        'Browse the workflows, automations, and integrations teams run on Northwind System, organised by the surface they touch.',
        'A scannable index of the workflows, automation runs, and integrations available across Northwind System.',
        'Every workflow in the system, ready to run',
        'Filter by surface — inbox, issues, roadmap, automation, or security — and drop a workflow into your workspace in a click.',
        'Featured workflows',
        'The rails teams reach for first.',
        'More from the workflow library',
        'Automation recipes, integration templates, and security playbooks.',
        'Found a workflow that fits?',
        'Tell us how your team works today and we will wire the right workflows into a trial workspace.',
        'How a product team can simplify release coordination',
        'A representative hardware and software workflow showing triage, planning, and release in one system.',
        'An evaluation scenario for consolidating triage, planning, and release into a traceable workflow.',
        'Follow a representative release workflow from intake to shipped notes',
        'This guided scenario shows how a hardware and software team can replace fragmented handoffs with one traceable operating flow.',
        'What to evaluate when the work moves into one system',
        'Follow ownership, automation, and planning signals through the same release scenario.',
        'Automation took the repetitive load off the team',
        'Routing, triage, and status updates moved to automation so engineers stayed in flow.',
        'Planning the team could trust again',
        'The roadmap finally matched the work in flight, week over week.',
        'Map your own release workflow',
        'Most teams start with a guided pilot on one workflow. Tell us yours and we will scope it.',
        'Request a demo',
        'Tell us how your team works today and a solutions engineer will map your workflows onto Northwind System live.',
        'Request a demo and a solutions engineer will walk your team through the system on your own workflows.',
        'Request a demo of the product system',
        'What a demo actually covers',
        'Three surfaces, your data shape, and the security review — no fluff.',
        'The security questions, answered first',
        'The controls and evidence security teams ask for before a trial begins.',
        'Prefer to just follow along?',
        'Join the list and get changelog notes and workflow ideas before your first call.',
        'No workflows match that filter',
        'A graceful empty state for a filtered workflow library with no matching results.',
        'No workflows match that filter yet — but the system can still point your team somewhere useful.',
        'No workflows match that filter — yet',
        'Nothing is wired to this surface in your workspace. Clear the filter to see everything, or ask us to build the workflow you need.',
        'Nothing to show on this surface',
        'When workflows are wired to this surface they appear here, most recent first.',
        'Popular workflows to start from',
        'The rails most teams turn on in week one.',
        'Need a workflow that is not here?',
        'Describe how your team works and we will build the workflow into your trial.',
        'Page not found',
        'A not-found page that routes visitors back into the workflows and demo paths.',
        'That page has moved or never existed — here is the way back into the system.',
        'This route is not in the system',
        'The link is broken or the page has moved. Head back to the homepage, or talk to us about a demo.',
        'Still looking for something?',
        'Tell us what you needed and we will route you to the right surface.',
        'Ready to run your team on one system?',
        'A focused conversion page inviting teams to start a guided pilot on Northwind System.',
        'Ready to run your team on one system? Start a guided pilot on Northwind System.',
        'Run your whole team on one product system',
        'Move triage, planning, automation, and release onto a single dark surface — and give security the evidence they need on day one.',
        'The evidence procurement asks to review',
        'Everything security and IT review before a rollout.',
        'Why teams move to Northwind System',
        'The workflow signals worth verifying during a pilot.',
        'One pilot away',
        'Start a guided pilot on a single workflow and expand once the team feels the difference.',
        'Work surface',
        'Inbox, issues, and reviews in one triage view, so nothing waits in a second tool.',
        'Planning surface',
        'Roadmaps and cycles that draw straight from the work in flight, never a stale copy.',
        'Automation surface',
        'Rules and agents that route, draft, and close work the moment conditions are met.',
        'Triage rail',
        'New issues land, get scored, and route to the right owner before standup.',
        'Review rail',
        'Pull requests and design reviews queue with context and clear next actions.',
        'Release rail',
        'Cut a release, generate notes, and notify every channel from one action.',
        'Incident rail',
        'Declare, assign, and timeline an incident without leaving the workspace.',
        'Triage agent',
        'Standup digest',
        'Release notes writer',
        'Now',
        'Inbox triage and review rails shipping to every workspace this cycle.',
        'Next',
        'Automation marketplace and shared agent templates for cross-team workflows.',
        'Later',
        'Custom security evidence packs and per-region data residency controls.',
        'Linked to your repos',
        'Two-way sync with GitHub and GitLab keeps issues, branches, and PRs in step.',
        'Wired into chat',
        'Slack and Teams notifications fire from the same rules that move the work.',
        'Auto-written changelog',
        'Every release ships with notes generated from the work that landed in it.',
        'Identity and access',
        'Map sign-in, provisioning, role boundaries, and access review against the buyer\'s identity requirements.',
        'Audit and change history',
        'Walk through the events, exports, and review points available for operational investigation.',
        'Data governance',
        'Review retention, subprocessors, regional handling, and deletion expectations before a pilot starts.',
        'Auto-route incoming issues',
        'Sync issues with GitHub',
        'Security review playbook',
        'Trust',
        'Company',
        'The dark operating surface for product teams. Workflows, automation, roadmaps, and security in one place.',
    ];
}

it('preserves every approved heading and summary literal from the layout-builder conversion', function (): void {
    $preConversionLiterals = nightShiftPreConversionCopyLiterals();

    $postConversionSource = (string) file_get_contents(dirname(__DIR__, 2) . '/src/Support/Demo/PlatformDemoContent.php');

    $missingLiterals = array_values(array_filter(
        $preConversionLiterals,
        static fn (string $literal): bool => ! str_contains($postConversionSource, $literal),
    ));

    expect($missingLiterals)->toBe([]);
});

it('uses evaluation evidence instead of fabricated certifications, metrics, or customer outcomes', function (): void {
    $content = new PlatformDemoContent;
    $surfaces = ['homepage', 'directory', 'detail', 'contact', 'empty', 'not-found', 'cta'];
    $sectionsBySurface = [];

    foreach ($surfaces as $surface) {
        $sectionsBySurface[$surface] = $content->sectionCopy($surface);
    }

    $definitions = array_map(
        static fn (ThemeDemoPageDefinition $definition): array => [
            'name' => $definition->name,
            'title' => $definition->title,
            'content' => $definition->content,
            'renderData' => $definition->renderData,
        ],
        $content->definitions('platform', 'Platform', 'https://platform.test'),
    );

    $buyerFacingCopy = json_encode([$sectionsBySurface, $definitions], JSON_THROW_ON_ERROR);

    expect($buyerFacingCopy)
        ->toContain('Procurement evidence categories')
        ->toContain('Configuration walkthrough')
        ->toContain('A representative hardware and software workflow')
        ->not->toContain('SOC 2 Type II')
        ->not->toContain('99.95% uptime')
        ->not->toContain('cut release lead time in half')
        ->not->toContain('shipped twice as often')
        ->not->toContain('2x')
        ->not->toContain('6 to 1');
});

it('keeps the recovery page useful with portable semantic links', function (): void {
    $notFound = collect((new PlatformDemoContent)->definitions('platform', 'Platform', 'https://platform.test'))
        ->first(static fn (ThemeDemoPageDefinition $definition): bool => $definition->surface === 'not-found');

    throw_unless($notFound instanceof ThemeDemoPageDefinition, RuntimeException::class, 'Expected a Platform not-found definition.');

    expect($notFound->content)
        ->toContain('<a href="/theme-platform">Back to Northwind System</a>')
        ->toContain('<a href="/theme-platform-directory">Browse the workflow library</a>')
        ->not->toContain('class=');
});

it('keeps sectionCopy() ordering and types identical to the pre-conversion render_data sections list for the homepage surface', function (): void {
    $content = new PlatformDemoContent;

    $homepageCopy = $content->sectionCopy('homepage');

    expect(array_column($homepageCopy, 'type'))->toBe([
        'hero',
        'system-hero',
        'workflow-rails',
        'agents-automation',
        'planning-roadmap',
        'changelog-integrations',
        'security-proof',
        'proof',
        'cta',
    ]);
});

it('keeps sectionCopy() ordering and types identical to the pre-conversion render_data sections list for every other surface', function (): void {
    $content = new PlatformDemoContent;

    expect(array_column($content->sectionCopy('directory'), 'type'))->toBe([
        'hero', 'workflow-rails', 'content-listing', 'cta',
    ]);

    expect(array_column($content->sectionCopy('detail'), 'type'))->toBe([
        'hero', 'system-hero', 'agents-automation', 'planning-roadmap', 'cta',
    ]);

    expect(array_column($content->sectionCopy('contact'), 'type'))->toBe([
        'hero', 'system-hero', 'security-proof', 'newsletter',
    ]);

    expect(array_column($content->sectionCopy('empty'), 'type'))->toBe([
        'hero', 'content-listing', 'workflow-rails', 'cta',
    ]);

    expect(array_column($content->sectionCopy('not-found'), 'type'))->toBe([
        'hero', 'cta',
    ]);

    expect(array_column($content->sectionCopy('cta'), 'type'))->toBe([
        'hero', 'security-proof', 'proof', 'cta',
    ]);

    expect($content->sectionCopy('unknown-surface'))->toBe([]);
});

it('preserves the empty surface\'s real, previously-authored inline empty-state listing copy for later widget wiring', function (): void {
    $content = new PlatformDemoContent;

    expect($content->emptyStateListingCopy())->toBe([
        'type' => 'content-listing',
        'heading' => 'Nothing to show on this surface',
        'summary' => 'When workflows are wired to this surface they appear here, most recent first.',
        'items' => [],
    ]);
});
