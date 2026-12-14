{{--
    Homepage "Mission & Vision" section (right after the Notice Board section).
    4 soft-pastel rounded cards (Vision, Mission, Core Values, Governing Body) with short excerpt + "View >" pill.
    School's own text (SCHOOL_DETAILS.md / resources/data/mission-vision.php).
    Master Poppins font, brand blue #00327b headings.
--}}
@php
    $cards = [
        [
            'title' => 'Vision',
            'text'  => 'To become a centre of excellence in education where every child is empowered with knowledge, confidence, creativity and strong moral values, contributing positively to society and the nation.',
            'href'  => url('mission-vision#our-vision'),
            'bg'    => 'bg-[#FDF2EB] border-[#F3E1D6]',
        ],
        [
            'title' => 'Mission',
            'text'  => 'Our mission is to provide quality education through effective and innovative teaching methods, develop strong academic foundations, encourage creativity and independent learning, and promote discipline, honesty and respect.',
            'href'  => url('mission-vision#our-mission'),
            'bg'    => 'bg-[#F1F0FA] border-[#E2E0F2]',
        ],
        [
            'title' => 'Core Values',
            'text'  => 'At Sudarshan Central School, we believe in discipline, excellence, integrity, respect, creativity, compassion and teamwork—combining academic learning with moral values and practical experiences.',
            'href'  => url('mission-vision#our-values'),
            'bg'    => 'bg-[#FBEEFC] border-[#EED9F2]',
        ],
        [
            'title' => 'Governing Body',
            'text'  => 'Sudarshan Central School is run and managed by Acharya Sudarshan Foundation, a trust committed to supporting the school’s educational objectives and the holistic development of its students.',
            'href'  => url('/#trustees'),
            'bg'    => 'bg-[#E9FBEB] border-[#D3EED6]',
        ],
    ];
@endphp

<section id="mission-vision" class="w-full bg-white py-14 md:py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <div class="mb-10 text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-yellow-500">What Guides Us</p>
            <h2 class="mt-2 text-3xl font-bold text-brand md:text-4xl">Mission &amp; Vision</h2>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
        </div>

        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($cards as $card)
                <article class="flex flex-col rounded-[2rem] border p-7 transition duration-300 hover:-translate-y-1 hover:shadow-lg sm:p-8 {{ $card['bg'] }}">
                    <h3 class="text-2xl font-bold text-brand">{{ $card['title'] }}</h3>

                    <p class="mt-4 line-clamp-4 flex-1 text-[15px] leading-7 text-slate-700">
                        {{ $card['text'] }}
                    </p>

                    <div class="mt-6">
                        <a href="{{ $card['href'] }}"
                            class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-1.5 text-sm font-medium text-slate-800 shadow-sm ring-1 ring-black/5 transition hover:bg-brand hover:text-white">
                            View <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

    </div>
</section>
