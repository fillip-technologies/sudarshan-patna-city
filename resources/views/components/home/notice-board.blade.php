{{--
    "About" + facts strip + "Notice Board" section (homepage, after the Founders section). Design v3, 2026-12-12.
    1. About: left side content ("Welcome to" heading, motto, the school's own About text, About More + Admission
       Enquiry buttons) | right side single photo.
    2. Facts strip: blue bar with three facts, overlapping the notices band.
    3. Notice Board: notices from Admin > Notice ($vnews: notice, link, created_at), newest first, in a box that
       scrolls upward automatically (bottom to top; pauses on hover or with the pause button; updated 2026-12-21). Each opens /notices/{id}; "View All" opens /notices.
    Colours: master brand blue (bg-brand / text-brand, set in layouts/app.blade.php), yellow, white. Master Poppins font.
--}}
@props(['notices' => collect()])

@php
    $notices = $notices->sortByDesc('id')->values(); // newest added first
    $photoMain = 'sudharsan-city-image/school-assembly-group.jpg';
    $facts = [
        ['fa-calendar-check', (string) config('school.established_year'), config('school.established_day_month')],
        ['fa-award', (now()->year - config('school.established_year')) . '+', 'Years of Service'],
        ['fa-book-open', 'CBSE', 'Curriculum'],
    ];
@endphp

<style>
    @keyframes nb-scroll-up { from { transform: translateY(0); } to { transform: translateY(-50%); } }
    .nb-viewport {
        -webkit-mask-image: linear-gradient(to bottom, transparent, #000 8%, #000 92%, transparent);
        mask-image: linear-gradient(to bottom, transparent, #000 8%, #000 92%, transparent);
    }
    .nb-ticker { animation: nb-scroll-up var(--nb-speed, 30s) linear infinite; will-change: transform; }
    .nb-viewport:hover .nb-ticker,
    .nb-viewport:focus-within .nb-ticker,
    .nb-viewport.is-paused .nb-ticker { animation-play-state: paused; }
    @media (prefers-reduced-motion: reduce) {
        .nb-ticker { animation: none !important; }
        .nb-viewport { overflow-y: auto; -webkit-mask-image: none; mask-image: none; }
    }
</style>

<section id="notice-board" class="w-full bg-white">

    {{-- ================= 1. ABOUT ================= --}}
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 pb-24 pt-16 sm:px-6 lg:grid-cols-[1.15fr_0.85fr] lg:gap-12 lg:px-8 lg:pt-20">

        {{-- Text (left side) --}}
        <div class="min-w-0">
            <p class="flex items-center gap-3 text-sm font-bold uppercase tracking-[0.25em] text-yellow-500">
                <span class="h-0.5 w-10 bg-yellow-400"></span> Welcome to
            </p>
            <h2 class="mt-3 text-3xl font-extrabold leading-tight text-brand sm:text-4xl lg:text-[30px] xl:text-[38px]">
                Sudarshan Central School<span class="whitespace-nowrap text-lg font-semibold text-slate-500 xl:text-xl">, Patna City</span>
            </h2>

            <blockquote class="relative mt-6 overflow-hidden rounded-r-2xl border-l-4 border-yellow-400 bg-brand-light px-6 py-4">
                <i class="fas fa-quote-right absolute -right-1 -top-2 text-6xl text-brand/10"></i>
                <p class="relative text-lg font-semibold italic text-brand">“Learn Today, Lead Tomorrow!”</p>
            </blockquote>

            {{-- School's own About text (same as the start of the About page) --}}
            <div class="mt-6 space-y-4 text-[15px] leading-8 text-slate-600">
                <p>
                    Sudarshan Central School is committed to providing a supportive and engaging learning environment where
                    every child gets the opportunity to learn, participate and grow. Managed by Acharya Sudarshan Foundation,
                    the school combines the CBSE curriculum with classroom learning, practical exploration, co-curricular
                    activities and value-based education.
                </p>
                <p>
                    We believe that every child has unique potential. Through the guidance of our teachers and the
                    cooperation of parents, we work towards building a strong foundation for lifelong learning.
                </p>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="{{ url('about-school') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-7 py-3.5 font-semibold text-white shadow-lg shadow-brand/25 transition hover:-translate-y-0.5 hover:bg-brand-dark">
                    About More <i class="fas fa-arrow-right text-sm"></i>
                </a>
                <button type="button" onclick="openEnquiryForm()"
                    class="inline-flex items-center gap-2 rounded-xl border-2 border-brand px-7 py-3 font-semibold text-brand transition hover:-translate-y-0.5 hover:border-yellow-400 hover:bg-yellow-400">
                    <i class="fas fa-file-pen text-sm"></i> Admission Enquiry
                </button>
            </div>
        </div>

        {{-- Single photo (right side) --}}
        <div class="w-full">
            <img src="{{ asset($photoMain) }}" alt="Students of Sudarshan Central School, Patna City" loading="lazy"
                class="aspect-[5/4] w-full rounded-2xl object-cover shadow-xl">
        </div>
    </div>

    {{-- ================= 2. FACTS STRIP (overlaps the notices band) ================= --}}
    <div class="relative z-10 mx-auto -mb-16 max-w-6xl px-4 sm:px-6">
        <div class="grid overflow-hidden rounded-3xl bg-gradient-to-r from-brand to-brand-dark text-white shadow-2xl shadow-brand/30 sm:grid-cols-3">
            @foreach ($facts as [$icon, $value, $label])
                <div class="flex items-center gap-4 px-8 py-6 {{ $loop->last ? '' : 'border-b border-white/15 sm:border-b-0 sm:border-r' }}">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-yellow-400 text-lg text-brand">
                        <i class="fas {{ $icon }}"></i>
                    </span>
                    <div class="leading-tight">
                        <p class="text-2xl font-semibold">{{ $value }}</p>
                        <p class="mt-1 text-[13px] font-light text-white/80">{{ $label }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ================= 3. NOTICE BOARD (list scrolls upward) ================= --}}
    <div class="bg-brand-light/60 pb-20 pt-32" x-data="{ paused: false }">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Heading --}}
            <div class="text-center">
                <p class="inline-flex items-center gap-2 text-xs font-medium uppercase tracking-[0.2em] text-yellow-600">
                    <span class="h-px w-6 bg-yellow-400"></span>
                    Stay Informed
                    <span class="h-px w-6 bg-yellow-400"></span>
                </p>
                <h2 class="mt-2 text-2xl font-semibold text-brand md:text-3xl">Notice Board</h2>
                <p class="mx-auto mt-2 max-w-xl text-sm leading-relaxed text-slate-500">
                    Important announcements, circulars and updates for students and parents.
                </p>
            </div>

            @if ($notices->count())
                @php $scroll = $notices->count() >= 3; @endphp
                <div class="mt-10 overflow-hidden rounded-2xl bg-white shadow-[0_10px_40px_-12px_rgba(0,50,123,0.18)] ring-1 ring-slate-200/70">

                    {{-- Box header --}}
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-3.5 sm:px-6">
                        <span class="flex items-center gap-2.5 text-sm font-medium text-slate-700">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand/5 text-brand">
                                <i class="fas fa-bullhorn text-xs"></i>
                            </span>
                            Latest Notices
                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-normal text-slate-500">{{ $notices->count() }}</span>
                        </span>

                        <div class="flex items-center gap-2">
                            @if ($scroll)
                                <button type="button" @click="paused = !paused" :aria-label="paused ? 'Play notices' : 'Pause notices'"
                                    :title="paused ? 'Play' : 'Pause'"
                                    class="flex h-8 w-8 items-center justify-center rounded-full text-slate-500 ring-1 ring-slate-200 transition hover:bg-brand hover:text-white hover:ring-brand">
                                    <i class="fas text-[10px]" :class="paused ? 'fa-play' : 'fa-pause'"></i>
                                </button>
                            @endif
                            <a href="{{ url('notices') }}"
                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-medium text-brand transition hover:bg-brand/5">
                                View all <i class="fas fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Scrolling list --}}
                    <div class="nb-viewport relative overflow-hidden {{ $scroll ? 'h-[24rem]' : '' }}" :class="{ 'is-paused': paused }">
                        <div class="{{ $scroll ? 'nb-ticker' : '' }}" style="--nb-speed: {{ max(20, $notices->count() * 5) }}s">
                            @foreach ($scroll ? [0, 1] : [0] as $copy)
                                <ul class="divide-y divide-slate-100" @if ($copy) aria-hidden="true" @endif>
                                    @foreach ($notices as $notice)
                                        @php
                                            $date = $notice->created_at ? \Illuminate\Support\Carbon::parse($notice->created_at) : null;
                                            $isNew = $date && $date->gt(now()->subDays(7));
                                        @endphp
                                        <li>
                                            <a href="{{ url('notices/' . $notice->id) }}" @if ($copy) tabindex="-1" @endif
                                                class="group flex items-center gap-4 px-5 py-4 transition-colors duration-200 hover:bg-slate-50 sm:px-6">
                                                @if ($date)
                                                    <span class="flex w-14 shrink-0 flex-col items-center rounded-xl border border-slate-200 bg-white py-1.5 text-center transition group-hover:border-brand/30">
                                                        <span class="text-[10px] font-medium uppercase tracking-wide text-yellow-600">{{ $date->format('M') }}</span>
                                                        <span class="text-lg font-semibold leading-tight text-brand">{{ $date->format('d') }}</span>
                                                        <span class="text-[10px] text-slate-400">{{ $date->format('Y') }}</span>
                                                    </span>
                                                @else
                                                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-slate-200 text-brand"><i class="far fa-bell"></i></span>
                                                @endif

                                                <span class="min-w-0 flex-1">
                                                    <span class="line-clamp-2 block text-sm leading-6 text-slate-600 transition-colors group-hover:text-slate-800">
                                                        @if ($isNew)
                                                            <span class="mr-1.5 inline-block rounded bg-red-50 px-1.5 py-px align-middle text-[10px] font-medium uppercase tracking-wide text-red-600 ring-1 ring-red-100">New</span>
                                                        @endif
                                                        {{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags(str_replace('<', ' <', $notice->notice)))), 160) }}
                                                    </span>
                                                    <span class="mt-1 inline-flex items-center gap-1 text-xs text-slate-400 transition-colors group-hover:text-brand">
                                                        Read notice <i class="fas fa-arrow-right text-[9px] transition-transform group-hover:translate-x-0.5"></i>
                                                    </span>
                                                </span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="mt-10 flex flex-col items-center gap-3 rounded-2xl border border-dashed border-slate-300 bg-white/70 px-6 py-12 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand/5 text-lg text-brand">
                        <i class="far fa-bell"></i>
                    </span>
                    <p class="text-base font-medium text-slate-700">No notices right now</p>
                    <p class="text-sm text-slate-500">New announcements from the school will appear here.</p>
                    <a href="{{ url('notices') }}" class="mt-1 text-xs font-medium text-brand hover:underline">View past notices</a>
                </div>
            @endif
        </div>
    </div>
</section>
