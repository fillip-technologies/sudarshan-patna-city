{{--
    Site header (v3 redesign, 2026-12-14).
    - Top bar (h-9 / 36px): Patna City contact details, live Admissions Open ticker (click opens enquiry form),
      quick utility links (Mandatory Disclosure, Career) & social icons. Scrolls away via sticky -top-9.
    - Main navbar: clean glass-white bar with school crest, pill-capsule navigation dock (#F5F8FD track
      with brand-blue active pills, icon-badged dropdowns, 2-column Facilities popover),
      yellow-to-brand Admission Enquiry CTA pill, and mobile drawer trigger.
    Props:
      loginUrl : kept for compatibility
      utility  : show Mandatory Disclosure + Career in the top bar
--}}
@props(['loginUrl' => '#', 'utility' => true])

@php
    $facilitiesItems = array_values(array_map(
        fn ($f) => [$f['title'], '/' . $f['slug'], $f['icon'] ?? 'fa-star'],
        array_filter(include resource_path('data/facilities.php'), fn ($f) => empty($f['hidden']))
    ));

    $menu = [
        ['label' => 'About Us', 'items' => [
            ['About School', '/about-school', 'fa-school'],
            ['Mission & Vision', '/mission-vision', 'fa-bullseye'],
            ['Founder\'s Message', '/founder-message', 'fa-feather-pointed'],
            ['Managing Trustee\'s Message', '/managing-trustee-message', 'fa-landmark'],
            ['Manager\'s Message', '/manager-message', 'fa-user-tie'],
            ['Meet the Principal', '/principal-message', 'fa-chalkboard-user'],
        ]],
        ['label' => 'Academics', 'items' => [
            ['Activity Calendar', '/activity-calendar', 'fa-calendar-days'],
            ['Education Policy', '/education-policy', 'fa-book-open-reader'],
            ['Educational Excursions', '/educational-excursions', 'fa-compass'],
            ['Fee Structure', '/fee-structure', 'fa-receipt'],
        ]],
        ['label' => 'Feedback', 'href' => '/feedback'],
        ['label' => 'Facilities', 'cols' => 2, 'items' => $facilitiesItems],
        ['label' => 'News & Events', 'items' => [
            ['Notices', '/notices', 'fa-bullhorn'],
            ['Recent Events', '/events', 'fa-calendar-days'],
        ]],
        ['label' => 'Image Gallery', 'href' => '/gallery-view'],
        ['label' => 'Admission', 'align' => 'right', 'items' => [
            ['Admission Overview', '/admission-overview', 'fa-clipboard-list'],
            ['Admission Enquiry', '/admission-enquiry', 'fa-file-pen'],
            ['Online Registration', '/online-registration', 'fa-user-plus'],
        ]],
    ];

    $social = [
        [config('school.social.facebook', '#'), 'fab fa-facebook-f', 'Facebook'],
        [config('school.social.instagram', '#'), 'fab fa-instagram', 'Instagram'],
        [config('school.social.youtube', '#'), 'fab fa-youtube', 'YouTube'],
        [config('school.social.linkedin', '#'), 'fab fa-linkedin-in', 'LinkedIn'],
    ];

    $isActive = fn (string $path) => $path !== '#' && !str_starts_with($path, '#') && request()->is(ltrim($path, '/'));
    $groupActive = fn (array $group) => collect($group['items'] ?? [])->contains(fn ($it) => $isActive($it[1]));
    $link = fn (string $href) => str_starts_with($href, '/') ? url($href) : $href;
@endphp

<style>
    [x-cloak] { display: none !important; }
</style>

{{-- Sticky on all screens: -top-9 (36px = top bar height) scrolls the utility bar away while keeping the navbar pinned. --}}
<header class="sticky -top-9 z-50 w-full bg-white/95 backdrop-blur-md shadow-[0_8px_30px_-12px_rgba(0,50,123,0.18)] border-b border-brand/10">

    {{-- ================= 1. TOP ANNOUNCEMENT & UTILITY BAR (h-9 = 36px) ================= --}}
    @if ($utility || count($social))
    @php
        $topPhone = config('school.phone');
        $topEmail = config('school.email');
        $alerts = [
            ['fa-bullhorn', 'Admissions Open for Session 2027–28'],
            ['fa-child-reaching', 'Pre-Nursery to Class VIII'],
            ['fa-location-dot', config('school.short_address')],
            ['fa-phone', 'Call ' . $topPhone],
        ];
    @endphp
    <div class="relative bg-brand-dark text-white text-xs">
        <div class="flex h-9 w-full items-stretch">

            {{-- Contact (laptop and up) --}}
            <div class="hidden lg:flex shrink-0 items-center gap-4 pl-6 pr-4 xl:pl-8">
                <a href="tel:{{ str_replace(' ', '', $topPhone) }}"
                    class="group inline-flex items-center gap-2 font-medium text-white/90 transition hover:text-yellow-300">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-yellow-400/15 text-yellow-300 transition group-hover:bg-yellow-400 group-hover:text-brand">
                        <i class="fas fa-phone text-[9px]"></i>
                    </span>
                    {{ $topPhone }}
                </a>
                <span class="h-3.5 w-px bg-white/20"></span>
                <a href="mailto:{{ $topEmail }}"
                    class="group inline-flex items-center gap-2 font-medium text-white/90 transition hover:text-yellow-300">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-yellow-400/15 text-yellow-300 transition group-hover:bg-yellow-400 group-hover:text-brand">
                        <i class="fas fa-envelope text-[9px]"></i>
                    </span>
                    <span class="hidden xl:inline">{{ $topEmail }}</span><span class="xl:hidden">Email Us</span>
                </a>
            </div>

            {{-- Admissions Open badge + ticker --}}
            <div class="flex min-w-0 flex-1 items-stretch">
                <span class="hidden sm:flex shrink-0 items-center gap-2 bg-yellow-400 pl-4 pr-6 text-[11px] font-extrabold uppercase tracking-wider text-brand [clip-path:polygon(0_0,100%_0,calc(100%-10px)_100%,0_100%)]">
                    <span class="relative flex h-2 w-2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-500 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-red-600"></span>
                    </span>
                    Admissions Open
                </span>
                <button type="button" onclick="openEnquiryForm()" aria-label="Admissions Open for Session 2027–28. Open the enquiry form"
                    class="ticker relative min-w-0 flex-1 overflow-hidden text-left [mask-image:linear-gradient(to_right,transparent,#000_4%,#000_96%,transparent)]">
                    <span class="ticker-track inline-flex h-full items-center whitespace-nowrap">
                        @for ($copy = 0; $copy < 2; $copy++)
                            <span class="inline-flex items-center" @if ($copy) aria-hidden="true" @endif>
                                @foreach ($alerts as [$fa, $text])
                                    <span class="inline-flex items-center gap-2 px-6 {{ $loop->first ? 'font-semibold text-yellow-300' : 'text-white/90' }}">
                                        <i class="fas {{ $fa }} text-[11px] text-yellow-300"></i>{{ $text }}
                                    </span>
                                    <span class="text-yellow-300/40">&bull;</span>
                                @endforeach
                            </span>
                        @endfor
                    </span>
                </button>
            </div>
            <style>
                .ticker-track { animation: ticker-move 28s linear infinite; }
                .ticker:hover .ticker-track, .ticker:focus .ticker-track { animation-play-state: paused; }
                @keyframes ticker-move { from { transform: translateX(0); } to { transform: translateX(-50%); } }
                @media (prefers-reduced-motion: reduce) { .ticker-track { animation: none; } }
            </style>

            {{-- Utility links + social --}}
            <div class="flex shrink-0 items-center gap-3.5 bg-black/20 pl-4 pr-4 sm:pr-6 xl:pr-8">
                @if ($utility)
                    <nav class="hidden md:flex items-center gap-4" aria-label="Quick links">
                        <a href="{{ url('/mandatory-disclosure') }}" class="inline-flex items-center gap-1.5 font-medium text-white/90 transition hover:text-yellow-300">
                            <i class="fas fa-file-shield text-[11px] text-yellow-300"></i> Mandatory Disclosure
                        </a>
                        <a href="{{ url('/careers') }}" class="inline-flex items-center gap-1.5 font-medium text-white/90 transition hover:text-yellow-300">
                            <i class="fas fa-briefcase text-[11px] text-yellow-300"></i> Career
                        </a>
                    </nav>
                    @if (count($social))
                        <span class="hidden md:block h-3.5 w-px bg-white/20"></span>
                    @endif
                @endif

                @if (count($social))
                    <div class="flex items-center gap-1.5">
                        @foreach ($social as [$href, $icon, $name])
                            <a href="{{ $href }}" @if ($href !== '#') target="_blank" rel="noopener" @else onclick="return false;" @endif aria-label="{{ $name }}"
                                class="flex h-6 w-6 items-center justify-center rounded-full bg-white/10 text-[10px] text-white ring-1 ring-white/15 transition duration-200 hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
                                <i class="{{ $icon }}"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
        <span class="pointer-events-none absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-yellow-400/70 to-transparent"></span>
    </div>
    @endif

    {{-- ================= 2. MAIN NAVIGATION BAR ================= --}}
    <div class="mx-auto flex w-full max-w-[1600px] items-center justify-between gap-3 px-4 py-2 sm:px-6 xl:px-8">

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="group shrink-0 flex items-center gap-3 py-0.5">
            <img src="{{ asset('sudharsan-logo-city.png') }}" alt="Sudarshan Central School, Patna City"
                class="h-14 w-auto transition duration-300 group-hover:scale-[1.03] sm:h-16 xl:h-[4.75rem]">
        </a>

        {{-- Center Pill Navigation Dock (desktop xl+) --}}
        <nav aria-label="Main navigation"
            class="hidden xl:flex items-center gap-0.5 rounded-full bg-[#F5F8FD] p-1.5 ring-1 ring-brand/10 shadow-inner">

            <a href="{{ url('/') }}"
                class="whitespace-nowrap rounded-full px-3 2xl:px-4 py-2 text-[12.5px] 2xl:text-[13px] font-semibold transition duration-200 {{ request()->is('/') ? 'bg-brand text-white shadow-md shadow-brand/25' : 'text-slate-700 hover:bg-white hover:text-brand hover:shadow-sm' }}">
                Home
            </a>

            @foreach ($menu as $group)
                @if (isset($group['href']))
                    <a href="{{ $link($group['href']) }}"
                        @if ($group['href'] === '#') onclick="return false;" title="Coming soon" @endif
                        class="whitespace-nowrap rounded-full px-3 2xl:px-4 py-2 text-[12.5px] 2xl:text-[13px] font-semibold transition duration-200 {{ $isActive($group['href']) ? 'bg-brand text-white shadow-md shadow-brand/25' : 'text-slate-700 hover:bg-white hover:text-brand hover:shadow-sm' }}">
                        {{ $group['label'] }}
                    </a>
                    @continue
                @endif

                @php
                    $isGroupActive = $groupActive($group);
                    $isTwoCol = !empty($group['cols']) && $group['cols'] === 2;
                    $alignRight = ($group['align'] ?? 'left') === 'right';
                @endphp

                <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                    <button type="button" @click="open = !open"
                        class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-3 2xl:px-4 py-2 text-[12.5px] 2xl:text-[13px] font-semibold transition duration-200 focus:outline-none {{ $isGroupActive ? 'bg-brand text-white shadow-md shadow-brand/25' : 'text-slate-700 hover:bg-white hover:text-brand hover:shadow-sm' }}"
                        :class="open && !@js($isGroupActive) ? 'bg-white text-brand shadow-sm' : ''">
                        <span>{{ $group['label'] }}</span>
                        <i class="fas fa-chevron-down text-[9px] opacity-75 transition-transform duration-200"
                            :class="open ? 'rotate-180' : ''"></i>
                    </button>

                    {{-- Popover Dropdown --}}
                    <div x-show="open" x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1.5 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                        x-transition:leave-end="opacity-0 translate-y-1.5 scale-95"
                        class="absolute {{ $alignRight ? 'right-0' : 'left-0' }} top-full z-50 pt-2.5">

                        <div class="{{ $isTwoCol ? 'w-[28rem]' : 'w-64' }} overflow-hidden rounded-2xl bg-white p-2 shadow-2xl shadow-brand/15 ring-1 ring-brand/10">
                            <div class="mb-1.5 flex items-center justify-between border-b border-slate-100 px-3 py-1.5">
                                <span class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-yellow-600">{{ $group['label'] }}</span>
                                <span class="h-1 w-6 rounded-full bg-yellow-400"></span>
                            </div>

                            <ul class="{{ $isTwoCol ? 'grid grid-cols-2 gap-1' : 'space-y-0.5' }}">
                                @foreach ($group['items'] as $item)
                                    @php
                                        [$text, $href] = $item;
                                        $itemIcon = $item[2] ?? 'fa-angle-right';
                                        $activeItem = $isActive($href);
                                    @endphp
                                    <li>
                                        <a href="{{ $link($href) }}"
                                            @if ($href === '#') onclick="return false;" title="Coming soon" @endif
                                            class="group/item flex items-center gap-2.5 rounded-xl px-2.5 py-2 text-[13px] font-medium transition {{ $activeItem ? 'bg-brand text-white font-semibold shadow-sm' : 'text-slate-700 hover:bg-[#F5F8FD] hover:text-brand' }}">
                                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-[11px] transition {{ $activeItem ? 'bg-yellow-400 text-brand' : 'bg-[#F5F8FD] text-brand group-hover/item:bg-yellow-400 group-hover/item:text-brand' }}">
                                                <i class="fas {{ $itemIcon }}"></i>
                                            </span>
                                            <span class="truncate">{{ $text }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach

            <a href="{{ url('/contact') }}"
                class="whitespace-nowrap rounded-full px-3 2xl:px-4 py-2 text-[12.5px] 2xl:text-[13px] font-semibold transition duration-200 {{ request()->is('contact') ? 'bg-brand text-white shadow-md shadow-brand/25' : 'text-slate-700 hover:bg-white hover:text-brand hover:shadow-sm' }}">
                Contact Us
            </a>
        </nav>

        {{-- Right Actions --}}
        <div class="flex shrink-0 items-center gap-2.5 sm:gap-3">

            {{-- Admission Enquiry Pill CTA --}}
            <button type="button" onclick="openEnquiryForm()"
                class="group inline-flex items-center gap-2 rounded-full bg-yellow-400 py-2 pl-2.5 pr-4 sm:pr-5 text-xs sm:text-[13px] font-extrabold text-brand shadow-md shadow-yellow-400/25 ring-1 ring-yellow-500/20 transition duration-300 hover:-translate-y-0.5 hover:bg-brand hover:text-white hover:shadow-brand/25">
                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand text-[11px] text-yellow-400 transition group-hover:bg-yellow-400 group-hover:text-brand">
                    <i class="fas fa-file-pen"></i>
                </span>
                <span class="hidden sm:inline">Admission Enquiry</span><span class="sm:hidden">Enquiry</span>
            </button>

            {{-- Mobile / Tablet Menu Button --}}
            <button type="button" onclick="toggleDrawer()" aria-label="Open menu"
                class="xl:hidden flex h-11 w-11 items-center justify-center rounded-full bg-[#F5F8FD] text-brand ring-1 ring-brand/15 transition hover:bg-brand hover:text-white focus:outline-none">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
        </div>
    </div>
</header>
