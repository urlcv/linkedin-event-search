{{--
  Event & Speaker Search — x-ray style Google search URL builder.
  Tab 1: Meetups & more (primary)   Tab 2: LinkedIn events   Tab 3: LinkedIn posts (CFP)
--}}
<div x-data="linkedInEventSearch()" class="space-y-6">

    {{-- Tab switcher — Meetups first --}}
    <div class="flex flex-wrap gap-1 p-1 bg-gray-100 rounded-xl w-full sm:w-auto sm:inline-flex">
        <button
            @click="tab = 'meetups'"
            :class="tab === 'meetups' ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700'"
            class="flex-1 sm:flex-none px-3 py-2 rounded-lg text-sm font-medium transition-all"
        >
            Meetups & events
        </button>
        <button
            @click="tab = 'events'"
            :class="tab === 'events' ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700'"
            class="flex-1 sm:flex-none px-3 py-2 rounded-lg text-sm font-medium transition-all"
        >
            LinkedIn events
        </button>
        <button
            @click="tab = 'posts'"
            :class="tab === 'posts' ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700'"
            class="flex-1 sm:flex-none px-3 py-2 rounded-lg text-sm font-medium transition-all"
        >
            LinkedIn posts
        </button>
    </div>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- TAB 1: Meetups & more (primary)                              --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div x-show="tab === 'meetups'" x-cloak class="space-y-5">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Topic or keywords</label>
                <input
                    type="text"
                    x-model="meetups.keywords"
                    placeholder="e.g. product management, Python, UX design"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <input
                    type="text"
                    x-model="meetups.location"
                    placeholder="e.g. London, Berlin, virtual, remote"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Event type</label>
                <select
                    x-model="meetups.eventType"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white"
                >
                    <template x-for="opt in eventTypeOptions" :key="opt.value">
                        <option :value="opt.value" x-text="opt.label"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Platform</label>
                <select
                    x-model="meetups.platform"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white"
                >
                    <template x-for="opt in meetupPlatforms" :key="opt.value">
                        <option :value="opt.value" x-text="opt.label"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date range</label>
                <select
                    x-model="meetups.dateRange"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white"
                >
                    <template x-for="opt in dateRangeOptions" :key="opt.value">
                        <option :value="opt.value" x-text="opt.label"></option>
                    </template>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Extra terms (optional)</label>
                <input
                    type="text"
                    x-model="meetups.extra"
                    placeholder="e.g. free, 2026"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                />
            </div>
        </div>

        {{-- Open in multiple platforms --}}
        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
            <p class="text-sm font-semibold text-gray-700 mb-2">Search same query on multiple sites</p>
            <p class="text-xs text-gray-500 mb-3">Tick platforms below, then click to open each in a new tab.</p>
            <div class="flex flex-wrap gap-3 mb-3">
                <template x-for="p in meetupPlatforms" :key="p.value">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" :value="p.value" x-model="meetups.platformsToOpen"
                               class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                        <span class="text-sm text-gray-700" x-text="p.label"></span>
                    </label>
                </template>
            </div>
            <button
                @click="openMeetupsInNewTabs()"
                :disabled="!meetupsSearchQueryReady || meetups.platformsToOpen.length === 0"
                class="px-4 py-2 bg-primary-600 hover:bg-primary-700 disabled:opacity-50 disabled:cursor-not-allowed text-white text-sm font-medium rounded-lg transition-colors"
            >
                Open <span x-text="meetups.platformsToOpen.length || 0"></span> in new tabs
            </button>
        </div>

        <div x-show="meetupsSearchUrl" class="space-y-3">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-gray-700" x-text="'Google search (' + (meetupPlatforms.find(p => p.value === meetups.platform)?.label || meetups.platform) + ')'"></p>
                <span x-show="meetupsCopied" class="text-xs text-green-600 font-medium">Copied!</span>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs font-mono text-gray-600 break-all" x-text="meetupsSearchUrl"></div>
            <div class="flex flex-wrap gap-2">
                <button
                    @click="copyMeetupsUrl()"
                    class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg transition-colors"
                >
                    Copy URL
                </button>
                <a
                    :href="meetupsSearchUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg transition-colors inline-flex items-center gap-1.5"
                >
                    Search on Google
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </div>

        <div x-show="!meetupsSearchUrl" class="text-center py-6 text-gray-400 text-sm">
            Enter at least a topic or keyword to generate the search URL.
        </div>

        {{-- Presets --}}
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Quick presets</p>
            <div class="flex flex-wrap gap-2">
                <template x-for="p in meetupsPresets" :key="p.keywords + p.platform">
                    <button
                        @click="applyMeetupsPreset(p)"
                        class="px-3 py-1.5 text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors font-medium"
                        x-text="p.label"
                    ></button>
                </template>
            </div>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800">
            <p class="font-semibold mb-1">Platforms at a glance</p>
            <ul class="text-amber-700 text-xs space-y-1 mt-1 list-disc list-inside">
                <li><strong>Meetup</strong> — local meetups and groups</li>
                <li><strong>Eventbrite</strong> — ticketed events, workshops, conferences</li>
                <li><strong>Luma</strong> — event pages and community events</li>
                <li><strong>Sessionize</strong> — open calls for speakers / CFP submissions</li>
                <li><strong>Papercall</strong> — call for papers and speaker submissions</li>
            </ul>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- TAB 2: LinkedIn events                                       --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div x-show="tab === 'events'" x-cloak class="space-y-5">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Topic or keywords</label>
                <input
                    type="text"
                    x-model="events.keywords"
                    placeholder="e.g. product management, DevOps, HR tech, sustainability"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                />
                <p class="mt-1 text-xs text-gray-400">Searches only LinkedIn’s events index. Add year or “conference”, “webinar”, “summit” to narrow.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date range</label>
                <select
                    x-model="events.dateRange"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white"
                >
                    <template x-for="opt in dateRangeOptions" :key="opt.value">
                        <option :value="opt.value" x-text="opt.label"></option>
                    </template>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Extra terms (optional)</label>
                <input
                    type="text"
                    x-model="events.extra"
                    placeholder="e.g. 2026, virtual, UK"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                />
            </div>
        </div>

        <div x-show="eventsSearchUrl" class="space-y-3">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-gray-700">Google search (LinkedIn events only)</p>
                <span x-show="eventsCopied" class="text-xs text-green-600 font-medium">Copied!</span>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs font-mono text-gray-600 break-all" x-text="eventsSearchUrl"></div>
            <div class="flex flex-wrap gap-2">
                <button
                    @click="copyEventsUrl()"
                    class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg transition-colors"
                >
                    Copy URL
                </button>
                <a
                    :href="eventsSearchUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg transition-colors inline-flex items-center gap-1.5"
                >
                    Search on Google
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </div>

        <div x-show="!eventsSearchUrl" class="text-center py-6 text-gray-400 text-sm">
            Enter at least one topic or keyword to generate the search URL.
        </div>

        {{-- Presets --}}
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Quick presets</p>
            <div class="flex flex-wrap gap-2">
                <template x-for="p in eventsPresets" :key="p.keywords">
                    <button
                        @click="applyEventsPreset(p)"
                        class="px-3 py-1.5 text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors font-medium"
                        x-text="p.label"
                    ></button>
                </template>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════ --}}
    {{-- TAB 2: Posts (site:linkedin.com + CFP/speaking)              --}}
    {{-- ═══════════════════════════════════════════════════════════ --}}
    <div x-show="tab === 'posts'" x-cloak class="space-y-5">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Your topic or niche</label>
                <input
                    type="text"
                    x-model="posts.topic"
                    placeholder="e.g. product management, developer experience, HR"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                />
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date range</label>
                <select
                    x-model="posts.dateRange"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent bg-white"
                >
                    <template x-for="opt in dateRangeOptions" :key="opt.value">
                        <option :value="opt.value" x-text="opt.label"></option>
                    </template>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Include these phrases (pick any)</label>
                <div class="flex flex-wrap gap-2">
                    <template x-for="opt in postsPhraseOptions" :key="opt.value">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" :value="opt.value" x-model="posts.phrases"
                                   class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" />
                            <span class="text-sm text-gray-700" x-text="opt.label"></span>
                        </label>
                    </template>
                </div>
                <p class="mt-1 text-xs text-gray-400">Searches all LinkedIn posts. Combine with your topic to find organisers looking for speakers.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Extra keywords (optional)</label>
                <input
                    type="text"
                    x-model="posts.extra"
                    placeholder="e.g. conference, webinar, panel"
                    class="block w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                />
            </div>
        </div>

        <div x-show="postsSearchUrl" class="space-y-3">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-gray-700">Google search (LinkedIn posts)</p>
                <span x-show="postsCopied" class="text-xs text-green-600 font-medium">Copied!</span>
            </div>
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs font-mono text-gray-600 break-all" x-text="postsSearchUrl"></div>
            <div class="flex flex-wrap gap-2">
                <button
                    @click="copyPostsUrl()"
                    class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-medium rounded-lg transition-colors"
                >
                    Copy URL
                </button>
                <a
                    :href="postsSearchUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium rounded-lg transition-colors inline-flex items-center gap-1.5"
                >
                    Search on Google
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </div>

        <div x-show="!postsSearchUrl" class="text-center py-6 text-gray-400 text-sm">
            Enter a topic and tick at least one phrase to generate the search URL.
        </div>

        {{-- Presets --}}
        <div>
            <p class="text-xs font-semibold uppercase tracking-wide text-gray-400 mb-2">Quick presets</p>
            <div class="flex flex-wrap gap-2">
                <template x-for="p in postsPresets" :key="p.topic">
                    <button
                        @click="applyPostsPreset(p)"
                        class="px-3 py-1.5 text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors font-medium"
                        x-text="p.label"
                    ></button>
                </template>
            </div>
        </div>
    </div>

    {{-- Info callout --}}
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-sm text-blue-800">
        <p class="font-semibold mb-1">What is x-ray search?</p>
        <p class="text-blue-700 text-xs">We build a Google search URL using <code class="bg-blue-100 px-1 rounded">site:example.com</code>. When you click Search, Google opens in a new tab and shows results only from that site (LinkedIn, Meetup, Eventbrite, etc.). No data is sent to our servers.</p>
    </div>
</div>

@push('scripts')
<script>
function linkedInEventSearch() {
    return {
        tab: 'meetups',

        events: {
            keywords: '',
            extra: '',
            dateRange: 'qdr:y',
        },
        eventsCopied: false,

        dateRangeOptions: [
            { value: '', label: 'Any time' },
            { value: 'qdr:y', label: 'Past year' },
            { value: 'qdr:m', label: 'Past month' },
            { value: 'cdr:1,cd_min:1/1/2026,cd_max:12/31/2026', label: '2026' },
            { value: 'cdr:1,cd_min:1/1/2025,cd_max:12/31/2025', label: '2025' },
        ],

        posts: {
            topic: '',
            phrases: [],
            extra: '',
            dateRange: 'qdr:y',
        },
        meetups: {
            platform: 'meetup.com',
            keywords: '',
            location: '',
            eventType: '',
            extra: '',
            dateRange: 'qdr:y',
            platformsToOpen: [],
        },
        meetupsCopied: false,
        eventTypeOptions: [
            { value: '', label: 'Any' },
            { value: 'conference', label: 'Conference' },
            { value: 'meetup', label: 'Meetup' },
            { value: 'webinar', label: 'Webinar' },
            { value: 'workshop', label: 'Workshop' },
            { value: 'call for speakers', label: 'CFP / call for speakers' },
        ],
        meetupPlatforms: [
            { value: 'meetup.com', label: 'Meetup' },
            { value: 'eventbrite.com', label: 'Eventbrite' },
            { value: 'lu.ma', label: 'Luma' },
            { value: 'sessionize.com', label: 'Sessionize (CFP)' },
            { value: 'papercall.io', label: 'Papercall (CFP)' },
        ],
        meetupsPresets: [
            { label: 'Product + London', platform: 'meetup.com', keywords: 'product management', location: 'London', eventType: '', extra: '' },
            { label: 'Dev meetups', platform: 'meetup.com', keywords: 'software development', location: '', eventType: 'meetup', extra: '' },
            { label: 'Tech conferences 2026', platform: 'eventbrite.com', keywords: 'tech conference', location: '', eventType: 'conference', extra: '2026' },
            { label: 'Virtual webinars', platform: 'eventbrite.com', keywords: 'webinar', location: 'virtual', eventType: 'webinar', extra: '' },
            { label: 'Open CFPs', platform: 'sessionize.com', keywords: '', location: '', eventType: 'call for speakers', extra: '' },
            { label: 'Papercall CFPs', platform: 'papercall.io', keywords: 'software', location: '', eventType: 'call for speakers', extra: '' },
        ],
        postsPhraseOptions: [
            { value: 'call for speakers', label: 'Call for speakers' },
            { value: 'CFP', label: 'CFP' },
            { value: 'speaking opportunity', label: 'Speaking opportunity' },
            { value: 'looking for a speaker', label: 'Looking for a speaker' },
            { value: 'we need a speaker', label: 'We need a speaker' },
        ],
        postsCopied: false,

        eventsPresets: [
            { label: 'Product conferences 2026', keywords: 'product management conference', extra: '2026' },
            { label: 'Tech webinars', keywords: 'software development webinar', extra: '' },
            { label: 'HR events', keywords: 'HR tech summit', extra: '' },
            { label: 'DevOps events', keywords: 'DevOps conference', extra: '' },
        ],

        postsPresets: [
            { label: 'CFP + product', topic: 'product management', phrases: ['call for speakers', 'CFP'], extra: '' },
            { label: 'Speaking + tech', topic: 'software engineering', phrases: ['speaking opportunity', 'looking for a speaker'], extra: '' },
            { label: 'CFP + HR', topic: 'HR', phrases: ['call for speakers'], extra: 'conference' },
        ],

        appendDateParam(url, dateRange) {
            if (!dateRange) return url;
            const sep = url.includes('?') ? '&' : '?';
            return url + sep + 'tbs=' + encodeURIComponent(dateRange);
        },

        get eventsSearchUrl() {
            const k = this.events.keywords.trim();
            const e = this.events.extra.trim();
            if (!k) return '';
            const q = ['site:linkedin.com/events', k];
            if (e) q.push(e);
            const base = 'https://www.google.com/search?q=' + encodeURIComponent(q.join(' '));
            return this.appendDateParam(base, this.events.dateRange);
        },

        get postsSearchUrl() {
            const t = this.posts.topic.trim();
            if (!t || this.posts.phrases.length === 0) return '';
            const parts = ['site:linkedin.com', t, ...this.posts.phrases];
            if (this.posts.extra.trim()) parts.push(this.posts.extra.trim());
            const base = 'https://www.google.com/search?q=' + encodeURIComponent(parts.join(' '));
            return this.appendDateParam(base, this.posts.dateRange);
        },

        get meetupsSearchQueryParts() {
            const m = this.meetups;
            const parts = [];
            if (m.keywords.trim()) parts.push(m.keywords.trim());
            if (m.location.trim()) parts.push(m.location.trim());
            if (m.eventType.trim()) parts.push(m.eventType.trim());
            if (m.extra.trim()) parts.push(m.extra.trim());
            return parts;
        },

        get meetupsSearchQueryReady() {
            return this.meetupsSearchQueryParts.length > 0;
        },

        getMeetupsUrlForPlatform(platform) {
            const parts = this.meetupsSearchQueryParts;
            if (parts.length === 0) return '';
            const site = 'site:' + platform;
            const q = [site, ...parts];
            const base = 'https://www.google.com/search?q=' + encodeURIComponent(q.join(' '));
            return this.appendDateParam(base, this.meetups.dateRange);
        },

        get meetupsSearchUrl() {
            if (!this.meetupsSearchQueryReady) return '';
            return this.getMeetupsUrlForPlatform(this.meetups.platform);
        },

        openMeetupsInNewTabs() {
            if (!this.meetupsSearchQueryReady || this.meetups.platformsToOpen.length === 0) return;
            this.meetups.platformsToOpen.forEach(platform => {
                const url = this.getMeetupsUrlForPlatform(platform);
                if (url) window.open(url, '_blank', 'noopener');
            });
        },

        copyEventsUrl() {
            if (!this.eventsSearchUrl) return;
            navigator.clipboard.writeText(this.eventsSearchUrl).then(() => {
                this.eventsCopied = true;
                setTimeout(() => this.eventsCopied = false, 2000);
            });
        },

        copyPostsUrl() {
            if (!this.postsSearchUrl) return;
            navigator.clipboard.writeText(this.postsSearchUrl).then(() => {
                this.postsCopied = true;
                setTimeout(() => this.postsCopied = false, 2000);
            });
        },

        copyMeetupsUrl() {
            if (!this.meetupsSearchUrl) return;
            navigator.clipboard.writeText(this.meetupsSearchUrl).then(() => {
                this.meetupsCopied = true;
                setTimeout(() => this.meetupsCopied = false, 2000);
            });
        },

        applyEventsPreset(p) {
            this.events = { keywords: p.keywords, extra: p.extra || '', dateRange: p.dateRange !== undefined ? p.dateRange : 'qdr:y' };
        },

        applyPostsPreset(p) {
            this.posts = { topic: p.topic, phrases: [...(p.phrases || [])], extra: p.extra || '', dateRange: p.dateRange !== undefined ? p.dateRange : 'qdr:y' };
        },

        applyMeetupsPreset(p) {
            this.meetups = {
                platform: p.platform || 'meetup.com',
                keywords: p.keywords || '',
                location: p.location || '',
                eventType: p.eventType || '',
                extra: p.extra || '',
                dateRange: p.dateRange !== undefined ? p.dateRange : 'qdr:y',
                platformsToOpen: this.meetups.platformsToOpen || [],
            };
        },
    };
}
</script>
@endpush
