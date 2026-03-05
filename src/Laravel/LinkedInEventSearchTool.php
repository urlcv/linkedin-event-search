<?php

declare(strict_types=1);

namespace URLCV\LinkedInEventSearch\Laravel;

use App\Tools\Contracts\ToolInterface;

/**
 * Laravel tool adapter for LinkedIn Event & Speaker X-Ray Search.
 *
 * Frontend-only tool — builds Google search URLs (site:linkedin.com/events and
 * site:linkedin.com) for finding events and posts about speaking opportunities.
 */
class LinkedInEventSearchTool implements ToolInterface
{
    public function slug(): string
    {
        return 'linkedin-event-search';
    }

    public function name(): string
    {
        return 'Event & Speaker Search';
    }

    public function summary(): string
    {
        return 'Build x-ray Google search URLs for events and meetups — search by topic, location, event type across Meetup, Eventbrite, Luma and CFP sites; optional LinkedIn.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Event & Speaker Search

Use **x-ray search** (Google’s `site:` operator) to find events and speaking opportunities across multiple platforms.

### Meetups & events (primary)
Search **Meetup**, **Eventbrite**, **Luma**, **Sessionize** and **Papercall** by topic, **location** (city or “virtual”), **event type** (conference, meetup, webinar, workshop, CFP), and date range. Tick multiple platforms and click **Open in new tabs** to run the same search on several sites at once.

### LinkedIn (optional)
- **Events** — LinkedIn’s events index by topic and date.
- **Posts** — posts mentioning “call for speakers”, “CFP” and your topic.

### How it works
The tool builds a Google search URL. When you click Search, Google opens in a new tab. No data is sent to our servers — everything runs in your browser.
MD;
    }

    public function categories(): array
    {
        return ['sourcing', 'productivity'];
    }

    public function tags(): array
    {
        return ['linkedin', 'meetup', 'events', 'speaking', 'x-ray', 'conferences', 'cfp', 'eventbrite', 'luma'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'linkedin-event-search::linkedin-event-search';
    }

    public function rateLimitPerMinute(): int
    {
        return 60;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 88;
    }
}
