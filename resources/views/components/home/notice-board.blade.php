{{--
    "About" + facts strip + "Notice Board" section (homepage, after the Founders section). Design v3, 2026-12-12.
    1. About: left side content ("Welcome to" heading, motto, the school's own About text, About More + Admission
       Enquiry buttons) | right side single photo.
    2. Facts strip: blue bar with three facts, overlapping the notices band.
    3. Notice Board: notices from Admin > Notice ($vnews: notice, link, created_at), newest first, as cards in a
       row that scrolls sideways (swipe, or the arrow buttons). Each opens /notices/{id}; "View All" opens /notices.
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
    .nb-track { scrollbar-width: none; }
    .nb-track::-webkit-scrollbar { display: none; }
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
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-yellow-400 text-xl text-brand">
                        <i class="fas {{ $icon }}"></i>
                    </span>
                    <div class="leading-tight">
                        <p class="text-3xl font-extrabold">{{ $value }}</p>
                        <p class="mt-1 text-sm text-white/75">{{ $label }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- ================= 3. NOTICE BOARD (cards scroll sideways) ================= --}}
    <div class="bg-brand-light pb-16 pt-28" x-data="{ go(dir) { const t = $refs.track; if (t) t.scrollBy({ left: dir * ((t.firstElementChild ? t.firstElementChild.offsetWidth : 300) + 20), behavior: 'smooth' }) } }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 -rotate-6 items-center justify-center rounded-2xl bg-brand text-2xl text-yellow-400 shadow-lg">
                        <i class="fas fa-bullhorn"></i>
                    </span>
                    <div>
                        <h2 class="text-3xl font-extrabold text-brand md:text-4xl">Notice Board</h2>
                        <p class="text-sm text-slate-500">Latest announcements from the school</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if ($notices->count() > 1)
                        <button type="button" @click="go(-1)" aria-label="Previous notices"
                            class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-brand shadow ring-1 ring-brand/10 transition hover:bg-brand hover:text-white">
                            <i class="fas fa-arrow-left"></i>
                        </button>
                        <button type="button" @click="go(1)" aria-label="Next notices"
                            class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-brand shadow ring-1 ring-brand/10 transition hover:bg-brand hover:text-white">
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    @endif
                    <a href="{{ url('notices') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-yellow-400 px-5 py-2.5 text-sm font-bold text-brand shadow transition hover:bg-brand hover:text-white">
                        View All <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>

            @if ($notices->count())
                <div x-ref="track" class="nb-track -mx-4 mt-8 flex snap-x snap-mandatory scroll-px-4 gap-5 overflow-x-auto scroll-smooth px-4 pb-6 pt-2">
                    @foreach ($notices as $notice)
                        @php
                            $date = $notice->created_at ? \Illuminate\Support\Carbon::parse($notice->created_at) : null;
                            $isNew = $date && $date->gt(now()->subDays(7));
                        @endphp
                        <a href="{{ url('notices/' . $notice->id) }}"
                            class="group relative flex w-[78vw] max-w-[20rem] shrink-0 snap-start flex-col overflow-hidden rounded-2xl bg-white p-6 shadow-md ring-1 ring-brand/5 transition duration-300 hover:-translate-y-1.5 hover:shadow-xl sm:w-80">
                            {{-- yellow line that grows on hover --}}
                            <span class="absolute inset-x-0 top-0 h-1 origin-left scale-x-0 bg-yellow-400 transition-transform duration-300 group-hover:scale-x-100"></span>

                            <div class="flex items-start justify-between gap-3">
                                @if ($date)
                                    <div class="flex items-center gap-3">
                                        <span class="text-5xl font-extrabold leading-none text-brand">{{ $date->format('d') }}</span>
                                        <span class="leading-tight">
                                            <span class="block text-sm font-bold uppercase text-yellow-500">{{ $date->format('M') }}</span>
                                            <span class="block text-xs text-slate-400">{{ $date->format('Y') }}</span>
                                        </span>
                                    </div>
                                @else
                                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-light text-brand"><i class="fas fa-bell"></i></span>
                                @endif
                                @if ($isNew)
                                    <span class="rounded-full bg-red-500 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white">New</span>
                                @endif
                            </div>

                            <p class="mt-5 line-clamp-4 flex-1 text-sm leading-relaxed text-slate-600 group-hover:text-slate-800">
                                {{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags(str_replace('<', ' <', $notice->notice)))), 160) }}
                            </p>

                            <span class="mt-5 flex items-center justify-between border-t border-dashed border-slate-200 pt-4 text-sm font-semibold text-brand">
                                Read more
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-light transition group-hover:bg-brand group-hover:text-white">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="mt-8 flex flex-col items-center gap-4 rounded-2xl border-2 border-dashed border-brand/20 bg-white/60 px-6 py-12 text-center sm:flex-row sm:text-left">
                    <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-white text-2xl text-brand shadow">
                        <i class="far fa-bell"></i>
                    </span>
                    <div>
                        <p class="text-lg font-semibold text-slate-800">No notices right now</p>
                        <p class="text-sm text-slate-500">New announcements from the school will appear here.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
