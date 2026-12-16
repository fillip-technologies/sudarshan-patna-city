{{--
    Trustees section (homepage, after the Founder's Message).
    Redesigned 2026-12-16 (v3): Foundation intro + Managing Trustee spotlight card on top,
    followed by a balanced 4-column Board of Trustees grid below.
    Photos: public/home/truste-*.jpg
    To change a name, role or photo, edit $managingTrustee / $trustees below.
      focus = which part of the photo stays in view (x% y%).
--}}
@php
    $managingTrustee = [
        'name'  => 'Dr. Coomar Arunodaya',
        'role'  => 'Managing Trustee',
        'photo' => 'home/truste-1.jpg',
        'focus' => '50% 12%',
    ];

    $trustees = [
        ['name' => 'Sri Prem Chand Singh', 'role' => 'Trustee', 'photo' => 'home/truste-3.jpg', 'focus' => '50% 25%'],
        ['name' => 'Rajni Singh',          'role' => 'Trustee', 'photo' => 'home/truste-2.jpg', 'focus' => '50% 25%'],
        ['name' => 'Ashirwad Sudarshan',   'role' => 'Trustee', 'photo' => 'home/truste-4.jpg', 'focus' => '50% 22%'],
        ['name' => 'Ayushman Sudarshan',   'role' => 'Trustee', 'photo' => 'home/truste-5.jpg', 'focus' => '50% 22%'],
    ];
@endphp

<section id="trustees" class="relative w-full overflow-hidden bg-gradient-to-br from-brand via-brand to-brand-dark py-16 md:py-24">
    {{-- Subtle background pattern & ambient glow --}}
    <div class="pointer-events-none absolute inset-0 opacity-[0.04]"
        style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24px;"></div>
    <span class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-yellow-400/10 blur-3xl"></span>
    <span class="pointer-events-none absolute -right-24 bottom-10 h-80 w-80 rounded-full bg-white/5 blur-3xl"></span>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Top Row: Foundation Info + Managing Trustee Spotlight --}}
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">

            <div class="lg:col-span-7">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-300">
                    <span class="h-0.5 w-8 bg-yellow-400"></span>
                    Managed by
                </p>
                <h2 class="mt-3 text-3xl font-extrabold leading-tight text-white sm:text-4xl md:text-[2.6rem]">
                    Acharya Sudarshan Foundation
                </h2>
                <span class="mt-4 block h-1 w-16 rounded-full bg-yellow-400"></span>

                <p class="mt-6 max-w-2xl text-base leading-relaxed text-blue-100/90 sm:text-lg">
                    Sudarshan Central School is run and managed by
                    <span class="font-semibold text-white">Acharya Sudarshan Foundation</span>, a trust committed to
                    supporting the school’s educational objectives and the development of its students.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3 text-xs font-bold uppercase tracking-wider">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-yellow-300 ring-1 ring-white/15">
                        <i class="fas fa-landmark text-[11px]"></i> Governing Trust
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-white/90 ring-1 ring-white/15">
                        <i class="fas fa-calendar-check text-[11px] text-yellow-300"></i> Est. 2001 &bull; Patna City
                    </span>
                </div>
            </div>

            {{-- Managing Trustee Spotlight Card --}}
            <div class="lg:col-span-5">
                <figure class="group mx-auto max-w-md overflow-hidden rounded-[2rem] bg-white p-3.5 shadow-2xl shadow-black/25 ring-1 ring-white/20 transition duration-500 hover:-translate-y-1.5 lg:ml-auto lg:mr-0">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-[1.4rem] bg-slate-100">
                        <img src="{{ asset($managingTrustee['photo']) }}"
                            alt="{{ $managingTrustee['name'] }}, {{ $managingTrustee['role'] }}" loading="lazy"
                            style="object-position: {{ $managingTrustee['focus'] }};"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <span class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-brand-dark/55 to-transparent"></span>
                        <span class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-yellow-400 px-3.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand shadow-md">
                            <i class="fas fa-award text-[10px]"></i>
                            {{ $managingTrustee['role'] }}
                        </span>
                    </div>
                    <figcaption class="flex items-center justify-between gap-3 px-2.5 pb-1.5 pt-4">
                        <div>
                            <p class="text-xl font-extrabold leading-snug text-brand">{{ $managingTrustee['name'] }}</p>
                            <p class="mt-0.5 text-xs font-bold uppercase tracking-wider text-yellow-600">{{ $managingTrustee['role'] }}</p>
                        </div>
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-[#F5F8FD] text-brand ring-1 ring-brand/10">
                            <i class="fas fa-user-tie text-sm"></i>
                        </span>
                    </figcaption>
                </figure>
            </div>
        </div>

        {{-- Section Sub-Divider --}}
        <div class="mt-12 flex items-center gap-4">
            <span class="h-px flex-1 bg-white/15"></span>
            <p class="text-[11px] font-extrabold uppercase tracking-[0.25em] text-yellow-300">Board of Trustees</p>
            <span class="h-px flex-1 bg-white/15"></span>
        </div>

        {{-- Bottom Row: 4 Trustees Grid --}}
        <div class="mt-7 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($trustees as $t)
                <figure class="group flex flex-col overflow-hidden rounded-[1.75rem] bg-white/10 p-3 ring-1 ring-white/15 backdrop-blur-sm transition duration-500 hover:-translate-y-1.5 hover:bg-white hover:shadow-2xl hover:shadow-black/25">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-[1.25rem] bg-slate-200">
                        <img src="{{ asset($t['photo']) }}" alt="{{ $t['name'] }}, {{ $t['role'] }}" loading="lazy"
                            style="object-position: {{ $t['focus'] }};"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <figcaption class="flex flex-1 flex-col items-center justify-center px-2 pb-2 pt-4 text-center">
                        <p class="text-base font-extrabold leading-snug text-white transition-colors duration-300 group-hover:text-brand">
                            {{ $t['name'] }}
                        </p>
                        <span class="mt-2 inline-flex items-center rounded-full bg-yellow-400/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-yellow-300 transition-colors duration-300 group-hover:bg-yellow-400 group-hover:text-brand">
                            {{ $t['role'] }}
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>

    </div>
</section>
