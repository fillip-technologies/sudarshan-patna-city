{{--
    Full leadership message page body (/founder-message, /manager-message, /principal-message) — v3 UI (2026-12-14).
    @props key = 'founder' | 'manager' | 'principal' (content in resources/data/leaders.php).
    Master Poppins font, brand blue (#00327b / brand-dark) + yellow-400 + white on #F5F8FD.
--}}
@props(['key'])

@php
    $all = include resource_path('data/leaders.php');
    $leader = $all[$key];
    $others = array_filter($all, fn ($k) => $k !== $key, ARRAY_FILTER_USE_KEY);
    $tabIcons = [
        'founder'          => 'fa-feather-pointed',
        'managing-trustee' => 'fa-landmark',
        'manager'          => 'fa-user-tie',
        'principal'        => 'fa-chalkboard-user',
    ];
@endphp

<section class="relative w-full overflow-hidden bg-[#F5F8FD] py-12 md:py-20">
    <span class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-yellow-400/10 blur-3xl"></span>
    <span class="pointer-events-none absolute -right-24 bottom-10 h-80 w-80 rounded-full bg-brand/5 blur-3xl"></span>

    <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        {{-- Leadership Switcher Tabs --}}
        <div class="mb-10 flex flex-wrap items-center justify-center gap-2.5 sm:gap-3">
            @foreach ($all as $k => $item)
                @php $active = $k === $key; @endphp
                <a href="{{ url($item['slug']) }}"
                    class="inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider transition duration-300 {{ $active ? 'bg-brand text-white shadow-lg shadow-brand/25' : 'bg-white text-brand shadow-sm ring-1 ring-brand/15 hover:bg-yellow-400' }}">
                    <i class="fas {{ $tabIcons[$k] ?? 'fa-user' }} text-[11px] {{ $active ? 'text-yellow-400' : 'text-brand/70' }}"></i>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        <div class="grid items-start gap-8 lg:grid-cols-[20rem_1fr] lg:gap-12">

            {{-- Sticky Portrait & Profile Card --}}
            <aside class="space-y-5 lg:sticky lg:top-24">
                <div class="overflow-hidden rounded-[2rem] bg-white p-3.5 shadow-xl shadow-brand/10 ring-1 ring-brand/10">
                    <div class="relative overflow-hidden rounded-[1.5rem] bg-slate-100">
                        @if (!empty($leader['show_photo']) && !empty($leader['photo']))
                            <img src="{{ asset($leader['photo']) }}" alt="{{ $leader['name'] }}"
                                style="object-position: {{ $leader['focus'] }}"
                                class="aspect-[4/5] w-full object-cover">
                        @else
                            <div data-photo-slot
                                class="relative flex aspect-[4/5] w-full flex-col items-center justify-center bg-gradient-to-br from-brand to-brand-dark text-white">
                                <span class="absolute inset-4 rounded-2xl border-2 border-dashed border-white/25"></span>
                                <span class="pointer-events-none absolute -right-10 -top-10 h-36 w-36 rounded-full bg-yellow-400/15"></span>
                                <i class="fas fa-user text-6xl text-white/25"></i>
                            </div>
                        @endif
                        <span class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-brand-dark/70 to-transparent"></span>
                        <span class="absolute left-3.5 top-3.5 inline-flex items-center gap-1.5 rounded-full bg-yellow-400 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand shadow-md">
                            <i class="fas {{ $tabIcons[$key] ?? 'fa-user' }} text-[9px]"></i>
                            {{ ucwords(str_replace(['-', '_'], ' ', $key)) }}
                        </span>
                    </div>

                    <div class="px-2 pb-2 pt-4 text-center lg:text-left">
                        <h2 class="text-xl font-extrabold leading-snug text-brand">{{ $leader['name'] }}</h2>
                        <p class="mt-1 text-xs font-bold uppercase tracking-wider text-yellow-600">{{ $leader['role'] }}</p>
                        <p class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium text-slate-500">
                            <i class="fas fa-location-dot text-[10px] text-brand/60"></i>
                            {{ config('school.full_name') }}
                        </p>
                    </div>
                </div>

                @if ($leader['intro'])
                    <div class="rounded-[1.5rem] bg-gradient-to-br from-brand to-brand-dark p-5 text-sm leading-relaxed text-blue-50 shadow-lg shadow-brand/15">
                        <p class="mb-1.5 text-[10px] font-extrabold uppercase tracking-[0.2em] text-yellow-300">Overview</p>
                        <p>{{ $leader['intro'] }}</p>
                    </div>
                @endif
            </aside>

            {{-- Message Article Card --}}
            <div class="min-w-0 space-y-8">
                <article class="rounded-[2rem] bg-white p-6 shadow-xl shadow-brand/10 ring-1 ring-brand/10 sm:p-9 lg:p-11">
                    <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                        <span class="h-0.5 w-8 bg-yellow-400"></span>
                        {{ $leader['label'] }}
                    </p>
                    <h1 class="mt-3 text-2xl font-extrabold leading-tight text-brand sm:text-3xl md:text-4xl">
                        {{ $leader['heading'] ?? $leader['label'] }}
                    </h1>
                    <span class="mt-4 block h-1 w-16 rounded-full bg-yellow-400"></span>

                    <div class="mt-7 space-y-5 text-[15px] leading-8 text-slate-700 sm:text-base md:text-[17px]">
                        @if ($leader['greeting'])
                            <p class="font-bold text-brand">{{ $leader['greeting'] }}</p>
                        @endif
                        @foreach ($leader['paragraphs'] as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>

                    @if ($leader['quote'])
                        <blockquote class="relative mt-8 overflow-hidden rounded-2xl bg-gradient-to-br from-brand via-brand to-brand-dark p-6 text-white shadow-lg sm:p-7">
                            <i class="fas fa-quote-right absolute -bottom-3 right-4 text-6xl text-white/10"></i>
                            <i class="fas fa-quote-left text-xl text-yellow-400"></i>
                            <p class="relative mt-2 text-base font-semibold leading-relaxed sm:text-lg">{{ $leader['quote'] }}</p>
                        </blockquote>
                    @endif

                    @if ($leader['closing'])
                        <p class="mt-7 text-[15px] font-medium leading-8 text-slate-700 sm:text-base">{{ $leader['closing'] }}</p>
                    @endif

                    <div class="mt-9 flex items-center gap-4 border-t border-slate-100 pt-7">
                        <span class="h-12 w-1.5 rounded-full bg-yellow-400"></span>
                        <div class="text-sm leading-6">
                            @if ($leader['signoff'][0])<p class="text-slate-500">{{ $leader['signoff'][0] }}</p>@endif
                            @foreach (array_slice($leader['signoff'], 1) as $i => $line)
                                <p class="{{ $i === 0 ? 'text-lg font-extrabold text-brand' : 'text-xs font-bold uppercase tracking-wider text-slate-500' }}">{{ $line }}</p>
                            @endforeach
                        </div>
                    </div>
                </article>

                {{-- Other Leadership Messages --}}
                <div>
                    <p class="mb-4 text-xs font-extrabold uppercase tracking-[0.2em] text-slate-500">Also Read From Our Leadership</p>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($others as $otherKey => $other)
                            <a href="{{ url($other['slug']) }}"
                                class="group flex items-center gap-4 rounded-[1.5rem] bg-white p-4 shadow-md shadow-brand/5 ring-1 ring-brand/10 transition duration-300 hover:-translate-y-1 hover:bg-brand hover:shadow-xl">
                                @if (!empty($other['show_photo']) && !empty($other['photo']))
                                    <img src="{{ asset($other['photo']) }}" alt="{{ $other['name'] }}" style="object-position: {{ $other['focus'] }}"
                                        class="h-16 w-16 shrink-0 rounded-2xl object-cover ring-2 ring-yellow-400">
                                @else
                                    <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-brand to-brand-dark text-xl text-white/40 ring-2 ring-yellow-400">
                                        <i class="fas fa-user"></i>
                                    </span>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-yellow-600 group-hover:text-yellow-300">
                                        {{ $other['label'] }}
                                    </p>
                                    <p class="mt-0.5 truncate text-base font-extrabold text-brand group-hover:text-white">{{ $other['name'] }}</p>
                                    <p class="truncate text-xs text-slate-500 group-hover:text-blue-100">{{ $other['role'] }}</p>
                                </div>
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#F5F8FD] text-xs text-brand transition group-hover:bg-yellow-400">
                                    <i class="fas fa-arrow-right"></i>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
