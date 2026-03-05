# urlcv/linkedin-event-search

[![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue)](https://www.php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

Build x-ray style Google search URLs to find **events and meetups** on LinkedIn, Meetup, Eventbrite, Luma and CFP sites — discover speaking opportunities.

> **Live tool:** [urlcv.com/tools/linkedin-event-search](https://urlcv.com/tools/linkedin-event-search)  
> Part of **[URLCV](https://urlcv.com)** — free recruitment and productivity tools.

---

## What it does

- **LinkedIn events** — `site:linkedin.com/events` + your topic (and optional year/type) to find LinkedIn events.
- **LinkedIn posts** — `site:linkedin.com` + your topic + phrases like “call for speakers”, “CFP”, “speaking opportunity” to find organisers seeking speakers.
- **Meetups & more** — same x-ray approach for **Meetup**, **Eventbrite**, **Luma**, **Sessionize** and **Papercall**. Pick a platform, enter topic (and optional location/year), get a Google search URL scoped to that site.

All logic runs in the browser (Alpine.js). No server round-trip; the tool only constructs the Google URL and opens it in a new tab (or copies it).

---

## Requirements

- PHP 8.1+
- Laravel (for Blade views and tool registration)

---

## Installation (Laravel)

```bash
composer require urlcv/linkedin-event-search
```

Register the tool in `config/tools.php`:

```php
'tools' => [
    // ...
    \URLCV\LinkedInEventSearch\Laravel\LinkedInEventSearchTool::class,
],
```

Then run:

```bash
php artisan tools:sync
```

---

## Package structure

```
packages/tool-linkedin-event-search/
├── composer.json
├── README.md
├── resources/views/
│   └── linkedin-event-search.blade.php   # Alpine.js UI
└── src/Laravel/
    ├── LinkedInEventSearchTool.php       # ToolInterface
    └── LinkedInEventSearchServiceProvider.php
```

---

## Links

- **Live tool:** [urlcv.com/tools/linkedin-event-search](https://urlcv.com/tools/linkedin-event-search)
- **URLCV:** [urlcv.com](https://urlcv.com)

---

## License

MIT — see [LICENSE](LICENSE).
