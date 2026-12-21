{{--
    Homepage "Gallery Highlights" section (Sudarshan Central School, Patna City).
    Redesigned 2026-12-21: auto-scrolling gallery - two full-width rows of 4:3 photos moving in opposite
    directions (pause on hover, caption on hover), with the full-size Lightbox viewer.
    Photos: from Admin > Manage Gallery when it has 8+ images; otherwise curated Patna City photos
    from public/sudharsan-city-image/.
    Master Poppins font, brand blue #00327b / brand-dark / yellow-400 / white.
--}}
@props(['galleries' => collect()])

@php
    // Admin gallery photos (each gallery record can hold multiple images)
    $photos = collect($galleries)->flatMap(fn ($g) => collect($g->image_path ?? [])
        ->filter(fn ($p) => $p && is_file(public_path($p)))
        ->map(fn ($p) => [
            'src' => asset($p),
            'caption' => $g->alt_text ?: ($g->gallery_type ?: 'Campus Moment'),
            'tag' => $g->gallery_type ?: 'Campus Life',
            'pos' => '50% 45%',
        ]))
        ->values();

    // Fallback: 32 curated Sudarshan Central School, Patna City photos (2 pages x 16 = 4 rows x 4 columns)
    if ($photos->count() < 8) {
        $photos = collect([
            ['dandiya-celebration-group.jpg', 'Dandiya Celebration', 'Culture', '50% 35%'],
            ['science-exhibition.jpg', 'Science Exhibition', 'Academics', '50% 30%'],
            ['award-winners-students.jpg', 'Student Achievers', 'Achievement', '50% 25%'],
            ['cultural-dance-performance.jpg', 'Cultural Dance', 'Stage', '50% 35%'],
            ['sports-badminton.jpg', 'Campus Badminton', 'Sports', '50% 50%'],
            ['diwali-celebration.jpg', 'Diwali Celebration', 'Festival', '50% 45%'],
            ['biology-model-class-2.jpg', 'Hands-On Biology Class', 'Learning', '50% 35%'],
            ['school-assembly-group.jpg', 'Morning Assembly', 'Campus Life', '50% 45%'],
            ['independence-day-dance.jpg', 'Independence Day', 'National Day', '50% 35%'],
            ['rangoli-competition-1.jpg', 'Rangoli Competition', 'Art & Craft', '50% 55%'],
            ['raksha-bandhan-police-group.jpg', 'Raksha Bandhan Outreach', 'Values', '50% 45%'],
            ['certificate-distribution.jpg', 'Certificate Distribution', 'Recognition', '50% 35%'],
            ['campus-playground.jpg', 'School Playground', 'Campus', '50% 50%'],
            ['felicitation-ceremony.jpg', 'Felicitation Ceremony', 'Events', '50% 40%'],
            ['chhath-puja-celebration-2.jpg', 'Chhath Puja Celebration', 'Culture', '50% 45%'],
            ['photography-day-award-1.jpg', 'World Photography Day Award', 'Achievement', '50% 35%'],
            ['biology-model-class-1.jpg', 'Biology Demonstration', 'Academics', '50% 30%'],
            ['science-lab-practical-2.jpg', 'Chemistry Lab Practical', 'Academics', '50% 35%'],
            ['dandiya-celebration-1.jpg', 'Dandiya Performance', 'Culture', '50% 35%'],
            ['dandiya-celebration-2.jpg', 'Traditional Dandiya Dance', 'Culture', '50% 30%'],
            ['dandiya-celebration-3.jpg', 'Navratri Cultural Stage', 'Culture', '50% 35%'],
            ['chhath-puja-celebration-1.jpg', 'Chhath Puja Cultural Activity', 'Festival', '50% 50%'],
            ['rangoli-competition-2.jpg', 'Floral Rangoli Art', 'Art & Craft', '50% 50%'],
            ['raksha-bandhan-police-1.jpg', 'Raksha Bandhan Celebration', 'Values', '50% 35%'],
            ['raksha-bandhan-police-2.jpg', 'Community Safety Bond', 'Values', '50% 35%'],
            ['kids-pool-party-1.jpg', 'Pre-Primary Pool Activity', 'Activities', '50% 45%'],
            ['kids-pool-party-2.jpg', 'Summer Fun Activity', 'Activities', '50% 45%'],
            ['magic-show.jpg', 'School Magic Show', 'Events', '50% 40%'],
            ['mango-day-kids.jpg', 'Mango Day Celebration', 'Activities', '50% 30%'],
            ['janmashtami-celebration.jpg', 'Janmashtami Celebration', 'Festival', '50% 30%'],
            ['independence-day-1.jpg', 'Independence Day Costume', 'National Day', '50% 25%'],
            ['photography-day-award-2.jpg', 'Photography Day Recognition', 'Achievement', '50% 25%'],
        ])->map(fn ($p) => [
            'src' => asset('sudharsan-city-image/' . $p[0]),
            'caption' => $p[1],
            'tag' => $p[2],
            'pos' => $p[3],
        ])->values();
    }
@endphp

<section id="gallery-highlights" class="relative w-full overflow-hidden bg-white py-16 md:py-24"
    x-data="{
        open: false,
        i: 0,
        photos: @js($photos->values()),
        get rowA() {
            return this.photos.map((p, idx) => ({ ...p, globalIndex: idx })).filter((p, idx) => idx % 2 === 0);
        },
        get rowB() {
            return this.photos.map((p, idx) => ({ ...p, globalIndex: idx })).filter((p, idx) => idx % 2 === 1);
        },
        show(n) {
            this.i = n;
            this.open = true;
            document.body.style.overflow = 'hidden';
        },
        close() {
            this.open = false;
            document.body.style.overflow = '';
        },
        next() {
            this.i = (this.i + 1) % this.photos.length;
        },
        prev() {
            this.i = (this.i - 1 + this.photos.length) % this.photos.length;
        }
    }"
    @keydown.escape.window="open && close()"
    @keydown.arrow-right.window="open && next()"
    @keydown.arrow-left.window="open && prev()">

    <style>
        @keyframes gallery-scroll-left { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        @keyframes gallery-scroll-right { from { transform: translateX(-50%); } to { transform: translateX(0); } }
        #gallery-highlights .gallery-track { display: flex; width: max-content; will-change: transform; }
        #gallery-highlights .gallery-track.to-left { animation: gallery-scroll-left var(--gallery-speed, 60s) linear infinite; }
        #gallery-highlights .gallery-track.to-right { animation: gallery-scroll-right var(--gallery-speed, 60s) linear infinite; }
        #gallery-highlights .gallery-row:hover .gallery-track,
        #gallery-highlights .gallery-row:focus-within .gallery-track { animation-play-state: paused; }
        #gallery-highlights .gallery-row {
            -webkit-mask-image: linear-gradient(to right, transparent, #000 6%, #000 94%, transparent);
            mask-image: linear-gradient(to right, transparent, #000 6%, #000 94%, transparent);
        }
        @media (prefers-reduced-motion: reduce) {
            #gallery-highlights .gallery-track { animation: none !important; }
            #gallery-highlights .gallery-row { overflow-x: auto; -webkit-mask-image: none; mask-image: none; }
        }
    </style>

    {{-- Subtle top tint --}}
    <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-gradient-to-b from-[#F5F8FD] to-transparent"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="flex flex-col items-center justify-between gap-6 text-center md:flex-row md:items-end md:text-left">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                    <span class="h-0.5 w-8 bg-yellow-400"></span>
                    See and Feel It
                    <span class="h-0.5 w-8 bg-yellow-400 md:hidden"></span>
                </p>
                <h2 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">
                    Gallery Highlights
                </h2>
                <p class="mt-2.5 text-sm leading-relaxed text-slate-600 md:text-base">
                    Moments of joy, creativity, academics and celebration across our Patna City campus.
                </p>
            </div>

            <a href="{{ url('gallery-view') }}"
                class="group inline-flex items-center gap-2.5 rounded-full bg-brand px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand/20 transition duration-300 hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
                View Full Gallery
                <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-0.5"></i>
            </a>
        </div>
    </div>

    {{-- Auto-scrolling gallery: two full-width rows moving in opposite directions (pause on hover) --}}
    <div class="relative mt-10 space-y-5 md:space-y-6">
        @foreach (['rowA' => 'to-left', 'rowB' => 'to-right'] as $row => $direction)
            <div class="gallery-row overflow-hidden py-2" x-show="{{ $row }}.length">
                <div class="gallery-track {{ $direction }}" :style="'--gallery-speed:' + Math.max(30, {{ $row }}.length * 5) + 's'">
                    {{-- Rendered twice so the loop is seamless --}}
                    <template x-for="copy in [0, 1]" :key="copy">
                        <div class="flex shrink-0 gap-5 pr-5 md:gap-6 md:pr-6" :aria-hidden="copy === 1">
                            <template x-for="photo in {{ $row }}" :key="copy + '-' + photo.globalIndex">
                                <button type="button" @click="show(photo.globalIndex)"
                                    :aria-label="'View ' + photo.caption" :tabindex="copy === 1 ? -1 : 0"
                                    class="group relative aspect-[4/3] w-64 shrink-0 overflow-hidden rounded-2xl bg-slate-100 shadow-lg shadow-brand/10 ring-1 ring-brand/10 transition duration-500 hover:-translate-y-1 hover:shadow-2xl hover:shadow-brand/20 focus:outline-none focus-visible:ring-4 focus-visible:ring-yellow-400 sm:w-72 lg:w-80">
                                    <img :src="photo.src" :alt="photo.caption" loading="lazy"
                                        :style="'object-position:' + (photo.pos || '50% 45%')"
                                        class="absolute inset-0 h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                                    <span class="absolute inset-x-0 bottom-0 translate-y-full bg-gradient-to-t from-brand-dark/90 to-transparent px-4 pb-3 pt-8 text-left text-sm font-bold text-white transition duration-300 group-hover:translate-y-0"
                                        x-text="photo.caption"></span>
                                </button>
                            </template>
                        </div>
                    </template>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Full-size Lightbox Viewer --}}
    <div x-show="open" x-transition.opacity x-cloak style="display: none"
        class="fixed inset-0 z-[100] flex flex-col items-center justify-between bg-brand-dark/95 p-4 backdrop-blur-md sm:p-6"
        @click.self="close()">

        <div class="flex w-full max-w-6xl items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="rounded-full bg-yellow-400 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-brand"
                    x-text="photos[i]?.tag || 'Gallery'"></span>
                <span class="text-xs font-semibold text-white/75 sm:text-sm"
                    x-text="(i + 1) + ' / ' + photos.length"></span>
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

            <figure class="mx-12 flex max-h-full flex-col items-center sm:mx-16">
                <img :src="photos[i]?.src" :alt="photos[i]?.caption"
                    class="max-h-[65vh] w-auto rounded-2xl object-contain shadow-2xl ring-1 ring-white/15">
                <figcaption class="mt-4 text-center">
                    <p class="text-base font-bold text-white sm:text-lg" x-text="photos[i]?.caption"></p>
                </figcaption>
            </figure>

            <button type="button" @click="next()" aria-label="Next photo"
                class="absolute right-0 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/15 text-white ring-1 ring-white/25 backdrop-blur-sm transition hover:bg-yellow-400 hover:text-brand sm:right-2">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <div class="flex max-w-full items-center gap-2 overflow-x-auto pb-1">
            <template x-for="(p, idx) in photos" :key="idx">
                <button type="button" @click="i = idx" :aria-label="'Select ' + p.caption"
                    :class="i === idx ? 'ring-2 ring-yellow-400 opacity-100 scale-105' : 'opacity-50 hover:opacity-85'"
                    class="h-12 w-16 shrink-0 overflow-hidden rounded-lg transition sm:h-14 sm:w-20">
                    <img :src="p.src" :alt="p.caption" class="h-full w-full object-cover">
                </button>
            </template>
        </div>
    </div>
</section>
