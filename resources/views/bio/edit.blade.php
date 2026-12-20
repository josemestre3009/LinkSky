@php
    use App\Support\BioThemes;
    use App\Support\BioSocial;

    $design = BioThemes::resolve($page?->theme);
    $s = $page?->settings ?? [];
    $avatar = (array) ($s['avatar'] ?? ['display' => true, 'style' => 'circle']);
    $seo = (array) ($s['seo'] ?? []);
    $hasPassword = ! empty($s['password']);
    $canBrand = app(\App\Services\Billing\PlanGate::class)->allows(auth()->user(), 'white_label');
    $bg = $design['bg'];
    $btn = $design['button'];
    $hl = $design['headerLayout'];
    $initial = [
        'design' => $design,
        'settings' => $s,
        'social' => $page?->social_links ?? [],
        // Spread the whole content so every field (phone, email, image, query, date, ...) round-trips.
        'blocks' => $page ? $page->blocks->map(fn ($b) => array_merge(['type' => $b->type], (array) $b->content))->all() : [],
    ];
    $blockIcons = [
        'link' => '<path d="M9 17H7A5 5 0 0 1 7 7h2"/><path d="M15 7h2a5 5 0 1 1 0 10h-2"/><line x1="8" x2="16" y1="12" y2="12"/>',
        'featured' => '<path d="m12 2 3 6.5 7 .6-5.3 4.6 1.6 6.8L12 17l-6.2 3.5 1.6-6.8L2 9.1l7-.6z"/>',
        'heading' => '<path d="M6 4v16M18 4v16M6 12h12"/>',
        'text' => '<path d="M4 6h16M4 12h16M4 18h10"/>',
        'image' => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/>',
        'video' => '<rect x="2" y="6" width="14" height="12" rx="2"/><path d="m22 8-6 4 6 4z"/>',
        'embed' => '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="m8 21 8 0M12 17v4"/><path d="m10 8 4 2.5-4 2.5z"/>',
        'map' => '<path d="M9 18 3 21V6l6-3 6 3 6-3v15l-6 3-6-3z"/><path d="M9 3v15M15 6v15"/>',
        'countdown' => '<circle cx="12" cy="13" r="8"/><path d="M12 9v4l2 2M9 2h6"/>',
        'faq' => '<circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 1 1 4.4 2.6c-.9.5-1.5 1-1.5 2.4"/><path d="M12 17h.01"/>',
        'product' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'newsletter' => '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
        'contact' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'rss' => '<path d="M4 11a9 9 0 0 1 9 9"/><path d="M4 4a16 16 0 0 1 16 16"/><circle cx="5" cy="19" r="1"/>',
        'tagline' => '<path d="M3 21c3-1 5-3 5-6V5a2 2 0 0 1 2-2h2M14 21c3-1 5-3 5-6V5a2 2 0 0 1 2-2"/>',
        'html' => '<path d="m8 3-5 9 5 9M16 3l5 9-5 9M14 4l-4 16"/>',
        'vcard' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M15 8h3M15 12h3M7 16h10"/>',
        'carousel' => '<rect x="7" y="5" width="10" height="14" rx="2"/><path d="M4 8v8M20 8v8"/>',
        'chat' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 10h.01M12 10h.01M16 10h.01"/>',
        'paypal' => '<path d="M7 11h9a4 4 0 0 0 0-8H8L5 21h4l1-6"/>',
        'audio' => '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
        'pdf' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/>',
        'videofile' => '<rect x="2" y="2" width="20" height="20" rx="2.5"/><path d="m10 8 6 4-6 4z"/>',
        'spacer' => '<path d="M12 3v18M8 7l4-4 4 4M8 17l4 4 4-4"/>',
        'gallery' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'apps' => '<rect x="5" y="2" width="14" height="20" rx="3"/><path d="M11 18h2"/>',
        'testimonial' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/><path d="M8 9h6M8 13h4"/>',
        'divider' => '<path d="M5 12h14"/>',
        'phone' => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
        'email' => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
        'whatsapp' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
    ];
    // Categorised block palette: [key, label, color] — colour drives a tinted icon chip.
    // A 'logo:name' colour renders the real brand logo from public/vendor/social instead.
    $blockCats = [
        'Basics' => [['link', 'Link', '#0ea5e9'], ['featured', 'Featured', '#f59e0b'], ['heading', 'Heading', '#475569'], ['text', 'Text', '#475569'], ['tagline', 'Tagline', '#14b8a6'], ['image', 'Image', '#10b981'], ['divider', 'Divider', '#94a3b8'], ['spacer', 'Spacer', '#94a3b8']],
        'Media' => [['video', 'Video', '#ef4444'], ['embed', 'Embed', '#10b981'], ['audio', 'Audio', '#f97316'], ['videofile', 'Video file', '#ef4444'], ['pdf', 'PDF', '#dc2626'], ['carousel', 'Carousel', '#0ea5e9'], ['gallery', 'Gallery', '#0ea5e9']],
        'Commerce & forms' => [['product', 'Product', '#10b981'], ['paypal', 'PayPal', 'logo:paypal'], ['apps', 'App buttons', '#0f172a'], ['newsletter', 'Newsletter', '#f59e0b'], ['contact', 'Contact form', '#0ea5e9']],
        'Contact' => [['phone', 'Phone', '#10b981'], ['email', 'Email', '#0ea5e9'], ['whatsapp', 'WhatsApp', 'logo:whatsapp'], ['vcard', 'vCard', '#475569']],
        'Widgets' => [['map', 'Map', '#10b981'], ['countdown', 'Countdown', '#f59e0b'], ['faq', 'FAQ', '#14b8a6'], ['testimonial', 'Testimonial', '#f59e0b'], ['rss', 'RSS feed', '#f97316'], ['html', 'HTML', '#475569'], ['chat', 'Live chat', '#10b981']],
    ];
    $tabBtn = 'flex items-center justify-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold transition aria-pressed:bg-brand-600 aria-pressed:text-white text-slate-500 hover:bg-slate-100';
    $segBtn = 'flex-1 rounded-md border border-slate-200 px-3 py-1.5 text-sm font-medium text-slate-600 transition aria-pressed:bg-brand-50 aria-pressed:text-brand-700 aria-pressed:ring-1 aria-pressed:ring-brand-500/30';
@endphp

<x-app-layout :title="$page ? 'Edit bio page' : 'Create bio page'">
    <x-slot:header>{{ $page ? 'Edit bio page' : 'Create bio page' }}</x-slot:header>

    @if (session('status'))<div class="mb-5 rounded-lg bg-brand-50 px-4 py-3 text-sm text-brand-700">{{ session('status') }}</div>@endif
    @if (session('error'))<div class="mb-5 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800">{{ session('error') }}</div>@endif

    <script type="application/json" id="bio-initial">{!! json_encode($initial, JSON_HEX_TAG | JSON_HEX_APOS) !!}</script>
    <script type="application/json" id="bio-templates">{!! json_encode(BioThemes::templates(), JSON_HEX_TAG | JSON_HEX_APOS) !!}</script>
    @php
        $bioJsTranslations = collect([
            'Button label', 'Title', 'Destination URL', 'Image URL', 'Heading text', 'Paragraph text', 'Alt text (optional)',
            'Button label (optional)', 'Phone number', 'Email address', 'Phone (with country code)', 'Pre-filled message (optional)',
            'YouTube or Vimeo URL', 'Address or place name', 'Label (optional)', 'Target date & time', 'Heading (optional)',
            'One per line: Question | Answer', 'Product name', 'Price (e.g. $29)', 'Buy / link URL', 'Short description',
            'Heading (e.g. Join my list)', 'Button label (default: Subscribe)', 'Heading (e.g. Get in touch)',
            'Button label (default: Send message)', 'RSS or Atom feed URL', 'Items to show (default 5)', 'A short headline or quote',
            'Custom HTML (scripts and unsafe tags are removed)', 'Full name', 'Company (optional)', 'Job title (optional)', 'Phone',
            'Email', 'Website (optional)', 'One image URL per line', 'Provider', 'Property / widget ID', 'Amount (optional)',
            'Button label (default: Pay with PayPal)', 'Title (optional)', 'Audio file URL', 'Button label (default: View PDF)',
            'PDF file URL', 'Video file URL', 'Small', 'Medium', 'Large', 'Height', 'One image URL per line (2-column grid)',
            'App Store URL', 'Google Play URL', 'Quote', 'Author name', 'Author photo URL (optional)', 'Link', 'Featured link',
            'Heading', 'Text', 'Image', 'Divider', 'WhatsApp', 'Video', 'Embed', 'Map', 'Countdown', 'Product', 'Newsletter',
            'Contact form', 'RSS feed', 'Tagline', 'Carousel', 'Live chat', 'Audio', 'Video file', 'Spacer', 'Gallery', 'App buttons',
            'Testimonial', 'No blocks yet. Add one below.', 'Upload image instead', 'Upload images', 'Upload file instead',
            'Move up', 'Move down', 'Remove', 'No platforms found.', 'Preview unavailable. Reload the page and try again.',
        ])->mapWithKeys(fn ($text) => [$text => __($text)]);
    @endphp
    <script type="application/json" id="bio-translations">{!! json_encode($bioJsTranslations, JSON_HEX_TAG | JSON_HEX_APOS) !!}</script>

    <div id="bio-builder" data-preview-url="{{ route('bio.preview', [], false) }}" data-upload-url="{{ route('bio.upload', [], false) }}" data-upload-file-url="{{ route('bio.upload-file', [], false) }}" class="grid gap-6 lg:grid-cols-[1fr_390px]">
        {{-- ====== left: form ====== --}}
        <form method="POST" action="{{ $page ? route('bio.update', $page) : route('bio.store') }}" class="space-y-5">
            @csrf
            @if ($page) @method('PUT') @endif
            <input type="hidden" name="design" id="bio-field-design">
            <input type="hidden" name="settings" id="bio-field-settings">
            <input type="hidden" name="social" id="bio-field-social">
            <input type="hidden" name="blocks" id="bio-field-blocks">

            @if (! $page && request()->boolean('onboarding'))
                <div class="rounded-2xl border border-brand-200 bg-gradient-to-r from-brand-50 to-violet-50 p-5">
                    <div class="flex items-start gap-3"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-bold text-white">1</span><div><h2 class="font-semibold text-slate-900">{{ __('Welcome! Create your first Bio page') }}</h2><p class="mt-1 text-sm text-slate-600">{{ __('Choose your address, add your profile and links, then publish. You can change everything later.') }}</p></div></div>
                </div>
            @endif

            {{-- page bar --}}
            <div class="lf-card grid gap-4 p-5 sm:grid-cols-2">
                <div>
                    <label class="lf-label" for="bio-slug">{{ __('Handle') }}</label>
                    <div class="flex">
                        <span class="inline-flex items-center rounded-l-lg border border-r-0 border-slate-300 bg-slate-50 px-3 text-sm text-slate-500">{{ request()->getHost() }}/</span>
                        <input id="bio-slug" name="slug" value="{{ old('slug', $page?->slug) }}" required class="block w-full rounded-r-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/25 focus:outline-none" placeholder="{{ __('yourname') }}">
                    </div>
                    @error('slug')<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="lf-label" for="bio-title">{{ __('Display name') }}</label>
                    <input id="bio-title" name="title" value="{{ old('title', $page?->title) }}" class="lf-input" placeholder="{{ __('Your name or brand') }}">
                </div>

                @if ($aiEnabled ?? false)
                    <div class="sm:col-span-2" data-ai-bio data-ai-bio-url="{{ route('ai.bio-copy') }}">
                        <div class="flex flex-col gap-2 rounded-xl border border-spark-200 bg-spark-50/60 p-3 sm:flex-row sm:items-center">
                            <input type="text" data-ai-bio-topic maxlength="200" class="lf-input flex-1 bg-white" placeholder="{{ __('Describe yourself, e.g. travel photographer in Bali') }}">
                            <button type="button" data-ai-bio-trigger
                                    class="inline-flex shrink-0 items-center justify-center gap-1.5 rounded-lg border border-spark-300 bg-white px-3 py-2 text-xs font-semibold text-spark-700 transition hover:bg-spark-100 disabled:cursor-not-allowed disabled:opacity-60">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 4.8L18.7 9l-4.8 1.9L12 15.7 10.1 10.9 5.3 9l4.8-1.2L12 3z"/><path d="M19 14l.8 2.2L22 17l-2.2.8L19 20l-.8-2.2L16 17l2.2-.8L19 14z"/></svg>
                                <span data-ai-bio-label>{{ __('Write with AI') }}</span>
                                <span class="font-normal text-spark-500">· {{ (int) config('linkforge.ai.cost.alias', 1) }} credit</span>
                            </button>
                        </div>
                        <p data-ai-bio-error class="mt-1.5 hidden text-xs text-red-600"></p>
                        <p data-ai-bio-hint class="mt-1.5 hidden text-xs text-slate-500"></p>
                    </div>

                    <script>
                        (function () {
                            var root = document.querySelector('[data-ai-bio]');
                            if (!root || root.dataset.bound) return;
                            root.dataset.bound = '1';

                            var btn = root.querySelector('[data-ai-bio-trigger]');
                            var label = root.querySelector('[data-ai-bio-label]');
                            var topic = root.querySelector('[data-ai-bio-topic]');
                            var err = root.querySelector('[data-ai-bio-error]');
                            var hint = root.querySelector('[data-ai-bio-hint]');
                            var meta = document.querySelector('meta[name="csrf-token"]');
                            var token = meta ? meta.getAttribute('content') : '';

                            function setField(id, value) {
                                var f = document.getElementById(id);
                                if (f && value) { f.value = value; f.dispatchEvent(new Event('input', { bubbles: true })); }
                            }

                            btn.addEventListener('click', function () {
                                var t = (topic.value || '').trim();
                                err.classList.add('hidden'); hint.classList.add('hidden');
                                if (!t) { err.textContent = @json(__('Describe yourself or your page first.')); err.classList.remove('hidden'); topic.focus(); return; }

                                btn.disabled = true; label.textContent = @json(__('Writing'));

                                fetch(root.dataset.aiBioUrl, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json', 'Accept': 'application/json',
                                        'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest'
                                    },
                                    body: JSON.stringify({ topic: t })
                                }).then(function (r) {
                                    return r.json().then(function (d) { return { ok: r.ok, body: d }; });
                                }).then(function (res) {
                                    if (!res.ok) { throw new Error(res.body.message || 'Could not write copy.'); }
                                    setField('bio-title', res.body.display_name);
                                    setField('bio-description', res.body.bio);
                                    if (res.body.headline) { hint.textContent = @json(__('Suggested tagline:')) + ' ' + res.body.headline; hint.classList.remove('hidden'); }
                                }).catch(function (e) {
                                    err.textContent = e.message || @json(__('The AI service is unavailable right now.')); err.classList.remove('hidden');
                                }).finally(function () {
                                    btn.disabled = false; label.textContent = @json(__('Write with AI'));
                                });
                            });
                        })();
                    </script>
                @endif

                <label class="flex items-center gap-2 text-sm text-slate-600 sm:col-span-2">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page?->is_published)) class="h-4 w-4 rounded border-slate-300 text-brand-600">
                    {{ __('Published (publicly visible)') }}
                </label>
            </div>

            {{-- tabs --}}
            <div class="grid grid-cols-4 gap-2 rounded-xl bg-white p-1.5 shadow-sm ring-1 ring-slate-200">
                <button type="button" data-tab-btn="content" aria-pressed="true" class="{{ $tabBtn }}">{{ __('Content') }}</button>
                <button type="button" data-tab-btn="social" aria-pressed="false" class="{{ $tabBtn }}">{{ __('Social') }}</button>
                <button type="button" data-tab-btn="design" aria-pressed="false" class="{{ $tabBtn }}">{{ __('Design') }}</button>
                <button type="button" data-tab-btn="settings" aria-pressed="false" class="{{ $tabBtn }}">{{ __('Settings') }}</button>
            </div>

            {{-- CONTENT --}}
            <div data-tab="content">
                <div class="lf-card p-5">
                    <h3 class="text-sm font-semibold text-slate-900">{{ __('Blocks') }}</h3>
                    <div id="bio-blocks-list" class="mt-4 space-y-3"></div>
                    <p class="mt-5 mb-3 text-xs font-medium text-slate-400">{{ __('Add a block') }}</p>
                    <div class="space-y-4">
                        @foreach ($blockCats as $catName => $catBlocks)
                            <div>
                                <p class="mb-2 text-[11px] font-semibold tracking-wide text-slate-400 uppercase">{{ $catName }}</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($catBlocks as [$t, $l, $c])
                                        @php $isLogo = str_starts_with($c, 'logo:'); @endphp
                                        <button type="button" data-add-block="{{ $t }}" class="group inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white py-1.5 pr-3 pl-1.5 text-sm font-medium text-slate-700 transition hover:border-brand-400 hover:bg-brand-50 hover:shadow-sm">
                                            <span class="flex h-6 w-6 items-center justify-center rounded-md" @unless($isLogo) style="background-color:{{ $c }}1f" @endunless>
                                                @if ($isLogo)
                                                    <img src="{{ asset('vendor/social/'.substr($c, 5).'.svg') }}" alt="" class="h-4 w-4">
                                                @else
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="{{ $c }}" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">{!! $blockIcons[$t] ?? '' !!}</svg>
                                                @endif
                                            </span>
                                            {{ $l }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- SOCIAL --}}
            @php $socialOptions = collect(BioSocial::options())->map(fn ($label, $k) => ['key' => $k, 'label' => $label, 'icon' => BioSocial::iconUrl($k)])->values()->all(); @endphp
            <script type="application/json" id="bio-social-options-data">{!! json_encode($socialOptions, JSON_HEX_TAG | JSON_HEX_APOS) !!}</script>
            <div data-tab="social" class="hidden">
                <div class="lf-card p-5">
                    <h3 class="text-sm font-semibold text-slate-900">{{ __('Social links') }}</h3>
                    <div id="bio-social-list" class="mt-4 space-y-2"></div>

                    {{-- Searchable platform picker --}}
                    <div class="relative mt-3" id="bio-social-picker">
                        <button type="button" id="bio-social-toggle" class="flex w-full items-center justify-between rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                            <span class="flex items-center gap-2">
                                <svg class="h-4 w-4 text-brand-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                                Add a social link
                            </span>
                            <svg class="h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div id="bio-social-panel" class="absolute z-30 mt-1 hidden w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                            <div class="border-b border-slate-100 p-2">
                                <input type="text" id="bio-social-search" autocomplete="off" placeholder="{{ __('Search platforms...') }}" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-500/25 focus:outline-none">
                            </div>
                            <div id="bio-social-options" class="max-h-64 overflow-y-auto p-1"></div>
                        </div>
                    </div>

                    <label class="mt-5 block text-xs text-slate-500" data-settings-pane>Icon position
                        <select id="bio-social-position" class="lf-input mt-1">
                            @foreach (['top' => 'Below header', 'bottom' => 'Bottom of page', 'off' => 'Hidden'] as $k => $l)
                                <option value="{{ $k }}" @selected(($s['social_position'] ?? 'top') === $k)>{{ $l }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </div>

            {{-- DESIGN --}}
            <div data-tab="design" class="hidden" data-design-pane>
                <div class="lf-card overflow-hidden">
                    <div class="border-b border-slate-200 bg-slate-50/70 p-2">
                        <nav class="grid grid-cols-5 gap-1" aria-label="{{ __('Design sections') }}">
                            @foreach ([['templates', '1', 'Templates'], ['header', '2', 'Header'], ['typography', '3', 'Typography'], ['background', '4', 'Background'], ['buttons', '5', 'Buttons']] as [$section, $step, $label])
                                <button type="button" data-design-step="{{ $section }}" aria-pressed="{{ $section === 'templates' ? 'true' : 'false' }}" class="group flex min-w-0 flex-col items-center gap-1 rounded-lg px-1 py-2 text-[10px] font-medium text-slate-500 transition hover:bg-white hover:text-slate-700 aria-pressed:bg-white aria-pressed:text-brand-700 aria-pressed:shadow-sm sm:flex-row sm:justify-center sm:text-xs">
                                    <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-slate-200 text-[10px] font-bold group-aria-pressed:bg-brand-600 group-aria-pressed:text-white">{{ $step }}</span>
                                    <span class="truncate">{{ __($label) }}</span>
                                </button>
                            @endforeach
                        </nav>
                    </div>

                    <div class="p-5" data-design-section="templates">
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">{{ __('Premium templates') }}</h3>
                        <p class="mb-3 text-xs text-slate-400">{{ __('Choose a complete style, then customize every detail below.') }}</p>
                        <div class="grid grid-cols-2 gap-4">
                            @foreach (BioThemes::templates() as $i => $t)
                                @php $tb = $t['bg']; $preview = $tb['type'] === 'gradient' ? "linear-gradient({$tb['gradAngle']}deg,{$tb['gradStart']},{$tb['gradStop']})" : ($tb['type'] === 'color' ? $tb['color'] : '#0f172a'); @endphp
                                <button type="button" data-template-index="{{ $i }}" class="group overflow-hidden rounded-2xl border border-slate-200 bg-white p-2.5 text-left transition hover:-translate-y-0.5 hover:border-brand-400 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-brand-500/30">
                                    <span class="mx-auto flex h-44 w-full max-w-36 flex-col overflow-hidden rounded-[22px] border-[3px] border-slate-900/70 px-3 shadow-inner" style="background:{{ $preview }};color:{{ $t['textColor'] }};font-family:{{ BioThemes::fontFamily($t['font']) }}">
                                        @if ($t['headerLayout'] === 'banner')<span class="-mx-3 mb-2 h-11 bg-white/20"></span>@endif
                                        <span class="{{ $t['headerLayout'] === 'row' ? 'mt-4 flex items-center gap-2 text-left' : '-mt-5 flex flex-col items-center text-center' }}">
                                            <span class="block h-9 w-9 shrink-0 rounded-full border-2 border-white/70 bg-white/60 shadow-sm"></span>
                                            <span><span class="block text-[9px] font-bold">Alex Morgan</span><span class="block text-[6px] opacity-70">@creator</span></span>
                                        </span>
                                        <span class="mt-2 text-center text-[6px] opacity-75">{{ __('Creator · Designer · Ideas') }}</span>
                                        @foreach ([__('My portfolio'), __('Latest video'), __('Contact me')] as $label)<span class="mt-2 block h-5 w-full px-1 text-center text-[6px] leading-5 {{ $t['button']['shadow'] === 'lg' ? 'shadow-md' : ($t['button']['shadow'] === 'sm' ? 'shadow-sm' : '') }}" style="background:{{ $t['button']['style'] === 'outline' ? 'transparent' : $t['button']['color'] }};color:{{ $t['button']['textColor'] }};border:{{ $t['button']['style'] === 'outline' ? '1px solid '.$t['button']['color'] : '0' }};border-radius:{{ $t['button']['shape'] === 'pill' ? '999px' : ($t['button']['shape'] === 'square' ? '2px' : '6px') }}">{{ $label }}</span>@endforeach
                                    </span>
                                    <span class="mt-2 block text-center text-xs font-semibold text-slate-700">{{ __($t['name']) }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="hidden p-5" data-design-section="header">
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">{{ __('Header layout') }}</h3>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach (['classic' => 'Centered', 'banner' => 'Banner', 'row' => 'Row'] as $k => $l)
                                <button type="button" data-header="{{ $k }}" aria-pressed="{{ $hl === $k ? 'true' : 'false' }}" class="rounded-xl border border-slate-200 p-2 text-center text-xs font-medium text-slate-600 transition aria-pressed:border-brand-500 aria-pressed:bg-brand-50 aria-pressed:text-brand-700 aria-pressed:ring-1 aria-pressed:ring-brand-500/30">
                                    <span class="relative mx-auto mb-2 block h-20 w-full overflow-hidden rounded-lg border border-slate-200 bg-white">
                                        @if($k === 'banner')<span class="block h-8 bg-gradient-to-r from-brand-300 to-violet-300"></span>@endif
                                        <span class="{{ $k === 'row' ? 'absolute left-2 top-4 flex items-center gap-2' : 'absolute left-1/2 top-3 flex -translate-x-1/2 flex-col items-center' }} {{ $k === 'banner' ? '!top-5' : '' }}"><span class="h-6 w-6 rounded-full border-2 border-white bg-slate-400 shadow"></span><span class="mt-1 h-1.5 w-10 rounded bg-slate-400"></span></span>
                                        <span class="absolute bottom-2 left-2 right-2 h-2 rounded bg-slate-200"></span>
                                    </span>
                                    {{ __($l) }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="hidden p-5" data-design-section="typography">
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">{{ __('Typography') }}</h3>
                        <select id="bio-font" class="sr-only">@foreach (BioThemes::fontOptions() as $k => $l)<option value="{{ $k }}" @selected($design['font'] === $k)>{{ $l }}</option>@endforeach</select>
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                            @foreach (BioThemes::fontOptions() as $k => $l)
                                <button type="button" data-design-select="bio-font" data-value="{{ $k }}" aria-pressed="{{ $design['font'] === $k ? 'true' : 'false' }}" class="rounded-xl border border-slate-200 bg-white p-3 text-left transition hover:border-brand-300 aria-pressed:border-brand-500 aria-pressed:bg-brand-50 aria-pressed:ring-1 aria-pressed:ring-brand-500/30" style="font-family:{{ BioThemes::fontFamily($k) }}">
                                    <span class="block text-2xl font-semibold leading-none text-slate-900">Aa</span><span class="mt-2 block truncate text-xs font-semibold text-slate-700">{{ $l }}</span><span class="mt-1 block text-[10px] text-slate-400">{{ __('Create. Share. Grow.') }}</span>
                                </button>
                            @endforeach
                        </div>
                        <label class="mt-4 block text-xs text-slate-500">{{ __('Text color') }} <span class="mt-1 flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3"><input type="color" id="bio-textcolor" value="{{ $design['textColor'] }}" data-color-picker class="h-11 w-11 shrink-0 cursor-pointer rounded-full border-0 bg-transparent p-0"><span><span class="block text-xs font-medium text-slate-700">{{ __('Choose color') }}</span><output data-color-value class="font-mono text-xs uppercase text-slate-400">{{ $design['textColor'] }}</output></span></span></label>
                    </div>

                    <div class="hidden p-5" data-design-section="background">
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">{{ __('Background') }}</h3>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach (['color' => 'Solid', 'gradient' => 'Gradient', 'image' => 'Image'] as $k => $l)
                                <button type="button" data-bgtype="{{ $k }}" aria-pressed="{{ $bg['type'] === $k ? 'true' : 'false' }}" class="rounded-xl border border-slate-200 bg-white p-2 text-center text-xs font-medium text-slate-600 transition hover:border-brand-300 aria-pressed:border-brand-500 aria-pressed:bg-brand-50 aria-pressed:text-brand-700 aria-pressed:ring-1 aria-pressed:ring-brand-500/30"><span class="relative mb-2 block h-16 overflow-hidden rounded-lg border border-slate-200 {{ $k === 'color' ? 'bg-brand-500' : ($k === 'gradient' ? 'bg-gradient-to-br from-cyan-400 via-brand-500 to-fuchsia-500' : 'bg-gradient-to-br from-sky-200 to-emerald-100') }}">@if($k === 'image')<svg class="absolute inset-0 m-auto h-9 w-9 text-emerald-700/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m3 16 5-5 4 4 2-2 7 7"/><circle cx="16" cy="7" r="2"/><rect x="3" y="3" width="18" height="18" rx="2"/></svg>@endif</span>{{ __($l) }}</button>
                            @endforeach
                        </div>
                        <div data-bg-color-fields class="mt-3 @if($bg['type'] !== 'color') hidden @endif">
                            <label class="text-xs text-slate-500">{{ __('Color') }} <span class="mt-1 flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3"><input type="color" id="bio-bg-color" value="{{ $bg['color'] ?? '#f8fafc' }}" data-color-picker class="h-11 w-11 cursor-pointer border-0 bg-transparent p-0"><span><span class="block text-xs font-medium text-slate-700">{{ __('Choose color') }}</span><output data-color-value class="font-mono text-xs uppercase text-slate-400">{{ $bg['color'] ?? '#f8fafc' }}</output></span></span></label>
                        </div>
                        <div data-bg-gradient-fields class="mt-3 grid gap-3 sm:grid-cols-3 @if($bg['type'] !== 'gradient') hidden @endif">
                            @foreach ([['bio-grad-start', __('Start'), $bg['gradStart'] ?? '#10b981'], ['bio-grad-stop', __('Stop'), $bg['gradStop'] ?? '#0f766e']] as [$id, $label, $value])<label class="text-xs text-slate-500">{{ $label }} <span class="mt-1 flex items-center gap-2 rounded-xl border border-slate-200 bg-white p-2"><input type="color" id="{{ $id }}" value="{{ $value }}" data-color-picker class="h-9 w-9 cursor-pointer border-0 bg-transparent p-0"><output data-color-value class="font-mono text-[11px] uppercase text-slate-500">{{ $value }}</output></span></label>@endforeach
                            <label class="text-xs text-slate-500">{{ __('Angle') }} <span class="mt-1 block rounded-xl border border-slate-200 bg-white px-3 py-2"><output id="bio-grad-angle-value" class="block text-center text-xs font-semibold text-slate-600">{{ $bg['gradAngle'] ?? 160 }}°</output><input type="range" id="bio-grad-angle" min="0" max="360" value="{{ $bg['gradAngle'] ?? 160 }}" class="mt-1 block w-full accent-brand-600"></span></label>
                        </div>
                        <div data-bg-image-fields class="mt-3 @if($bg['type'] !== 'image') hidden @endif">
                            <label class="text-xs text-slate-500" for="bio-bg-image">{{ __('Background image') }}</label>
                            <div class="mt-1 flex gap-2">
                                <input type="url" id="bio-bg-image" value="{{ $bg['image'] ?? '' }}" class="lf-input" placeholder="{{ __('Paste URL or upload') }}">
                                <button type="button" data-upload-target="bio-bg-image" class="shrink-0 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">{{ __('Upload') }}</button>
                            </div>
                        </div>
                    </div>

                    <div class="hidden p-5" data-design-section="buttons">
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">{{ __('Buttons') }}</h3>
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach ([['bio-btn-color', __('Button color'), $btn['color']], ['bio-btn-textcolor', __('Text color'), $btn['textColor']]] as [$id, $label, $value])<label class="text-xs text-slate-500">{{ $label }} <span class="mt-1 flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3"><input type="color" id="{{ $id }}" value="{{ $value }}" data-color-picker class="h-11 w-11 cursor-pointer border-0 bg-transparent p-0"><span><span class="block text-xs font-medium text-slate-700">{{ __('Choose color') }}</span><output data-color-value class="font-mono text-xs uppercase text-slate-400">{{ $value }}</output></span></span></label>@endforeach
                            @foreach ([['bio-btn-style', __('Style'), ['fill' => __('Fill'), 'soft' => __('Soft'), 'outline' => __('Outline')], $btn['style']], ['bio-btn-shape', __('Shape'), ['rounded' => __('Rounded'), 'pill' => __('Pill'), 'square' => __('Square')], $btn['shape']], ['bio-btn-shadow', __('Shadow'), ['none' => __('None'), 'sm' => __('Soft'), 'lg' => __('Large')], $btn['shadow']]] as [$id, $label, $options, $selected])
                                <fieldset class="sm:col-span-2"><legend class="mb-2 text-xs font-medium text-slate-600">{{ $label }}</legend><select id="{{ $id }}" class="sr-only">@foreach($options as $k => $l)<option value="{{ $k }}" @selected($selected === $k)>{{ $l }}</option>@endforeach</select><div class="grid grid-cols-3 gap-2">@foreach($options as $k => $l)<button type="button" data-design-select="{{ $id }}" data-value="{{ $k }}" aria-pressed="{{ $selected === $k ? 'true' : 'false' }}" class="rounded-xl border border-slate-200 bg-white p-3 text-xs font-medium text-slate-600 transition hover:border-brand-300 aria-pressed:border-brand-500 aria-pressed:bg-brand-50 aria-pressed:text-brand-700 aria-pressed:ring-1 aria-pressed:ring-brand-500/30"><span class="mx-auto mb-3 flex h-10 w-full items-center justify-center bg-brand-500/90 text-[9px] font-semibold text-white {{ $id === 'bio-btn-shape' ? ($k === 'pill' ? 'rounded-full' : ($k === 'square' ? 'rounded-none' : 'rounded-lg')) : 'rounded-lg' }} {{ $id === 'bio-btn-style' && $k === 'outline' ? 'border-2 border-brand-500 bg-transparent text-brand-600' : '' }} {{ $id === 'bio-btn-style' && $k === 'soft' ? 'bg-brand-100 text-brand-700' : '' }} {{ $id === 'bio-btn-shadow' && $k === 'sm' ? 'shadow-sm' : '' }} {{ $id === 'bio-btn-shadow' && $k === 'lg' ? 'shadow-[0_8px_16px_-5px_rgba(99,102,241,.7)]' : '' }}">{{ __('My link') }}</span>{{ $l }}</button>@endforeach</div></fieldset>
                            @endforeach
                            <label class="flex items-center gap-2 self-end text-sm text-slate-600"><input type="checkbox" id="bio-btn-frosted" @checked($btn['frosted'] ?? false) class="h-4 w-4 rounded border-slate-300 text-brand-600"> {{ __('Frosted glass') }}</label>
                        </div>
                    </div>
                    <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/60 px-5 py-3">
                        <button type="button" data-design-prev class="invisible rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">{{ __('Previous') }}</button>
                        <span class="text-xs text-slate-400"><span data-design-step-number>1</span> / 5</span>
                        <button type="button" data-design-next class="rounded-lg bg-brand-600 px-3 py-2 text-xs font-semibold text-white hover:bg-brand-700">{{ __('Next') }}</button>
                    </div>
                </div>
            </div>

            {{-- SETTINGS --}}
            <div data-tab="settings" class="hidden" data-settings-pane>
                <div class="lf-card divide-y divide-slate-100">
                    <div class="p-5">
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">{{ __('Profile') }}</h3>
                            <label class="text-xs text-slate-500">{{ __('Bio / tagline') }}
                            <textarea id="bio-description" rows="2" class="lf-input mt-1" placeholder="{{ __('A short line about you') }}">{{ $s['description'] ?? '' }}</textarea>
                        </label>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            <label class="flex items-center gap-2 self-end text-sm text-slate-600"><input type="checkbox" id="bio-avatar-display" @checked($avatar['display'] ?? true) class="h-4 w-4 rounded border-slate-300 text-brand-600"> {{ __('Show avatar') }}</label>
                            <label class="text-xs text-slate-500">{{ __('Avatar style') }}
                                <select id="bio-avatar-style" class="lf-input mt-1">@foreach (['circle' => 'Circle', 'rounded' => 'Rounded', 'square' => 'Square'] as $k => $l)<option value="{{ $k }}" @selected(($avatar['style'] ?? 'circle') === $k)>{{ $l }}</option>@endforeach</select>
                            </label>
                            <div class="sm:col-span-2">
                                <label class="text-xs text-slate-500" for="bio-avatar-image">{{ __('Avatar image') }}</label>
                                <div class="mt-1 flex gap-2">
                                    <input type="url" id="bio-avatar-image" value="{{ $avatar['image'] ?? '' }}" class="lf-input" placeholder="{{ __('Paste URL or upload') }}">
                                    <button type="button" data-upload-target="bio-avatar-image" class="shrink-0 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">{{ __('Upload') }}</button>
                                </div>
                            </div>
                        </div>
                        <label class="mt-4 flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" id="bio-verified" @checked($s['verified'] ?? false) class="h-4 w-4 rounded border-slate-300 text-brand-600"> {{ __('Verified badge') }}</label>
                    </div>
                    <div class="p-5">
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">{{ __('SEO') }}</h3>
                        <div class="space-y-3">
                            <label class="block text-xs text-slate-500">{{ __('Meta title') }} <input type="text" id="bio-seo-title" value="{{ $seo['title'] ?? '' }}" class="lf-input mt-1"></label>
                            <label class="block text-xs text-slate-500">{{ __('Meta description') }} <textarea id="bio-seo-desc" rows="2" class="lf-input mt-1">{{ $seo['description'] ?? '' }}</textarea></label>
                            <label class="block text-xs text-slate-500">{{ __('Share image URL') }} <input type="url" id="bio-seo-image" value="{{ $seo['image'] ?? '' }}" class="lf-input mt-1" placeholder="https://..."></label>
                        </div>
                    </div>

                    <div class="p-5">
                        <h3 class="mb-3 text-sm font-semibold text-slate-900">{{ __('Privacy & visibility') }}</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="lf-label" for="bio_password">{{ __('Password protection') }}</label>
                                <input id="bio_password" name="bio_password" type="password" autocomplete="new-password" class="lf-input" placeholder="{{ $hasPassword ? 'Set. Leave blank to keep.' : 'No password' }}">
                                @if ($hasPassword)
                                    <label class="mt-2 flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="bio_password_remove" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-600"> {{ __('Remove password') }}</label>
                                @endif
                            </div>
                            <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" id="bio-sensitive" @checked($s['sensitive'] ?? false) class="h-4 w-4 rounded border-slate-300 text-brand-600"> {{ __('Sensitive content warning before showing the page') }}</label>
                            <label class="flex items-center gap-2 text-sm text-slate-600 {{ $canBrand ? '' : 'opacity-60' }}"><input type="checkbox" id="bio-hide-branding" @checked($s['hide_branding'] ?? false) @disabled(! $canBrand) class="h-4 w-4 rounded border-slate-300 text-brand-600"> {{ __('Hide "Powered by" branding') }} @unless($canBrand)<span class="text-xs text-slate-400">{{ __('(paid plans)') }}</span>@endunless</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('bio.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">{{ __('Cancel') }}</a>
                <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">{{ $page ? __('Save changes') : __('Create bio page') }}</button>
            </div>
        </form>

        {{-- ====== right: live preview ====== --}}
        <div class="lg:sticky lg:top-6 lg:self-start">
            <div class="lf-card p-5">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-900">{{ __('Live preview') }}</h3>
                    @if ($page)<a href="{{ url('/'.$page->slug) }}" target="_blank" rel="noopener" class="text-sm font-medium text-brand-600 hover:text-brand-700">{{ __('View bio') }}</a>@endif
                </div>
                <div class="mt-4 flex justify-center">
                    <div class="relative w-full max-w-[330px]">
                        {{-- Generic modern-phone shell: decoration only; iframe remains the real responsive viewport. --}}
                        <div class="pointer-events-none absolute -left-[3px] top-28 h-16 w-[3px] rounded-l bg-slate-700"></div>
                        <div class="pointer-events-none absolute -left-[3px] top-48 h-24 w-[3px] rounded-l bg-slate-700"></div>
                        <div class="pointer-events-none absolute -right-[3px] top-40 h-24 w-[3px] rounded-r bg-slate-700"></div>
                        <div class="relative aspect-[9/19.5] rounded-[3.15rem] bg-gradient-to-br from-slate-300 via-slate-950 to-slate-400 p-[3px] shadow-[0_24px_55px_-20px_rgba(15,23,42,.55)]">
                            <div class="relative h-full overflow-hidden rounded-[2.95rem] border-[5px] border-slate-950 bg-white ring-1 ring-inset ring-white/25">
                                <div class="pointer-events-none absolute left-1/2 top-2 z-10 h-[25px] w-[88px] -translate-x-1/2 rounded-full bg-black shadow-[0_1px_0_rgba(255,255,255,.18),0_2px_8px_rgba(0,0,0,.35)] ring-1 ring-white/10"></div>
                                <div class="pointer-events-none absolute inset-0 z-10 rounded-[2.6rem] ring-1 ring-inset ring-black/15"></div>
                                <iframe id="bio-preview-frame" class="h-full w-full border-0 bg-white" title="{{ __('Bio preview') }}"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @vite('resources/js/bio-builder.js')
</x-app-layout>
