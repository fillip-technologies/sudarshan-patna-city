{{--
    Homepage "Recent Activities" section (placed right before Gallery Highlights).
    Redesigned 2026-12-14 (v2): Asymmetric Editorial Bento (1 large featured showcase left +
    2 sleek horizontal split cards right) with an interactive quick-view modal.
    Uses SchoolEvent records ($events) when available in Admin > Events (up to 3); otherwise
    curated Patna City activities aligned with SCHOOL_DETAILS.md (Section 8) & public/sudharsan-city-image/.
    Master Poppins font, brand blue #00327b / brand-dark / yellow-400 / white.
--}}
@props(['events' => collect()])

@php
    $adminActivities = collect($events)
        ->filter(fn ($e) => !empty($e['title']))
        ->map(fn ($e) => [
            'id' => $e['id'] ?? null,
            'image' => $e['src'] ?? asset('sudharsan-city-image/science-exhibition.jpg'),
            'title' => $e['title'],
            'tag' => $e['date'] ?? 'School Activity',
            'icon' => 'fa-calendar-check',
            'desc' => \Illuminate\Support\Str::limit(strip_tags($e['text'] ?? ''), 140),
            'pos' => '50% 40%',
        ])->values();

    $activities = ($adminActivities->isNotEmpty()
        ? $adminActivities->take(3)
        : collect([
            [
                'image' => asset('sudharsan-city-image/science-exhibition.jpg'),
                'title' => 'Annual Science Exhibition',
                'tag' => 'Academic Showcase',
                'icon' => 'fa-flask',
                'desc' => 'Students presented working models, scientific demonstrations and creative innovations before teachers, parents and guests.',
                'pos' => '50% 30%',
            ],
            [
                'image' => asset('sudharsan-city-image/dandiya-celebration-group.jpg'),
                'title' => 'Dandiya & Cultural Celebration',
                'tag' => 'Cultural Event',
                'icon' => 'fa-masks-theater',
                'desc' => 'A vibrant celebration of tradition, rhythm and togetherness with students dressed in festive attire.',
                'pos' => '50% 35%',
            ],
            [
                'image' => asset('sudharsan-city-image/sports-badminton.jpg'),
                'title' => 'Campus Badminton & Sports',
                'tag' => 'Sports & Fitness',
                'icon' => 'fa-trophy',
                'desc' => 'Active outdoor matches encouraging teamwork, agility, discipline and a healthy competitive spirit.',
                'pos' => '50% 50%',
            ],
        ]))->values();

    $featured = $activities->first();
    $secondary = $activities->slice(1)->values();
@endphp

<section id="recent-activities" class="relative w-full overflow-hidden bg-gradient-to-b from-white via-[#F5F8FD] to-white py-16 md:py-24"
    x-data="{
        open: false,
        i: 0,
        items: @js($activities),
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
            this.i = (this.i + 1) % this.items.length;
        },
        prev() {
            this.i = (this.i - 1 + this.items.length) % this.items.length;
        }
    }"
    @keydown.escape.window="open && close()"
    @keydown.arrow-right.window="open && next()"
    @keydown.arrow-left.window="open && prev()">

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="flex flex-col items-center justify-between gap-6 text-center md:flex-row md:items-end md:text-left">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                    <span class="h-0.5 w-8 bg-yellow-400"></span>
                    Beyond Classroom Learning
                    <span class="h-0.5 w-8 bg-yellow-400 md:hidden"></span>
                </p>
                <h2 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">
                    Recent Activities
                </h2>
                <p class="mt-2.5 text-sm leading-relaxed text-slate-600 md:text-base">
                    Exhibitions, cultural celebrations and sports shaping confident, curious and well-rounded learners.
                </p>
            </div>

            <a href="{{ url('events') }}"
                class="group inline-flex shrink-0 items-center gap-2.5 rounded-full bg-brand px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand/20 transition duration-300 hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
                View All Events
                <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-0.5"></i>
            </a>
        </div>

        {{-- Asymmetric Bento Grid: 1 Featured Left + 2 Stacked Horizontal Right --}}
        @if ($featured)
        <div class="mt-10 grid items-stretch gap-6 lg:grid-cols-12">

            {{-- Featured Activity (01) --}}
            <button type="button" @click="show(0)" aria-label="View {{ $featured['title'] }}"
                class="group relative flex min-h-[380px] flex-col justify-end overflow-hidden rounded-[2rem] bg-brand-dark p-6 text-left shadow-2xl shadow-brand/20 ring-1 ring-brand/15 transition duration-500 hover:-translate-y-1 sm:p-8 lg:col-span-6 lg:min-h-[460px]">

                <img src="{{ $featured['image'] }}" alt="{{ $featured['title'] }}" loading="lazy"
                    style="object-position: {{ $featured['pos'] ?? '50% 40%' }}"
                    class="absolute inset-0 h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">

                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/45 to-transparent transition duration-500 group-hover:from-brand-dark/95"></div>

                {{-- Top pills --}}
                <div class="absolute inset-x-6 top-6 flex items-center justify-between gap-3 sm:inset-x-8 sm:top-7">
                    <span class="inline-flex items-center gap-2 rounded-full bg-yellow-400 px-3.5 py-1.5 text-[11px] font-extrabold uppercase tracking-wider text-brand shadow-md">
                        <i class="fas {{ $featured['icon'] }} text-[10px]"></i>
                        {{ $featured['tag'] }}
                    </span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-xs font-extrabold text-brand shadow-md transition duration-300 group-hover:scale-110 group-hover:bg-yellow-400">
                        01
                    </span>
                </div>

                {{-- Bottom content --}}
                <div class="relative z-10 max-w-xl">
                    <span class="block h-1 w-12 rounded-full bg-yellow-400 transition-all duration-500 group-hover:w-20"></span>
                    <h3 class="mt-3 text-2xl font-extrabold leading-snug text-white sm:text-3xl">
                        {{ $featured['title'] }}
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-blue-100/95 sm:text-[15px]">
                        {{ $featured['desc'] }}
                    </p>
                    <span class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-yellow-300 transition group-hover:text-yellow-400">
                        View Highlight <i class="fas fa-arrow-right text-[10px] transition-transform group-hover:translate-x-1"></i>
                    </span>
                </div>
            </button>

            {{-- Secondary Activities (02 & 03) --}}
            @if ($secondary->isNotEmpty())
            <div class="flex flex-col gap-6 lg:col-span-6">
                @foreach ($secondary as $idx => $activity)
                    <button type="button" @click="show({{ $idx + 1 }})" aria-label="View {{ $activity['title'] }}"
                        class="group grid flex-1 overflow-hidden rounded-[2rem] bg-white text-left shadow-lg shadow-brand/10 ring-1 ring-brand/10 transition duration-500 hover:-translate-y-1 hover:shadow-2xl hover:shadow-brand/20 sm:grid-cols-[0.95fr_1.15fr]">

                        {{-- Left Photo --}}
                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-200 sm:aspect-auto sm:h-full sm:min-h-[215px]">
                            <img src="{{ $activity['image'] }}" alt="{{ $activity['title'] }}" loading="lazy"
                                style="object-position: {{ $activity['pos'] ?? '50% 40%' }}"
                                class="absolute inset-0 h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                            <span class="absolute left-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-xs font-extrabold text-brand shadow-md transition group-hover:bg-yellow-400">
                                {{ sprintf('%02d', $idx + 2) }}
                            </span>
                        </div>

                        {{-- Right Content --}}
                        <div class="flex flex-col justify-between p-6 sm:p-7">
                            <div>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F5F8FD] px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-yellow-600 ring-1 ring-brand/10">
                                    <i class="fas {{ $activity['icon'] }} text-[10px]"></i>
                                    {{ $activity['tag'] }}
                                </span>

                                <h3 class="mt-3 text-xl font-extrabold leading-snug text-brand transition group-hover:text-brand-dark">
                                    {{ $activity['title'] }}
                                </h3>
                                <span class="mt-2 block h-0.5 w-10 rounded-full bg-yellow-400 transition-all duration-300 group-hover:w-16"></span>

                                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                                    {{ $activity['desc'] }}
                                </p>
                            </div>

                            <span class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-brand">
                                View Highlight
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#F5F8FD] text-[10px] text-brand transition group-hover:bg-yellow-400">
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </span>
                        </div>
                    </button>
                @endforeach
            </div>
            @endif

        </div>
        @endif
    </div>

    {{-- Activity Detail Viewer Modal --}}
    <div x-show="open" x-transition.opacity x-cloak style="display: none"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-brand-dark/90 p-4 backdrop-blur-md sm:p-6"
        @click.self="close()">

        <div class="relative w-full max-w-3xl overflow-hidden rounded-[2rem] bg-white shadow-2xl">
            <button type="button" @click="close()" aria-label="Close activity"
                class="absolute right-4 top-4 z-10 flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-lg text-brand shadow-md transition hover:bg-yellow-400">
                <i class="fas fa-xmark"></i>
            </button>

            <div class="relative aspect-[16/10] w-full bg-slate-200">
                <img :src="items[i]?.image" :alt="items[i]?.title"
                    :style="'object-position:' + (items[i]?.pos || '50% 40%')"
                    class="absolute inset-0 h-full w-full object-cover">
            </div>

            <div class="p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <span class="inline-flex items-center gap-2 rounded-full bg-yellow-400 px-3.5 py-1 text-xs font-extrabold uppercase tracking-wider text-brand"
                        x-text="items[i]?.tag"></span>
                    <span class="text-xs font-bold text-slate-400" x-text="(i + 1) + ' / ' + items.length"></span>
                </div>

                <h3 class="mt-4 text-2xl font-extrabold text-brand" x-text="items[i]?.title"></h3>
                <p class="mt-2.5 text-sm leading-relaxed text-slate-600 sm:text-base" x-text="items[i]?.desc"></p>

                <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-5">
                    <div class="flex items-center gap-2">
                        <button type="button" @click="prev()" aria-label="Previous activity"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F5F8FD] text-brand ring-1 ring-brand/10 transition hover:bg-brand hover:text-white">
                            <i class="fas fa-chevron-left text-xs"></i>
                        </button>
                        <button type="button" @click="next()" aria-label="Next activity"
                            class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F5F8FD] text-brand ring-1 ring-brand/10 transition hover:bg-brand hover:text-white">
                            <i class="fas fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                    <a :href="items[i]?.id ? ('{{ url('events') }}/' + items[i].id) : '{{ url('events') }}'"
                        class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-yellow-400 hover:text-brand">
                        <span x-text="items[i]?.id ? 'Read Full Event' : 'All Events'"></span>
                        <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
