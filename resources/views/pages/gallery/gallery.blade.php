@extends('layouts.app')

{{--
    Gallery page (/gallery-view) — v3 UI & Patna City photos (2026-12-14).
    Photos: Admin > Manage Gallery (grouped by gallery type) when it has any photos;
    otherwise curated Patna City photos from resources/data/gallery.php.
    Category pills filter on the page; clicking any rectangular image card opens a full-size Lightbox viewer.
    Master Poppins font, brand blue #00327b / brand-dark / yellow-400 / white.
--}}

@php
    // 1) Admin gallery photos, grouped by gallery type
    $adminGroups = \App\Models\Gallery::orderByDesc('created_at')->get()
        ->groupBy(fn ($g) => trim($g->gallery_type ?: 'Gallery'))
        ->map(fn ($items) => $items->flatMap(function ($g) {
            $paths = is_array($g->image_path) ? $g->image_path : (json_decode($g->image_path ?? '', true) ?: []);
            return collect($paths)
                ->filter(fn ($p) => $p && is_file(public_path($p)))
                ->map(fn ($p) => ['src' => asset($p), 'caption' => $g->alt_text ?: $g->gallery_type, 'pos' => '50% 45%']);
        })->values())
        ->filter(fn ($photos) => $photos->isNotEmpty());

    // 2) Fallback: curated Patna City photos
    $groups = $adminGroups->isNotEmpty()
        ? $adminGroups
        : collect(include resource_path('data/gallery.php'))->map(fn ($photos) => collect($photos)
            ->filter(fn ($p) => is_file(public_path($p[0])))
            ->map(fn ($p) => ['src' => asset($p[0]), 'caption' => $p[1], 'pos' => $p[2]])->values());

    // Flat list for the viewer; each photo knows its category
    $all = $groups->flatMap(fn ($photos, $cat) => $photos->map(fn ($p) => $p + ['cat' => $cat]))->values();
    $banner = 'sudharsan-city-image/school-assembly-group.jpg';
@endphp

@section('title', 'Gallery | Sudarshan Central School, Patna City')
@section('meta_description', 'Photos of Sudarshan Central School, Patna City: campus life, science exhibitions, cultural celebrations, sports and student achievements.')

@section('meta')
    <link rel="canonical" href="{{ url('gallery-view') }}" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Gallery | Sudarshan Central School, Patna City" />
    <meta property="og:description" content="Photos of campus life, classrooms, activities, sports and cultural celebrations at Sudarshan Central School, Patna City." />
    <meta property="og:url" content="{{ url('gallery-view') }}" />
    <meta property="og:image" content="{{ asset($banner) }}" />
    <meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')
    <x-layout.nav page="Gallery" :banner="'/' . $banner" />

    <section id="gallery-section" class="relative w-full overflow-hidden bg-[#F5F8FD] py-14 md:py-20"
        x-data="{
            cat: 'All',
            page: 1,
            perPage: 16,
            photos: @js($all),
            open: false, i: 0,
            get list() { return this.cat === 'All' ? this.photos : this.photos.filter(p => p.cat === this.cat) },
            get totalPages() { return Math.max(1, Math.ceil(this.list.length / this.perPage)) },
            get pagedList() {
                const start = (this.page - 1) * this.perPage;
                return this.list.slice(start, start + this.perPage).map((p, idx) => ({ ...p, globalIndex: start + idx }));
            },
            get pageRangeText() {
                if (!this.list.length) return '';
                const start = (this.page - 1) * this.perPage + 1;
                const end = Math.min(this.page * this.perPage, this.list.length);
                return `Showing ${start}–${end} of ${this.list.length} photos`;
            },
            get visiblePages() {
                const total = this.totalPages, cur = this.page;
                if (total <= 7) return Array.from({ length: total }, (_, idx) => idx + 1);
                const pages = [1];
                if (cur > 3) pages.push('...');
                for (let p = Math.max(2, cur - 1); p <= Math.min(total - 1, cur + 1); p++) pages.push(p);
                if (cur < total - 2) pages.push('...');
                pages.push(total);
                return pages;
            },
            goToPage(p) {
                if (typeof p !== 'number' || p < 1 || p > this.totalPages || p === this.page) return;
                this.page = p;
                this.$nextTick(() => document.getElementById('gallery-grid')?.scrollIntoView({ behavior: 'smooth', block: 'start' }));
            },
            selectCat(name) { this.cat = name; this.page = 1; this.i = 0; },
            show(n) { this.i = n; this.open = true; document.body.style.overflow = 'hidden' },
            close() { this.open = false; document.body.style.overflow = '' },
            next() { if (this.list.length) this.i = (this.i + 1) % this.list.length },
            prev() { if (this.list.length) this.i = (this.i - 1 + this.list.length) % this.list.length }
        }"
        @keydown.escape.window="open && close()"
        @keydown.arrow-right.window="open && next()"
        @keydown.arrow-left.window="open && prev()">

        <div class="pointer-events-none absolute -left-24 top-0 h-72 w-72 rounded-full bg-yellow-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-brand/5 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Section Heading --}}
            <div class="mx-auto max-w-2xl text-center">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                    <span class="h-0.5 w-8 bg-yellow-400"></span>
                    See and Feel It
                    <span class="h-0.5 w-8 bg-yellow-400"></span>
                </p>
                <h1 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">Our Gallery</h1>
                <p class="mt-3 text-sm leading-relaxed text-slate-600 md:text-base">
                    Moments from our Patna City campus, classrooms, exhibitions, sports and cultural celebrations.
                </p>
            </div>

            @if ($all->isEmpty())
                <p class="mt-12 text-center text-slate-500">Photos will be added soon.</p>
            @else
                {{-- Category Filter Pills --}}
                <div class="mt-9 flex flex-wrap justify-center gap-2.5 sm:gap-3">
                    @foreach (collect(['All' => $all->count()])->merge($groups->map->count()) as $name => $count)
                        <button type="button" @click="selectCat(@js($name))"
                            :class="cat === @js($name)
                                ? 'bg-brand text-white border-brand shadow-lg shadow-brand/20'
                                : 'bg-white text-brand border-brand/15 hover:border-brand/40 hover:shadow-sm'"
                            class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-bold tracking-wide transition sm:text-sm">
                            <span>{{ $name }}</span>
                            <span :class="cat === @js($name) ? 'bg-yellow-400 text-brand' : 'bg-[#F5F8FD] text-slate-600'"
                                class="rounded-full px-2 py-0.5 text-[11px] font-extrabold">{{ $count }}</span>
                        </button>
                    @endforeach
                </div>

                {{-- 4-Column Rectangular Image-Only Cards --}}
                <div id="gallery-grid" class="mt-10 scroll-mt-28 grid grid-cols-1 gap-5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
                    <template x-for="p in pagedList" :key="p.src + '-' + p.globalIndex">
                        <button type="button" @click="show(p.globalIndex)" :aria-label="'View ' + p.caption"
                            class="group relative aspect-[4/3] w-full overflow-hidden rounded-2xl bg-slate-200 shadow-lg shadow-brand/10 ring-1 ring-brand/10 transition duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-brand/20 focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400">
                            <img :src="p.src" :alt="p.caption" loading="lazy" :style="'object-position:' + p.pos"
                                class="absolute inset-0 h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                        </button>
                    </template>
                </div>

                {{-- Pagination Bar --}}
                <div x-show="totalPages > 1" x-cloak
                    class="mt-10 flex flex-col items-center justify-between gap-4 border-t border-brand/10 pt-8 sm:flex-row">
                    <p class="text-xs font-semibold text-slate-500 sm:text-sm" x-text="pageRangeText"></p>

                    <nav aria-label="Gallery pagination" class="inline-flex flex-wrap items-center justify-center gap-1.5">
                        <button type="button" @click="goToPage(page - 1)" :disabled="page <= 1"
                            :class="page <= 1 ? 'cursor-not-allowed opacity-40' : 'hover:bg-yellow-400 hover:text-brand'"
                            class="inline-flex h-10 items-center gap-1.5 rounded-full bg-white px-4 text-xs font-bold text-brand shadow-sm ring-1 ring-brand/15 transition">
                            <i class="fas fa-chevron-left text-[10px]"></i>
                            <span>Prev</span>
                        </button>

                        <template x-for="(p, idx) in visiblePages" :key="idx + '-' + p">
                            <span class="contents">
                                <span x-show="p === '...'" class="px-2 text-sm font-bold text-slate-400">...</span>
                                <button x-show="p !== '...'" type="button" @click="goToPage(p)" :aria-label="'Page ' + p"
                                    :aria-current="page === p ? 'page' : null"
                                    :class="page === p
                                        ? 'bg-brand text-white shadow-md shadow-brand/25 ring-brand'
                                        : 'bg-white text-brand ring-brand/15 hover:bg-yellow-400'"
                                    class="flex h-10 min-w-[2.5rem] items-center justify-center rounded-full px-3 text-xs font-extrabold ring-1 transition"
                                    x-text="p"></button>
                            </span>
                        </template>

                        <button type="button" @click="goToPage(page + 1)" :disabled="page >= totalPages"
                            :class="page >= totalPages ? 'cursor-not-allowed opacity-40' : 'hover:bg-yellow-400 hover:text-brand'"
                            class="inline-flex h-10 items-center gap-1.5 rounded-full bg-white px-4 text-xs font-bold text-brand shadow-sm ring-1 ring-brand/15 transition">
                            <span>Next</span>
                            <i class="fas fa-chevron-right text-[10px]"></i>
                        </button>
                    </nav>
                </div>
            @endif
        </div>

        {{-- Full-size Lightbox Viewer --}}
        <div x-show="open" x-transition.opacity x-cloak style="display: none"
            class="fixed inset-0 z-[100] flex flex-col items-center justify-between bg-brand-dark/95 p-4 backdrop-blur-md sm:p-6"
            @click.self="close()">

            <div class="flex w-full max-w-6xl items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="rounded-full bg-yellow-400 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-brand"
                        x-text="list[i]?.cat || 'Gallery'"></span>
                    <span class="text-xs font-semibold text-white/75 sm:text-sm"
                        x-text="(i + 1) + ' / ' + list.length"></span>
                </div>

                <button type="button" @click="close()" aria-label="Close gallery viewer"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-lg text-white ring-1 ring-white/20 transition hover:bg-yellow-400 hover:text-brand">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>

            <div class="relative flex w-full max-w-6xl flex-1 items-center justify-center py-4" @click.self="close()">
                <button type="button" @click="prev()" aria-label="Previous photo"
                    class="absolute left-0 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-white ring-1 ring-white/25 backdrop-blur-sm transition hover:bg-yellow-400 hover:text-brand sm:left-2">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <figure class="mx-12 flex max-h-full flex-col items-center sm:mx-16" x-show="list.length">
                    <img :src="list[i]?.src" :alt="list[i]?.caption"
                        class="max-h-[65vh] w-auto rounded-2xl object-contain shadow-2xl ring-1 ring-white/15">
                    <figcaption class="mt-4 text-center">
                        <p class="text-base font-bold text-white sm:text-lg" x-text="list[i]?.caption"></p>
                    </figcaption>
                </figure>

                <button type="button" @click="next()" aria-label="Next photo"
                    class="absolute right-0 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-white ring-1 ring-white/25 backdrop-blur-sm transition hover:bg-yellow-400 hover:text-brand sm:right-2">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <div class="flex max-w-full items-center gap-2 overflow-x-auto pb-1">
                <template x-for="(p, idx) in list" :key="p.src">
                    <button type="button" @click="i = idx" :aria-label="'Select ' + p.caption"
                        :class="i === idx ? 'ring-2 ring-yellow-400 opacity-100 scale-105' : 'opacity-50 hover:opacity-85'"
                        class="h-12 w-16 shrink-0 overflow-hidden rounded-lg transition sm:h-14 sm:w-20">
                        <img :src="p.src" :alt="p.caption" class="h-full w-full object-cover">
                    </button>
                </template>
            </div>
        </div>
    </section>
@endsection
