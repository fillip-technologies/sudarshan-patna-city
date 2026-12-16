{{--
    Homepage "The Manager - Message" / "The Principal - Message" section.
    Redesigned 2026-12-14: two profile cards, each with a blank photo slot (the real photos will be added later).
    To add a photo later: replace the placeholder <div data-photo-slot> with
    <img src="{{ asset($leader['photo']) }}" alt="{{ $leader['name'] }}" style="object-position: {{ $leader['focus'] }}" class="h-full w-full object-cover">
    Content: resources/data/leaders.php
--}}
@php $leaders = array_intersect_key(include resource_path('data/leaders.php'), array_flip(['manager', 'principal'])); @endphp

<section id="messages" class="relative w-full overflow-hidden bg-[#F5F8FD] py-16 md:py-24">
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mx-auto max-w-2xl text-center">
            <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                <span class="h-0.5 w-8 bg-yellow-400"></span>Leadership<span class="h-0.5 w-8 bg-yellow-400"></span>
            </p>
            <h2 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">Words From Our Leaders</h2>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-2">
            @foreach ($leaders as $leader)
                <article class="group relative flex flex-col overflow-hidden rounded-[2rem] bg-white shadow-lg shadow-brand/10 ring-1 ring-brand/10 transition duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-brand/20 sm:flex-row">

                    @if (!empty($leader['show_photo']) && !empty($leader['photo']))
                        <div class="relative aspect-square w-full shrink-0 overflow-hidden bg-slate-100 sm:aspect-auto sm:w-2/5 sm:min-h-[22rem]">
                            <img src="{{ asset($leader['photo']) }}" alt="{{ $leader['name'] }}"
                                style="object-position: {{ $leader['focus'] ?? '50% 20%' }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                    @else
                        {{-- Blank photo slot (add image later) --}}
                        <div data-photo-slot
                            class="relative flex min-h-[15rem] w-full items-center justify-center bg-gradient-to-br from-brand to-brand-dark sm:w-2/5 sm:min-h-[22rem]">
                            <span class="absolute inset-4 rounded-2xl border-2 border-dashed border-white/25"></span>
                            <span class="pointer-events-none absolute -right-10 -top-10 h-36 w-36 rounded-full bg-yellow-400/15"></span>
                            <i class="fas fa-user text-6xl text-white/25"></i>
                        </div>
                    @endif

                    {{-- Content --}}
                    <div class="relative flex flex-1 flex-col justify-center p-7 sm:p-9">
                        <i class="fas fa-quote-right absolute right-7 top-6 text-5xl text-brand/5"></i>

                        <span class="inline-flex w-fit items-center gap-2 rounded-full bg-yellow-400 px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-brand">
                            {{ $leader['title'] }}
                        </span>

                        <h3 class="mt-5 text-2xl font-extrabold leading-tight text-brand">{{ $leader['name'] }}</h3>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $leader['role'] }}</p>

                        <p class="mt-5 border-l-4 border-yellow-400 pl-4 text-base font-medium italic leading-relaxed text-slate-700">
                            "{{ $leader['tagline'] }}"
                        </p>

                        <a href="{{ url($leader['slug']) }}"
                            class="mt-7 inline-flex w-fit items-center gap-3 rounded-full bg-brand px-6 py-3 text-sm font-bold text-white shadow-md transition duration-300 hover:bg-yellow-400 hover:text-brand">
                            Read Full Message
                            <i class="fas fa-arrow-right text-xs transition-transform duration-300 group-hover:translate-x-1"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
