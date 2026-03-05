<?php

declare(strict_types=1);

namespace URLCV\LinkedInEventSearch\Laravel;

use Illuminate\Support\ServiceProvider;

/**
 * Laravel service provider for the LinkedIn Event & Speaker Search package.
 *
 * Loads Blade views for frontend Alpine.js integration.
 */
class LinkedInEventSearchServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'linkedin-event-search');
    }
}
