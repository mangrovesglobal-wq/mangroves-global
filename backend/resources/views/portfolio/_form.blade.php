@php
    $val = fn ($field, $default = null) => old($field, $project?->{$field} ?? $default);
@endphp

<div class="bg-white border border-mangrove-100 rounded-2xl p-8 space-y-6">
    <h3 class="font-serif text-lg font-semibold text-mangrove-900">Basics</h3>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Project Title</label>
            <input type="text" name="title" value="{{ $val('title') }}" required placeholder="e.g. Falcon Traders Rebuild" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Category</label>
            <input type="text" name="category" value="{{ $val('category') }}" required placeholder="e.g. Branding, Web Development" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm">
        </div>
    </div>

    <div class="grid sm:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Tile Shape</label>
            <select name="shape" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm bg-white">
                <option value="square" @selected($val('shape', 'square') === 'square')>Square</option>
                <option value="tall" @selected($val('shape') === 'tall')>Tall</option>
                <option value="wide" @selected($val('shape') === 'wide')>Wide</option>
            </select>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Column</label>
            <select name="column_index" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm bg-white">
                @for ($i = 0; $i < 4; $i++)
                    <option value="{{ $i }}" @selected((int) $val('column_index', 0) === $i)>Column {{ $i + 1 }}</option>
                @endfor
            </select>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Order in Column</label>
            <input type="number" name="sort_order" value="{{ $val('sort_order', 0) }}" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm">
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Case Study Link (optional)</label>
            <input type="url" name="link" value="{{ $val('link') }}" placeholder="https://..." class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm">
        </div>
        <div class="flex items-end gap-5">
            <label class="flex items-center gap-2 border border-mangrove-100 rounded-xl px-4 py-3 text-sm h-[46px] flex-1">
                <input type="checkbox" name="feature_in_hero" value="1" @checked($val('feature_in_hero', false))>
                Float in hero
            </label>
            <label class="flex items-center gap-2 border border-mangrove-100 rounded-xl px-4 py-3 text-sm h-[46px] flex-1">
                <input type="checkbox" name="is_active" value="1" @checked($val('is_active', true))>
                Active
            </label>
        </div>
    </div>
</div>

<div class="bg-white border border-mangrove-100 rounded-2xl p-8 space-y-6">
    <h3 class="font-serif text-lg font-semibold text-mangrove-900">Cover</h3>
    <p class="text-xs text-mangrove-800/50 -mt-4">Upload a photo, or leave it blank and pick a brand tone tile below instead.</p>

    <div>
        <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Cover Image (optional)</label>
        @if ($project?->image)
            <img src="{{ Storage::url($project->image) }}" alt="" class="w-full max-w-xs h-32 object-cover rounded-xl border border-mangrove-100 mb-2">
        @endif
        <input type="file" name="image" accept="image/*" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm bg-white">
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Brand Tone (used only if no image is uploaded)</label>
        <div class="grid grid-cols-4 gap-3">
            @foreach (['ink' => '#141f1c', 'teal' => '#3a5951', 'gold' => '#d5ad75', 'sand' => '#ece5d8'] as $tone => $hex)
                <label class="flex flex-col items-center gap-2 border border-mangrove-100 rounded-xl px-3 py-3 text-xs cursor-pointer {{ $val('tone') === $tone ? 'ring-2 ring-mangrove-accent' : '' }}">
                    <input type="radio" name="tone" value="{{ $tone }}" class="sr-only" @checked($val('tone') === $tone)>
                    <span class="w-8 h-8 rounded-full border border-mangrove-100" style="background:{{ $hex }};"></span>
                    <span class="uppercase tracking-wide text-mangrove-800/70">{{ $tone }}</span>
                </label>
            @endforeach
        </div>
    </div>
</div>

{{-- ── CASE STUDY DETAILS ──────────────────────────────────────────────────── --}}
<div class="bg-white border border-mangrove-100 rounded-2xl p-8 space-y-6">
    <div>
        <h3 class="font-serif text-lg font-semibold text-mangrove-900">Case Study Content</h3>
        <p class="text-xs text-mangrove-800/50 mt-1">These fields power the individual case study page. Slug must match the URL (e.g. <code class="bg-mangrove-50 px-1 rounded">strandbio</code>).</p>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Slug <span class="text-mangrove-800/35 normal-case tracking-normal font-normal">— must match the URL path</span></label>
            <input type="text" name="slug" value="{{ $val('slug') }}" placeholder="e.g. strandbio, ettara, zaincart" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm font-mono">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Subtitle <span class="text-mangrove-800/35 normal-case tracking-normal font-normal">— shown under the hero title</span></label>
            <input type="text" name="subtitle" value="{{ $val('subtitle') }}" placeholder="A short description of the project…" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Overview / The Brief <span class="text-mangrove-800/35 normal-case tracking-normal font-normal">— main case study description</span></label>
        <textarea name="overview" rows="5" placeholder="Describe the project, the brief, and the approach…" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm resize-y">{{ $val('overview') }}</textarea>
    </div>

    <div class="grid sm:grid-cols-3 gap-5">
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Client Name</label>
            <input type="text" name="client_name" value="{{ $val('client_name') }}" placeholder="e.g. Strand Biolife" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Year</label>
            <input type="text" name="year" value="{{ $val('year') }}" placeholder="e.g. 2024" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Services Provided</label>
            <input type="text" name="services_provided" value="{{ $val('services_provided') }}" placeholder="e.g. Branding · Website · Packaging" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Hero Image <span class="text-mangrove-800/35 normal-case tracking-normal font-normal">— full-bleed hero on the case study page</span></label>
        @if ($project?->hero_image)
            <img src="{{ Storage::url($project->hero_image) }}" alt="" class="w-full max-w-sm h-40 object-cover rounded-xl border border-mangrove-100 mb-2">
        @endif
        <input type="file" name="hero_image" accept="image/*" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm bg-white">
    </div>
</div>

{{-- ── SEO ─────────────────────────────────────────────────────────────────── --}}
<div class="bg-white border border-mangrove-100 rounded-2xl p-8 space-y-6">
    <div class="flex items-start justify-between gap-4">
        <div>
            <h3 class="font-serif text-lg font-semibold text-mangrove-900">SEO</h3>
            <p class="text-xs text-mangrove-800/50 mt-1">Basic metadata for this case study page.</p>
        </div>
        @if ($project?->slug)
            <a href="{{ route('seo.edit', 'creative-work-' . $project->slug) }}"
               class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 border border-mangrove-100 rounded-full text-xs uppercase tracking-widest font-semibold text-mangrove-800/70 hover:text-mangrove-900 hover:border-mangrove-accent transition-colors">
                Full SEO Editor →
            </a>
        @endif
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Meta Title <span class="text-mangrove-800/35 normal-case tracking-normal font-normal">(50–60 characters recommended)</span></label>
        <input type="text" name="meta_title" value="{{ $val('meta_title') }}" maxlength="70"
            placeholder="e.g. Strand Biolife — Brand Identity | Mangroves Global Creative"
            class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm">
    </div>

    <div>
        <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Meta Description <span class="text-mangrove-800/35 normal-case tracking-normal font-normal">(150–160 characters recommended)</span></label>
        <textarea name="meta_description" rows="3" maxlength="200"
            placeholder="Brief summary for Google search results…"
            class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm resize-none">{{ $val('meta_description') }}</textarea>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">Focus Keyword</label>
            <input type="text" name="focus_keyword" value="{{ $val('focus_keyword') }}"
                placeholder="e.g. healthcare brand identity dubai"
                class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-mangrove-800/60 mb-2">OG Image <span class="text-mangrove-800/35 normal-case tracking-normal font-normal">1200×630 px</span></label>
            @if ($project?->og_image)
                <img src="{{ Storage::url($project->og_image) }}" alt="" class="w-full max-w-xs h-24 object-cover rounded-xl border border-mangrove-100 mb-2">
            @endif
            <input type="file" name="og_image" accept="image/*" class="w-full border border-mangrove-100 rounded-xl px-4 py-3 text-sm bg-white">
        </div>
    </div>
</div>
