{{--
    Homepage "Media Coverage" section: newspaper clippings from Admin > Media Coverage (newest added first).
    Replaced "Recent Activities" on 2026-12-23. One large clipping on the left, the others in a list on the right that
    moves upward non-stop (pauses on hover / keyboard focus; stays still when there are fewer than five).
    Each opens its own page (/media-coverage/{id}); "View All News" opens /media-coverage.
    Hidden when there are no clippings.
--}}
@props(['items' => collect()])

@if ($items->count())
@php
    $meta = fn ($m) => collect([$m->newspaper, $m->published_on?->format('d M Y')])->filter()->implode(' · ') ?: 'Newspaper Report';
    $featured = $items->first();
    $more = $items->slice(1, 12)->values();
    $scroll = $more->count() >= 5;
@endphp

<style>
    @keyframes mc-scroll-up { from { transform: translateY(0); } to { transform: translateY(-50%); } }
    .mc-viewport {
        -webkit-mask-image: linear-gradient(to bottom, transparent, #000 4%, #000 96%, transparent);
        mask-image: linear-gradient(to bottom, transparent, #000 4%, #000 96%, transparent);
    }
    .mc-ticker { animation: mc-scroll-up var(--mc-speed, 32s) linear infinite; will-change: transform; }
    .mc-viewport:hover .mc-ticker,
    .mc-viewport:focus-within .mc-ticker { animation-play-state: paused; }
    @media (prefers-reduced-motion: reduce) {
        .mc-ticker { animation: none; }
        .mc-viewport { overflow-y: auto; -webkit-mask-image: none; mask-image: none; }
    }
</style>

<section id="media-coverage" class="w-full bg-[#F5F8FD] py-16 md:py-24">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Heading --}}
        <div class="flex flex-col items-center justify-between gap-6 text-center md:flex-row md:items-end md:text-left">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                    <span class="h-0.5 w-8 bg-yellow-400"></span> In the News <span class="h-0.5 w-8 bg-yellow-400 md:hidden"></span>
                </p>
                <h2 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">Media Coverage</h2>
                <p class="mt-2.5 text-sm leading-relaxed text-slate-600 md:text-base">
                    Our students and school events as reported by local newspapers.
                </p>
            </div>
            <a href="{{ url('media-coverage') }}"
                class="group inline-flex shrink-0 items-center gap-2.5 rounded-full bg-brand px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand/20 transition duration-300 hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
                View All News <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-0.5"></i>
            </a>
        </div>

        <div class="mt-10 grid gap-6 {{ $more->isNotEmpty() ? 'lg:grid-cols-[1.15fr_1fr]' : 'mx-auto max-w-3xl' }}">

            {{-- Main news --}}
            <a href="{{ url('media-coverage/' . $featured->id) }}"
                class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-xl shadow-brand/10 ring-1 ring-brand/10 transition duration-300 hover:shadow-2xl hover:shadow-brand/20">
                <span class="relative block min-h-[15rem] flex-1 bg-gradient-to-br from-brand to-brand-dark sm:min-h-[22rem]">
                    <img src="{{ asset($featured->image) }}" alt="Newspaper clipping: {{ $featured->title }}" loading="lazy"
                        class="absolute inset-0 h-full w-full object-contain p-5 drop-shadow-2xl transition duration-500 group-hover:scale-[1.02] sm:p-7">
                </span>
                <span class="block border-t-4 border-yellow-400 p-6 sm:p-7">
                    <span class="inline-flex items-center gap-2 rounded-full bg-brand-light px-3 py-1 text-xs font-semibold text-brand">
                        <i class="far fa-newspaper"></i>{{ $meta($featured) }}
                    </span>
                    <span class="mt-3 block text-xl font-bold leading-relaxed text-brand sm:text-2xl sm:leading-relaxed">{{ $featured->title }}</span>
                    @if ($featured->description)
                        <span class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ $featured->description }}</span>
                    @endif
                    <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-brand">
                        Read Full News <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                    </span>
                </span>
            </a>

            {{-- More news --}}
            @if ($more->isNotEmpty())
                {{-- On desktop the list is exactly as tall as the main news card --}}
                <div class="relative">
                    <div class="{{ $scroll ? 'mc-viewport h-[27rem] overflow-hidden lg:absolute lg:inset-0 lg:h-auto' : 'h-full' }}">
                        <div class="{{ $scroll ? 'mc-ticker' : 'h-full' }}" style="--mc-speed: {{ $more->count() * 4 }}s">
                            {{-- printed twice for the endless loop --}}
                            @foreach ($scroll ? [0, 1] : [0] as $copy)
                                <div class="flex flex-col gap-4 {{ $scroll ? 'px-1 pb-4' : 'h-full' }}" @if ($copy) aria-hidden="true" @endif>
                                @foreach ($more as $item)
                                    <a href="{{ url('media-coverage/' . $item->id) }}" @if ($copy) tabindex="-1" @endif
                                        class="group flex {{ $scroll ? '' : 'flex-1' }} items-center gap-4 rounded-2xl bg-white p-3.5 shadow-md shadow-brand/5 ring-1 ring-brand/10 transition duration-300 hover:shadow-xl hover:shadow-brand/15 hover:ring-brand/30 sm:gap-5 sm:p-4">
                                        <span class="block h-24 w-28 shrink-0 overflow-hidden rounded-xl bg-slate-100 ring-1 ring-slate-200 sm:h-28 sm:w-40">
                                            <img src="{{ asset($item->image) }}" alt="" loading="lazy"
                                                class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105">
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block truncate text-xs font-semibold text-yellow-700">{{ $meta($item) }}</span>
                                            <span class="mt-1 line-clamp-2 text-[15px] font-bold leading-relaxed text-brand sm:text-base sm:leading-relaxed">{{ $item->title }}</span>
                                            <span class="mt-1.5 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition group-hover:text-brand">
                                                Read News <i class="fas fa-arrow-right text-[10px] transition-transform group-hover:translate-x-0.5"></i>
                                            </span>
                                        </span>
                                    </a>
                                @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endif
