<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    integrity="sha512-k6RqeWeci5ZR/Lv4MR0sA0FfDOM6a+RbF2JZl3PFFxeAnXqI5UPTP6gM0HZrYI1Hko+yl8qzFZqtZKsFHjzDQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

{{--
    Phone / tablet menu drawer (redesigned 2026-12-16 to match the white desktop navbar).
    Same items, order and links as before: Home, About Us, Academics, Feedback, Facilities,
    News & Events, Image Gallery, Admission, Contact Us.
    Opened / closed by toggleDrawer() in layouts/app.blade.php (it toggles translate-x-full / translate-x-0 on #drawer).
    The backdrop (#drawerOverlay) shows by CSS when the drawer is open; tapping it closes the drawer.
--}}
@php
    $mFacilities = array_values(array_map(
        fn ($f) => [$f['title'], '/' . $f['slug']],
        array_filter(include resource_path('data/facilities.php'), fn ($f) => empty($f['hidden']))
    ));
    $mAcademics = array_map(fn ($a) => [$a['title'], '/' . $a['slug']], include resource_path('data/academics.php'));

    $mMenu = [
        ['Home', 'fa-house', '/'],
        ['About Us', 'fa-circle-info', [
            ['About School', '/about-school'],
            ['Mission & Vision', '/mission-vision'],
            ['Founder\'s Message', '/founder-message'],
            ['Managing Trustee\'s Message', '/managing-trustee-message'],
            ['Manager\'s Message', '/manager-message'],
            ['Meet the Principal', '/principal-message'],
        ]],
        ['Academics', 'fa-book-open', $mAcademics],
        ['Feedback', 'fa-comment-dots', '/feedback'],
        ['Facilities', 'fa-building-columns', $mFacilities],
        ['News & Events', 'fa-newspaper', [
            ['Notices', '/notices'],
            ['Recent Events', '/events'],
            ['Media Coverage', '/media-coverage'],
        ]],
        ['Image Gallery', 'fa-images', '/gallery-view'],
        ['Admission', 'fa-user-plus', [
            ['Admission Overview', '/admission-overview'],
            ['Admission Enquiry', '/admission-enquiry'],
            ['Online Registration', '/online-registration'],
        ]],
        ['Contact Us', 'fa-phone', '/contact'],
    ];

    $mIsActive = fn (string $path) => $path === '/' ? request()->is('/') : request()->is(ltrim($path, '/'));
    $mPhone = config('school.phone');
    $mEmail = config('school.email');
@endphp

<nav id="drawer" aria-label="Phone menu"
    class="fixed top-0 right-0 z-[1200] flex h-[100dvh] w-[86%] max-w-sm flex-col bg-white text-slate-700
        transform translate-x-full transition-transform duration-500 ease-[cubic-bezier(0.86,0,0.07,1)]
        shadow-[-20px_0_60px_-15px_rgba(0,50,123,0.35)]">

    {{-- Header: logo + close --}}
    <div class="flex shrink-0 items-center justify-between border-b border-slate-100 px-4 py-3">
        <a href="{{ url('/') }}" class="flex items-center">
            <img src="{{ asset('sudharsan-logo-city.png') }}" alt="Sudarshan Central School, Patna City" class="h-12 w-auto">
        </a>
        <button type="button" onclick="toggleDrawer()" aria-label="Close menu"
            class="flex h-10 w-10 items-center justify-center rounded-full bg-[#F5F8FD] text-brand ring-1 ring-brand/15 transition hover:bg-brand hover:text-white">
            <i class="fas fa-xmark text-lg"></i>
        </button>
    </div>

    {{-- Scrolling area --}}
    <div class="drawer-scroll flex-1 overflow-y-auto overscroll-contain">

        {{-- Quick actions --}}
        <div class="grid grid-cols-3 gap-2 px-4 pt-4">
            <a href="{{ url('/') }}"
                class="flex flex-col items-center gap-1.5 rounded-2xl bg-[#F5F8FD] py-3 text-brand ring-1 ring-brand/10 transition hover:bg-brand hover:text-white">
                <i class="fas fa-house text-base"></i>
                <span class="text-[11px] font-semibold">Home</span>
            </a>
            <a href="#open-enquiry" onclick="toggleDrawer()"
                class="flex flex-col items-center gap-1.5 rounded-2xl bg-yellow-400 py-3 text-brand shadow-sm transition hover:bg-brand hover:text-white">
                <i class="fas fa-file-pen text-base"></i>
                <span class="text-[11px] font-semibold">Enquiry</span>
            </a>
            <a href="tel:{{ str_replace(' ', '', $mPhone) }}"
                class="flex flex-col items-center gap-1.5 rounded-2xl bg-[#F5F8FD] py-3 text-brand ring-1 ring-brand/10 transition hover:bg-brand hover:text-white">
                <i class="fas fa-phone text-base"></i>
                <span class="text-[11px] font-semibold">Call Us</span>
            </a>
        </div>

        <p class="px-5 pb-2 pt-5 text-[10px] font-bold uppercase tracking-[0.2em] text-yellow-600">Menu</p>

        {{-- Menu --}}
        <ul class="space-y-1 px-3 pb-4">
            @foreach ($mMenu as [$label, $icon, $target])
                @if (is_string($target))
                    @php $on = $mIsActive($target); @endphp
                    <li>
                        <a href="{{ url($target) }}" @if ($on) aria-current="page" @endif
                            class="group flex items-center gap-3 rounded-xl px-2.5 py-2.5 text-[14px] font-medium transition {{ $on ? 'bg-brand text-white shadow-md shadow-brand/20' : 'hover:bg-[#F5F8FD] hover:text-brand' }}">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[12px] transition {{ $on ? 'bg-yellow-400 text-brand' : 'bg-[#F5F8FD] text-brand group-hover:bg-yellow-400' }}">
                                <i class="fas {{ $icon }}"></i>
                            </span>
                            <span class="flex-1">{{ $label }}</span>
                        </a>
                    </li>
                @else
                    @php $groupOn = collect($target)->contains(fn ($it) => $mIsActive($it[1])); @endphp
                    <li x-data="{ open: @js($groupOn) }">
                        <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                            class="group flex w-full items-center gap-3 rounded-xl px-2.5 py-2.5 text-left text-[14px] font-medium transition {{ $groupOn ? 'text-brand' : '' }} hover:bg-[#F5F8FD] hover:text-brand"
                            :class="open ? 'bg-[#F5F8FD] text-brand' : ''">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-[12px] transition {{ $groupOn ? 'bg-brand text-yellow-400' : 'bg-[#F5F8FD] text-brand group-hover:bg-yellow-400' }}"
                                :class="open && !@js($groupOn) ? '!bg-yellow-400' : ''">
                                <i class="fas {{ $icon }}"></i>
                            </span>
                            <span class="flex-1">{{ $label }}</span>
                            <i class="fas fa-chevron-down text-[10px] text-slate-400 transition-transform duration-200"
                                :class="open ? 'rotate-180 text-brand' : ''"></i>
                        </button>

                        <ul x-show="open" x-cloak
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-1"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            class="ml-[1.6rem] mt-1 space-y-0.5 border-l-2 border-brand/10 pb-1 pl-3">
                            @foreach ($target as [$text, $href])
                                @php $on = $mIsActive($href); @endphp
                                <li>
                                    <a href="{{ url($href) }}" @if ($on) aria-current="page" @endif
                                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-[13px] transition {{ $on ? 'bg-brand font-semibold text-white' : 'text-slate-600 hover:bg-[#F5F8FD] hover:text-brand' }}">
                                        <span class="h-1.5 w-1.5 shrink-0 rounded-full {{ $on ? 'bg-yellow-400' : 'bg-brand/25' }}"></span>
                                        {{ $text }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endif
            @endforeach
        </ul>
    </div>

    {{-- Footer: contact + enquiry --}}
    <div class="shrink-0 border-t border-slate-100 bg-[#F5F8FD] px-4 py-4">
        <a href="#open-enquiry" onclick="toggleDrawer()"
            class="flex w-full items-center justify-center gap-2 rounded-full bg-brand py-2.5 text-[13px] font-semibold text-white shadow-md shadow-brand/20 transition hover:bg-brand-dark">
            <i class="fas fa-file-pen text-yellow-400"></i> Admission Enquiry
        </a>
        <div class="mt-3 flex flex-col gap-1.5 text-[12px] text-slate-600">
            <a href="tel:{{ str_replace(' ', '', $mPhone) }}" class="inline-flex items-center gap-2 hover:text-brand">
                <i class="fas fa-phone w-4 text-center text-brand"></i>{{ $mPhone }}
            </a>
            <a href="mailto:{{ $mEmail }}" class="inline-flex min-w-0 items-center gap-2 hover:text-brand">
                <i class="fas fa-envelope w-4 text-center text-brand"></i><span class="truncate">{{ $mEmail }}</span>
            </a>
        </div>
    </div>
    <div class="h-1 shrink-0 bg-gradient-to-r from-brand via-yellow-400 to-brand"></div>
</nav>

{{-- Backdrop: visible only while the drawer is open (see CSS below). Tap to close. --}}
<div id="drawerOverlay" onclick="toggleDrawer()" aria-hidden="true"
    class="fixed inset-0 z-[1100] bg-brand-dark/50 backdrop-blur-[2px]"></div>

<style>
    #drawerOverlay { opacity: 0; pointer-events: none; transition: opacity .35s ease; }
    #drawer.translate-x-0 ~ #drawerOverlay { opacity: 1; pointer-events: auto; }

    #drawer .drawer-scroll::-webkit-scrollbar { width: 4px; }
    #drawer .drawer-scroll::-webkit-scrollbar-track { background: transparent; }
    #drawer .drawer-scroll::-webkit-scrollbar-thumb { background-color: rgba(0, 50, 123, .25); border-radius: 10px; }

    [x-cloak] { display: none !important; }
</style>
