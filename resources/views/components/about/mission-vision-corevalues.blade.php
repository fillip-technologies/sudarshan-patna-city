{{--
    /mission-vision page. Content + photos: resources/data/mission-vision.php (SCHOOL_DETAILS.md sections 3-5).
    Design v3 (2026-12-14): full-bleed photo Vision, bento-grid Mission, dark "pillars" Core Values, motto closing.
    Anchors: #our-vision, #our-mission, #our-values. Master Poppins font, blue #00327b / white / yellow.
--}}
@php
    $mv = include resource_path('data/mission-vision.php');
    [$vision, $mission, $values] = [$mv['vision'], $mv['mission'], $mv['values']];
    $photo = fn ($p) => file_exists(public_path($p)) ? asset($p) : null;
    // bento tile colours for the 8 mission points
    $tile = [
        ['bg-white text-slate-700 ring-1 ring-brand/10', 'bg-brand text-yellow-400', 'text-brand/10'],
        ['bg-brand text-white', 'bg-yellow-400 text-brand', 'text-white/10'],
        ['bg-yellow-400 text-brand', 'bg-brand text-yellow-400', 'text-brand/10'],
        ['bg-white text-slate-700 ring-1 ring-brand/10', 'bg-brand text-yellow-400', 'text-brand/10'],
    ];
@endphp

{{-- Intro + anchor pills --}}
<section class="w-full bg-white py-12 md:py-16">
    <div class="mx-auto max-w-4xl px-4 text-center sm:px-6">
        <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
            <span class="h-0.5 w-8 bg-yellow-400"></span>What Guides Us<span class="h-0.5 w-8 bg-yellow-400"></span>
        </p>
        <h1 class="mt-3 text-3xl font-black tracking-tight text-brand md:text-5xl">Vision, Mission &amp; Core Values</h1>
        <p class="mx-auto mt-4 max-w-2xl leading-8 text-slate-600">
            Every child is unique and possesses unlimited potential. These three ideas shape everything we do at
            Sudarshan Central School, Patna City.
        </p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
            @foreach ([['#our-vision', $vision], ['#our-mission', $mission], ['#our-values', $values]] as [$href, $c])
                <a href="{{ $href }}" class="group inline-flex items-center gap-2.5 rounded-full bg-[#F5F8FD] px-5 py-2.5 text-sm font-bold text-brand ring-1 ring-brand/10 transition hover:bg-brand hover:text-white">
                    <i class="fas {{ $c['icon'] }} text-yellow-500"></i>{{ $c['title'] }}
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- 1. VISION: full-bleed photo with glass statement --}}
<section id="our-vision" class="relative w-full scroll-mt-24 overflow-hidden bg-brand-dark">
    @if ($src = $photo($vision['photo']))
        <img src="{{ $src }}" alt="Students and teachers of Sudarshan Central School, Patna City" loading="lazy"
            class="absolute inset-0 h-full w-full object-cover" style="object-position: {{ $vision['pos'] }}">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-brand-dark/95 via-brand-dark/75 to-brand-dark/30"></div>

    <div class="relative mx-auto max-w-6xl px-4 py-16 sm:px-6 md:py-28">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-yellow-400 px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.2em] text-brand">
                <i class="fas {{ $vision['icon'] }}"></i> {{ $vision['title'] }}
            </span>
            <p class="mt-6 text-3xl font-black leading-[1.15] tracking-tight text-white md:text-5xl">
                {{ $vision['statement'] }}
            </p>
            <div class="mt-8 flex gap-4 rounded-2xl bg-white/10 p-5 ring-1 ring-white/20 backdrop-blur">
                <span class="mt-1 h-auto w-1 shrink-0 rounded-full bg-yellow-400"></span>
                <p class="leading-8 text-blue-50">{{ $vision['text'] }}</p>
            </div>
        </div>
    </div>
</section>

{{-- 2. MISSION: bento grid --}}
<section id="our-mission" class="w-full scroll-mt-24 bg-[#F5F8FD] py-14 md:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-brand px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.2em] text-white">
                <i class="fas {{ $mission['icon'] }} text-yellow-400"></i> {{ $mission['title'] }}
            </span>
            <h2 class="mt-5 text-3xl font-black leading-tight tracking-tight text-brand md:text-4xl">{{ $mission['label'] }}</h2>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Photo tile --}}
            <div class="relative min-h-[20rem] overflow-hidden rounded-[2rem] shadow-xl sm:col-span-2 lg:row-span-2">
                @if ($src = $photo($mission['photo']))
                    <img src="{{ $src }}" alt="Science exhibition at Sudarshan Central School" loading="lazy"
                        class="absolute inset-0 h-full w-full object-cover" style="object-position: {{ $mission['pos'] }}">
                @endif
                <span class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand/30 to-transparent"></span>
                <div class="absolute inset-x-0 bottom-0 p-7">
                    <i class="fas fa-quote-left text-2xl text-yellow-400"></i>
                    <p class="mt-3 text-xl font-bold leading-snug text-white md:text-2xl">{{ $mission['statement'] }}</p>
                </div>
            </div>

            {{-- Point tiles --}}
            @foreach ($mission['points'] as $i => [$icon, $point])
                @php [$box, $ico, $num] = $tile[($i + intdiv($i, 4)) % 4]; @endphp
                <div class="group relative flex flex-col justify-between overflow-hidden rounded-[2rem] p-6 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:shadow-xl {{ $box }}">
                    <span class="absolute -right-1 -top-3 text-7xl font-black leading-none {{ $num }}">{{ sprintf('%02d', $i + 1) }}</span>
                    <span class="relative flex h-12 w-12 items-center justify-center rounded-2xl text-lg {{ $ico }}"><i class="fas {{ $icon }}"></i></span>
                    <p class="relative mt-8 text-[15px] font-semibold leading-relaxed">{{ $point }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 3. CORE VALUES: pillars --}}
<section id="our-values" class="relative w-full scroll-mt-24 overflow-hidden bg-brand-dark py-14 md:py-24">
    <span class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-yellow-400/10 blur-3xl"></span>
    <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
        <div class="grid items-end gap-6 lg:grid-cols-2">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-yellow-400 px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.2em] text-brand">
                    <i class="fas {{ $values['icon'] }}"></i> {{ $values['title'] }}
                </span>
                <h2 class="mt-5 text-3xl font-black leading-tight tracking-tight text-white md:text-4xl">{{ $values['intro'] }}</h2>
            </div>
            @if ($src = $photo($values['photo']))
                <img src="{{ $src }}" alt="Students with award trophies" loading="lazy"
                    class="aspect-[16/7] w-full rounded-[2rem] object-cover ring-4 ring-white/10" style="object-position: {{ $values['pos'] }}">
            @endif
        </div>

        <div class="mt-12 grid grid-cols-2 gap-px overflow-hidden rounded-[2rem] bg-white/15 ring-1 ring-white/15 md:grid-cols-4 lg:grid-cols-7">
            @foreach ($values['points'] as $i => [$icon, $name, $text])
                <div class="group relative flex flex-col bg-brand-dark p-5 pb-6 transition duration-300 hover:bg-brand {{ $loop->last && count($values['points']) % 2 ? 'col-span-2 md:col-span-1' : '' }}">
                    <span class="text-4xl font-black leading-none text-white/10 transition group-hover:text-yellow-400">{{ sprintf('%02d', $i + 1) }}</span>
                    <span class="mt-6 flex h-12 w-12 items-center justify-center rounded-2xl bg-yellow-400 text-lg text-brand transition group-hover:scale-110"><i class="fas {{ $icon }}"></i></span>
                    <h3 class="mt-4 text-lg font-extrabold text-white">{{ $name }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-blue-200">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Closing motto --}}
<section class="w-full bg-yellow-400 py-10">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-5 px-4 text-center sm:px-6 md:flex-row md:text-left">
        <p class="text-2xl font-black tracking-tight text-brand md:text-3xl">"Learn Today, Lead Tomorrow!"</p>
        <a href="{{ url('/contact') }}" class="inline-flex items-center gap-3 rounded-full bg-brand px-7 py-3.5 text-sm font-extrabold uppercase tracking-wider text-white transition hover:bg-brand-dark">
            Admission Enquiry <i class="fas fa-arrow-right text-xs"></i>
        </a>
    </div>
</section>
