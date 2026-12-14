{{--
    Homepage "Our Facilities" section (Sudarshan Central School, Patna City).
    Redesigned 2026-12-14 (v3): tall portrait photo cards. Each card shows photo + glass title bar;
    on hover (always visible on touch screens) the card reveals its summary and an Explore link.
    Reads resources/data/facilities.php. Font comes from the master layout.
--}}
@php
    $facilities = array_values(array_filter(
        include resource_path('data/facilities.php'),
        fn ($f) => empty($f['hidden'])
    ));
    $photo = fn ($p) => $p && file_exists(public_path($p)) ? asset($p) : null;
@endphp

<section id="facilities" class="relative w-full overflow-hidden bg-white py-16 md:py-24">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-gradient-to-b from-[#F5F8FD] to-transparent"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="mx-auto max-w-2xl text-center">
            <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                <span class="h-0.5 w-8 bg-yellow-400"></span>
                Facilities &amp; Infrastructure
                <span class="h-0.5 w-8 bg-yellow-400"></span>
            </p>
            <h2 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">Spaces Built for Joyful Learning</h2>
            <p class="mt-4 text-sm leading-relaxed text-slate-600 md:text-base">
                We strive to provide a comfortable, supportive and engaging learning environment across academics,
                sports, arts and practical exploration.
            </p>
        </div>

        {{-- Portrait cards (4 columns x 2 rows = 8 visible facilities) --}}
        <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($facilities as $i => $f)
                @php $img = $photo($f['home']); @endphp
                <a href="{{ url($f['slug']) }}"
                    class="group relative block aspect-[3/4] overflow-hidden rounded-[1.75rem] bg-brand shadow-lg shadow-brand/10 ring-1 ring-brand/10 transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand/30">

                    @if ($img)
                        <img src="{{ $img }}" alt="{{ $f['title'] }} at Sudarshan Central School, Patna City" loading="lazy"
                            @if (!empty($f['home_pos'])) style="object-position: {{ $f['home_pos'] }}" @endif
                            class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-110">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-brand to-brand-dark">
                            <i class="fas {{ $f['icon'] }} text-7xl text-white/20"></i>
                        </div>
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/30 to-transparent transition-opacity duration-500 group-hover:from-brand-dark/95 group-hover:via-brand-dark/70"></div>

                    {{-- Number --}}
                    <span class="absolute left-5 top-4 text-4xl font-black leading-none text-white/30 transition duration-500 group-hover:text-yellow-400">
                        {{ sprintf('%02d', $i + 1) }}
                    </span>

                    {{-- Arrow --}}
                    <span class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-brand shadow-md transition duration-500 group-hover:rotate-[-45deg] group-hover:bg-yellow-400">
                        <i class="fas fa-arrow-right text-xs"></i>
                    </span>

                    {{-- Bottom content --}}
                    <div class="absolute inset-x-0 bottom-0 p-5">
                        <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-yellow-400 text-base text-brand shadow-md">
                            <i class="fas {{ $f['icon'] }}"></i>
                        </span>
                        <h3 class="mt-3 text-lg font-bold leading-snug text-white">{{ $f['title'] }}</h3>
                        <span class="mt-2 block h-0.5 w-10 bg-yellow-400 transition-all duration-500 group-hover:w-full"></span>

                        @if (!empty($f['summary']))
                            {{-- hidden on desktop until hover, always shown on touch screens --}}
                            <div class="grid transition-all duration-500 [grid-template-rows:1fr] lg:[grid-template-rows:0fr] lg:group-hover:[grid-template-rows:1fr]">
                                <div class="overflow-hidden">
                                    <p class="pt-3 text-sm leading-relaxed text-blue-100">{{ $f['summary'] }}</p>
                                    <span class="mt-3 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-yellow-300">
                                        Explore <i class="fas fa-arrow-right text-[10px]"></i>
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
