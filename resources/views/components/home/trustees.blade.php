{{--
    Trustees section (homepage, after the Founder's Message).
    Layout: foundation text on the left, 2 x 2 trustee cards on the right (stacked on mobile).
    Card style follows the reference: wide landscape photo, square corners, thick white band (blue in the reference, white here because the section is blue) on
    top and bottom, thin yellow strips on the left and right, name below.
    Font comes from the master layout (body), no font is set here.
    Photos: public/home/truste-*.jpg / .png
    To change a name, role or photo, edit the $trustees list below.
      focus = which part of the photo stays in view (x% y%).
--}}
@php
    $trustees = [
        ['name' => 'Dr. Coomar Arunodaya', 'role' => 'Managing Trustee', 'photo' => 'home/truste-1.jpg', 'focus' => '50% 12%'],
        ['name' => 'Rajni Singh',          'role' => 'Managing Trustee', 'photo' => 'home/truste-2.jpg', 'focus' => '50% 25%'],
        ['name' => 'Ashirwad Sudarshan',   'role' => 'Managing Trustee', 'photo' => 'home/truste-4.jpg', 'focus' => '50% 22%'],
        ['name' => 'Ayushman Sudarshan',   'role' => 'Managing Trustee', 'photo' => 'home/truste-5.jpg', 'focus' => '50% 22%'],
    ];

    // Card on the left, in place of the old "Managing Trustees" text list (2026-12-10).
    // Name and role not known yet: fill them in here and they show under the photo automatically.
    $featured = ['name' => '', 'role' => 'Managing Trustee', 'photo' => 'home/truste-3.jpg', 'focus' => '50% 25%'];
@endphp

<section id="trustees" class="w-full border-b border-white/10 bg-brand py-12 sm:py-14 md:py-16">
    <div class="mx-auto grid max-w-6xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-[2fr_3fr] lg:gap-12">

        {{-- LEFT: content --}}
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-yellow-300">Managed by</p>
            <h2 class="mt-3 border-l-4 border-yellow-400 pl-4 text-3xl font-bold leading-tight text-white md:text-4xl">
                Acharya Sudarshan Foundation
            </h2>
            <p class="mt-6 text-base leading-relaxed text-white/85">
                Sudarshan Central School is run and managed by
                <span class="font-semibold text-white">Acharya Sudarshan Foundation</span>, a trust committed to
                supporting the school’s educational objectives and the development of its students.
            </p>

            {{-- Photo card (truste-3), same frame as the cards on the right. Replaced the "Managing Trustees" name list. --}}
            <div class="mt-8 border-t border-white/20 pt-8">
                <figure class="group mx-auto max-w-sm lg:mx-0 lg:max-w-[20rem]">
                    <div class="relative bg-white py-2 shadow-lg shadow-black/20 transition duration-300 group-hover:shadow-xl group-hover:shadow-black/30">
                        <span class="absolute inset-y-0 left-0 z-10 w-1.5 bg-yellow-400"></span>
                        <span class="absolute inset-y-0 right-0 z-10 w-1.5 bg-yellow-400"></span>
                        <div class="aspect-[16/10] overflow-hidden bg-slate-200">
                            <img src="{{ asset($featured['photo']) }}" alt="{{ $featured['name'] ?: 'Acharya Sudarshan Foundation' }}" loading="lazy"
                                style="object-position: {{ $featured['focus'] }};"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                    </div>
                    @if ($featured['name'] || $featured['role'])
                        <figcaption class="mt-3 text-center">
                            @if ($featured['name'])<p class="text-base font-semibold text-white">{{ $featured['name'] }}</p>@endif
                            @if ($featured['role'])<p class="text-xs font-medium uppercase tracking-wider text-yellow-300">{{ $featured['role'] }}</p>@endif
                        </figcaption>
                    @endif
                </figure>
            </div>
        </div>

        {{-- RIGHT: 2 x 2 photo cards --}}
        <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-2">
            @foreach ($trustees as $t)
                <figure class="group">
                    {{-- frame: blue bands top/bottom, yellow strips left/right --}}
                    <div class="relative bg-white py-2 shadow-lg shadow-black/20 transition duration-300 group-hover:shadow-xl group-hover:shadow-black/30">
                        <span class="absolute inset-y-0 left-0 z-10 w-1.5 bg-yellow-400"></span>
                        <span class="absolute inset-y-0 right-0 z-10 w-1.5 bg-yellow-400"></span>
                        <div class="aspect-[16/10] overflow-hidden bg-slate-200">
                            <img src="{{ asset($t['photo']) }}" alt="{{ $t['name'] }}, {{ $t['role'] }}" loading="lazy"
                                style="object-position: {{ $t['focus'] }};"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        </div>
                    </div>
                    <figcaption class="mt-3 text-center">
                        <p class="text-base font-semibold text-white">{{ $t['name'] }}</p>
                        <p class="text-xs font-medium uppercase tracking-wider text-yellow-300">{{ $t['role'] }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>

    </div>
</section>
