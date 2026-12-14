{{--
    Site footer (all pages) — v3 UI & Patna City details (2026-12-14).
    Source of truth: SCHOOL_DETAILS.md.
    Columns: Brand identity + motto + social | Quick links | Facilities (active from facilities.php) | Contact glass card.
    Master Poppins font, brand blue (#00327b / brand-dark) + yellow-400 + white.
--}}
@php
    $phones = config('school.phones');
    $email = config('school.email');
    $address = config('school.address');

    $quickLinks = [
        ['About Us', url('about-school')],
        ['Notices', url('notices')],
        ['Recent Events', url('events')],
        ['Admission Process', url('admission-overview')],
        ['Mandatory Disclosure', url('mandatory-disclosure')],
        ['Gallery', url('gallery-view')],
        ['Careers', url('careers')],
        ['Contact Us', url('contact')],
    ];

    $facilityLinks = array_map(
        fn ($f) => [$f['title'], url($f['slug']), $f['icon'] ?? 'fa-angle-right'],
        array_slice(array_values(array_filter(
            include resource_path('data/facilities.php'),
            fn ($f) => empty($f['hidden'])
        )), 0, 8)
    );

    $social = [
        [config('school.social.facebook', '#'), 'fab fa-facebook-f', 'Facebook'],
        [config('school.social.instagram', '#'), 'fab fa-instagram', 'Instagram'],
        [config('school.social.youtube', '#'), 'fab fa-youtube', 'YouTube'],
        [config('school.social.linkedin', '#'), 'fab fa-linkedin-in', 'LinkedIn'],
    ];
@endphp

<footer class="relative overflow-hidden bg-gradient-to-b from-brand to-brand-dark text-sm text-blue-100">
    {{-- Top yellow accent bar & subtle background pattern --}}
    <div class="h-1 w-full bg-yellow-400"></div>
    <div class="pointer-events-none absolute inset-0 opacity-[0.04]"
        style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 22px 22px;"></div>
    <span class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-yellow-400/10 blur-3xl"></span>

    <div class="relative mx-auto max-w-7xl px-4 pb-12 pt-10 sm:px-6 lg:px-8">

        {{-- Top Brand Motto & Quick Action Banner --}}
        <div class="mb-10 flex flex-col items-start justify-between gap-4 rounded-2xl bg-white/[0.07] px-5 py-4 ring-1 ring-white/15 backdrop-blur-sm sm:flex-row sm:items-center sm:px-7">
            <div class="flex items-center gap-3.5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-yellow-400 text-brand shadow-md">
                    <i class="fas fa-graduation-cap"></i>
                </span>
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-yellow-300">Admissions Open • Session 2027–28</p>
                    <p class="text-sm font-semibold text-white sm:text-base">“Learn Today, Lead Tomorrow!” — Pre-Nursery to Class VIII</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="openEnquiryForm()"
                    class="inline-flex items-center gap-2 rounded-full bg-yellow-400 px-5 py-2 text-xs font-extrabold uppercase tracking-wider text-brand shadow-md transition hover:-translate-y-0.5 hover:bg-white">
                    <i class="fas fa-file-pen"></i> Apply / Enquire
                </button>
                <a href="tel:{{ str_replace(' ', '', $phones[0]) }}"
                    class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-semibold text-white ring-1 ring-white/20 transition hover:bg-white hover:text-brand">
                    <i class="fas fa-phone text-yellow-300"></i> {{ $phones[0] }}
                </a>
            </div>
        </div>

        {{-- Main 4-Column Grid --}}
        <div class="grid grid-cols-2 gap-x-6 gap-y-10 lg:grid-cols-[1.35fr_0.75fr_0.9fr_1.2fr] lg:gap-8">

            {{-- Column 1: Logo + About + Social --}}
            <div class="col-span-2 lg:col-span-1">
                <a href="{{ url('/') }}" class="group inline-flex items-center gap-4">
                    <span class="shrink-0 rounded-2xl bg-white px-2.5 py-2 shadow-xl ring-2 ring-yellow-400/70 transition duration-300 group-hover:scale-105">
                        <img src="{{ asset('sudharsan-logo-city.png') }}" alt="Sudarshan Central School, Patna City logo"
                            class="h-20 w-auto object-contain sm:h-24" loading="lazy">
                    </span>
                    <span>
                        <span class="block text-lg font-extrabold leading-tight text-white">Sudarshan Central School</span>
                        <span class="mt-1 inline-flex items-center gap-1.5 text-xs font-semibold text-yellow-300">
                            <i class="fas fa-location-dot text-[10px]"></i> Patna City &bull; Est. 2001
                        </span>
                    </span>
                </a>

                <p class="mt-5 text-[13.5px] leading-7 text-blue-100/90">
                    Established on 1st January 2001 and managed by Acharya Sudarshan Foundation, nurturing young minds with
                    quality education, discipline, creativity and strong moral values.
                </p>

                <div class="mt-5 flex items-center gap-2">
                    @foreach ($social as [$href, $icon, $label])
                        <a href="{{ $href }}" @if ($href !== '#') target="_blank" rel="noopener" @else onclick="return false;" @endif aria-label="{{ $label }}"
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-white/15 transition duration-200 hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
                            <i class="{{ $icon }}"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Column 2: Quick Links --}}
            <div>
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-white">Quick Links</h3>
                <span class="mt-2 block h-0.5 w-10 rounded-full bg-yellow-400"></span>
                <ul class="mt-4 space-y-2.5">
                    @foreach ($quickLinks as [$label, $href])
                        <li>
                            <a href="{{ $href }}" class="group inline-flex items-center gap-2 text-[13.5px] text-blue-100/90 transition hover:text-yellow-300">
                                <i class="fas fa-chevron-right text-[9px] text-yellow-400 transition group-hover:translate-x-0.5"></i>
                                <span>{{ $label }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Column 3: Facilities --}}
            <div>
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-white">Facilities</h3>
                <span class="mt-2 block h-0.5 w-10 rounded-full bg-yellow-400"></span>
                <ul class="mt-4 space-y-2.5">
                    @foreach ($facilityLinks as [$label, $href, $icon])
                        <li>
                            <a href="{{ $href }}" class="group inline-flex items-center gap-2 text-[13.5px] text-blue-100/90 transition hover:text-yellow-300">
                                <i class="fas {{ $icon }} w-3.5 text-center text-[11px] text-yellow-400/90 transition group-hover:scale-110"></i>
                                <span>{{ $label }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Column 4: Contact Glass Card --}}
            <div class="col-span-2 lg:col-span-1">
                <div class="rounded-2xl bg-white/[0.06] p-5 ring-1 ring-white/15 backdrop-blur-sm">
                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-white">Contact Us</h3>
                    <span class="mt-2 block h-0.5 w-10 rounded-full bg-yellow-400"></span>

                    <ul class="mt-4 space-y-4">
                        <li class="flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-yellow-400 text-xs text-brand shadow">
                                <i class="fas fa-location-dot"></i>
                            </span>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-yellow-300">Campus Address</p>
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode('Sudarshan Central School, ' . $address) }}"
                                    target="_blank" rel="noopener"
                                    class="mt-0.5 block text-[13px] leading-5 text-white/95 transition hover:text-yellow-300">
                                    {{ $address }}
                                </a>
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-yellow-400 text-xs text-brand shadow">
                                <i class="fas fa-phone"></i>
                            </span>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-yellow-300">Phone</p>
                                @foreach ($phones as $phone)
                                    <a href="tel:{{ str_replace(' ', '', $phone) }}"
                                        class="mt-0.5 block text-[13px] font-medium text-white/95 transition hover:text-yellow-300">
                                        {{ $phone }}
                                    </a>
                                @endforeach
                            </div>
                        </li>

                        <li class="flex items-start gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-yellow-400 text-xs text-brand shadow">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-yellow-300">Email</p>
                                <a href="mailto:{{ $email }}"
                                    class="mt-0.5 block break-all text-[13px] font-medium text-white/95 transition hover:text-yellow-300">
                                    {{ $email }}
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Copyright Bar --}}
    <div class="relative border-t border-white/10 bg-black/25">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-4 py-4 text-center text-xs text-blue-100/85 sm:px-6 md:flex-row md:text-left lg:px-8">
            <p>&copy; {{ date('Y') }} Sudarshan Central School, Patna City. All rights reserved.</p>
            <p class="hidden font-medium text-yellow-300/90 lg:block">“Education for Excellence, Values for Life!”</p>
            <p>
                Designed and developed by
                <a href="https://filliptechnologies.com/" target="_blank" rel="noopener" class="font-semibold text-yellow-300 hover:underline">Fillip Technologies</a>
            </p>
        </div>
    </div>
</footer>
