{{--
    Homepage "Our Facilities" section (Sudarshan Central School, Patna City).
    Redesigned 2026-12-14 (v3): tall portrait photo cards. Each card shows photo + glass title bar;
    on hover (always visible on touch screens) the card reveals its summary and an Explore link.
    2026-12-23: cards are in a scroller (glides non-stop and loops without a jump, because the cards are printed twice; arrows, swipe or trackpad;
    pauses on mouse hover / keyboard focus). It uses its own animation so it also moves when Windows animations are off.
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

    <div class="relative w-full">

        {{-- Section Header --}}
        <div class="mx-auto max-w-2xl px-4 text-center">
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

        {{-- Card scroller, full screen width: 6 cards on very wide screens, 5 on desktop, 4 on laptop, 3 on tablet, 1 + part of the next on mobile --}}
        <div role="region" aria-label="School facilities" class="relative mt-8"
            x-data="{
                speed: 60, {{-- pixels per second: lower = slower --}}
                pos: 0,
                target: null, {{-- set while an arrow click is moving the cards --}}
                last: 0,
                resumeAt: 0,
                visible: false,
                hover: false,
                focused: false,
                touching: false,
                loopWidth() {
                    const c = this.$refs.track.children;
                    return c[c.length / 2].offsetLeft - c[0].offsetLeft;
                },
                shift(by) {
                    this.pos += by;
                    if (this.target !== null) this.target += by;
                },
                tick(now) {
                    const t = this.$refs.track, dt = Math.min(50, now - this.last);
                    this.last = now;
                    if (this.visible) {
                        if (this.target !== null) {
                            this.pos += (this.target - this.pos) * (1 - Math.exp(-dt / 120));
                            if (Math.abs(this.target - this.pos) < 0.5) { this.pos = this.target; this.target = null; }
                            t.scrollLeft = this.pos;
                        } else if (this.hover || this.focused || this.touching || now < this.resumeAt) {
                            this.pos = t.scrollLeft; {{-- paused: follow the visitor's own scrolling --}}
                        } else {
                            this.pos += this.speed * dt / 1000;
                            if (this.pos >= this.loopWidth()) this.shift(-this.loopWidth());
                            t.scrollLeft = this.pos;
                        }
                    }
                    requestAnimationFrame((n) => this.tick(n));
                },
                move(dir) {
                    const c = this.$refs.track.children, step = c[1].offsetLeft - c[0].offsetLeft;
                    if ((this.target ?? this.pos) >= this.loopWidth() - 1) this.shift(-this.loopWidth());
                    if (dir < 0 && (this.target ?? this.pos) < step * 0.05 + 1) this.shift(this.loopWidth());
                    const at = (this.target ?? this.pos) / step;
                    this.target = (dir > 0 ? Math.floor(at + 0.05) + 1 : Math.ceil(at - 0.05) - 1) * step;
                    this.wait();
                },
                wait() { this.resumeAt = performance.now() + 2000; },
                start() {
                    new IntersectionObserver(([entry]) => {
                        this.visible = entry.isIntersecting;
                        {{-- load every photo now so none slides in blank --}}
                        if (this.visible) this.$refs.track.querySelectorAll('img').forEach(img => img.loading = 'eager');
                    }, { rootMargin: '300px' }).observe(this.$refs.track);
                    requestAnimationFrame((n) => { this.last = n; this.tick(n); });
                },
            }"
            x-init="start()"
            @pointerenter="if ($event.pointerType === 'mouse') hover = true"
            @pointerleave="if ($event.pointerType === 'mouse') hover = false"
            @focusin="if ($event.target.matches(':focus-visible')) focused = true"
            @focusout="focused = false">

            <div x-ref="track"
                @touchstart.passive="touching = true; target = null"
                @touchend.passive="touching = false; wait()" @touchcancel.passive="touching = false; wait()"
                @wheel.passive="if (Math.abs($event.deltaX) > Math.abs($event.deltaY)) { target = null; wait() }"
                class="relative flex gap-5 overflow-x-auto pb-16 pt-4 lg:pb-10 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                {{-- printed twice for the endless loop; the second copy is hidden from screen readers and the Tab key --}}
                @foreach ([false, true] as $isCopy)
                @foreach ($facilities as $i => $f)
                    @php $img = $photo($f['home']); @endphp
                    <a href="{{ url($f['slug']) }}" @if ($isCopy) aria-hidden="true" tabindex="-1" @endif
                        class="group relative block aspect-[3/4] w-[62%] shrink-0 overflow-hidden sm:w-[calc((100%-1.25rem)/2.5)] md:w-[calc((100%-2.5rem)/3)] lg:w-[calc((100%-3.75rem)/4)] xl:w-[calc((100%-5rem)/5)] min-[1800px]:w-[calc((100%-6.25rem)/6)] rounded-[1.75rem] bg-brand shadow-lg shadow-brand/10 ring-1 ring-brand/10 transition duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-brand/30">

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
                @endforeach
            </div>

            <button type="button" @click="move(-1)" aria-label="Previous facility"
                class="absolute bottom-0 left-[calc(50%-3.25rem)] z-10 lg:bottom-auto lg:left-5 lg:top-1/2 flex h-11 w-11 lg:-translate-y-1/2 items-center justify-center rounded-full bg-white text-brand shadow-lg ring-1 ring-brand/10 transition hover:bg-yellow-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-yellow-400">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" @click="move(1)" aria-label="Next facility"
                class="absolute bottom-0 right-[calc(50%-3.25rem)] z-10 lg:bottom-auto lg:right-5 lg:top-1/2 flex h-11 w-11 lg:-translate-y-1/2 items-center justify-center rounded-full bg-white text-brand shadow-lg ring-1 ring-brand/10 transition hover:bg-yellow-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-yellow-400">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</section>
