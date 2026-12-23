{{--
    Homepage "Awards & Recognition" section (after the leadership messages).
    Left: text. Right: photo slider (Alpine.js, auto-plays, pauses on hover / keyboard focus; swipe, mouse drag or trackpad scroll).
    Photos: public/home/awards/ . To add one, put the file there and add a line below:
    [file name, description for screen readers / Google, focus point of the crop, optional zoom].
--}}
@php
    $awards = [
        ['award-1-rashtrapati-bhavan.jpg', 'Presentation at Rashtrapati Bhavan', '50% 30%'],
        ['award-2-parliament-book-launch.jpg', 'Book launch at Parliament', '50% 50%', 'scale(1.08)'], // zoomed slightly to hide the caption strip printed on the photo
        ['award-3-deputy-cm.jpg', 'Meeting with Samrat Choudhary, Bihar', '50% 40%'],
        ['award-4-maarniti-award.jpg', 'Receiving an award at the Maarniti Foundation ceremony', '50% 50%'],
        ['award-5-hindi-sahitya-sammelan.jpg', 'Honour at the Hindi Sahitya Sammelan', '50% 50%'],
        ['award-6-lions-club.jpg', 'Honour presented at the Lions Club of Pataliputra Astha', '50% 50%'],
    ];
@endphp

<section id="awards" class="w-full overflow-hidden bg-brand py-16 md:py-20">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:gap-20 lg:px-8">

        {{-- Text --}}
        <div>
            <h2 class="text-2xl font-medium leading-tight text-white sm:text-3xl lg:text-4xl">
                Awards &amp; Recognition
            </h2>
            <div class="mt-5 space-y-4 text-sm leading-relaxed text-white/85 md:text-base lg:mt-6">
                <p>
                    Since {{ config('school.established_year') }}, {{ config('school.name') }} has been recognized for its
                    dedication to quality, value-based education and for nurturing young minds with strong academics,
                    discipline, and moral values.
                </p>
                <p>
                    Guided by the ideals of Acharya Shri Sudarshan Ji Maharaj, we continue to blend modern teaching
                    practices with holistic development—building confidence, character, and excellence in every student.
                </p>
            </div>
        </div>

        {{-- Photo slider --}}
        <div role="region" aria-roledescription="carousel" aria-label="Awards and recognition photos"
            x-data="{
                current: 0,
                total: {{ count($awards) }},
                timer: null,
                dragging: false,
                startX: 0,
                moved: 0,
                wheelLock: false,
                go(i) { this.current = (i + this.total) % this.total; },
                play() {
                    this.stop();
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    this.timer = setInterval(() => this.go(this.current + 1), 4500);
                },
                stop() { clearInterval(this.timer); },
                loadAll() {
                    {{-- once the first photo is loaded, load the rest so none slides in blank --}}
                    const imgs = [...this.$refs.track.querySelectorAll('img')];
                    const rest = () => imgs.forEach(img => img.loading = 'eager');
                    imgs[0].complete ? rest() : imgs[0].addEventListener('load', rest, { once: true });
                },
                dragStart(e) {
                    if (e.button !== 0 || !e.isPrimary || e.target.closest('button')) return;
                    this.stop();
                    this.dragging = true;
                    this.startX = e.clientX;
                    this.moved = 0;
                    this.$el.setPointerCapture(e.pointerId);
                },
                dragMove(e) { if (this.dragging) this.moved = e.clientX - this.startX; },
                dragEnd(e) {
                    if (!this.dragging) return;
                    this.dragging = false;
                    if (e.type === 'pointerup' && Math.abs(this.moved) > 40) this.go(this.current + (this.moved < 0 ? 1 : -1));
                    this.moved = 0;
                    if (e.pointerType !== 'mouse' || !this.$el.matches(':hover')) this.play();
                },
                wheel(e) {
                    {{-- sideways scroll only: normal up/down page scrolling is left alone --}}
                    if (Math.abs(e.deltaX) <= Math.abs(e.deltaY)) return;
                    e.preventDefault();
                    if (this.wheelLock || Math.abs(e.deltaX) < 8) return;
                    this.wheelLock = true;
                    setTimeout(() => this.wheelLock = false, 700);
                    this.go(this.current + (e.deltaX > 0 ? 1 : -1));
                },
            }"
            x-init="loadAll(); play()"
            @pointerenter="if ($event.pointerType === 'mouse') stop()"
            @pointerleave="if ($event.pointerType === 'mouse' && !dragging) play()"
            @focusin="stop()" @focusout="play()"
            @pointerdown="dragStart($event)" @pointermove="dragMove($event)"
            @pointerup="dragEnd($event)" @pointercancel="dragEnd($event)" @wheel="wheel($event)"
            :class="dragging ? 'cursor-grabbing' : 'cursor-grab'"
            style="touch-action: pan-y"
            class="relative mx-auto aspect-[4/3] w-full max-w-[32rem] select-none overflow-hidden bg-brand-dark shadow-2xl shadow-black/30 lg:mr-0">

            <div x-ref="track" class="flex h-full w-full ease-out"
                :class="dragging ? '' : 'transition-transform duration-500'"
                :style="{ transform: `translateX(calc(${current * -100}% + ${moved}px))` }">
                @foreach ($awards as $award)
                    @php [$file, $alt, $focus] = $award; @endphp
                    <div class="h-full w-full shrink-0 overflow-hidden" :aria-hidden="current !== {{ $loop->index }}">
                        <img src="{{ asset('home/awards/' . $file) }}" alt="{{ $alt }}" loading="lazy" draggable="false"
                            style="object-position: {{ $focus }}; transform: {{ $award[3] ?? 'none' }}; transform-origin: 50% 20%"
                            class="h-full w-full object-cover">
                    </div>
                @endforeach
            </div>

            <button type="button" @click="go(current - 1)" aria-label="Previous photo"
                class="absolute left-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-brand shadow-md transition hover:bg-yellow-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-yellow-400 sm:left-4 ">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" @click="go(current + 1)" aria-label="Next photo"
                class="absolute right-3 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-brand shadow-md transition hover:bg-yellow-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-yellow-400 sm:right-4 ">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>

            <div class="absolute bottom-3 left-1/2 flex -translate-x-1/2 items-center">
                @foreach ($awards as $award)
                    <button type="button" @click="go({{ $loop->index }})" aria-label="Show photo {{ $loop->iteration }}"
                        :aria-current="current === {{ $loop->index }}" class="px-[5px] py-2">
                        <span class="block h-2.5 rounded-full shadow transition-all duration-300"
                            :class="current === {{ $loop->index }} ? 'w-8 bg-yellow-400' : 'w-2.5 bg-white/80'"></span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>
