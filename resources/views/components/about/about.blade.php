{{--
    About page (/about-school). Content: SCHOOL_DETAILS.md. Photos: public/sudharsan-city-image/.
    Design v2 (2026-12-14): editorial / magazine style: photo collage, big outlined numbers,
    numbered lists, scroll photo strip and a full-bleed closing message. Master Poppins font.
--}}
@php
    $photo = fn ($p) => file_exists(public_path($p)) ? asset($p) : null;
    $focus = ['Concept-based learning', 'Regular tests and assessments', 'Activity-based teaching', 'Communication and language development', 'Science and mathematics learning', 'Computer education', 'Personality development'];
    $activities = ['Annual Sports Gala', 'Science Exhibition', 'Cultural Celebrations', 'Dance and Music', 'Art and Drawing Competitions', 'Yoga and Karate', 'Festival Celebrations', 'Public Speaking and Speech', 'Social Awareness Activities', 'Special Days and Theme-Based Activities'];
    $why = [
        ['Quality Education', 'A strong focus on quality education and a solid academic foundation.'],
        ['Discipline & Values', 'Strong emphasis on discipline and values in everyday school life.'],
        ['Supportive Environment', 'A supportive and encouraging learning environment for every child.'],
        ['Academic & Personal Growth', 'Focus on both academic and personal development.'],
        ['Sports & Extracurriculars', 'Sports and extracurricular opportunities for all-round growth.'],
        ['Cultural & Creative', 'Cultural and creative learning experiences throughout the year.'],
        ['Dedicated Teachers', 'Dedicated and supportive teaching staff who guide each student.'],
        ['Every Child Matters', 'Equal importance given to every child\'s growth.'],
    ];
    $strip = [
        ['sudharsan-city-image/science-exhibition.jpg', 'Science Exhibition'],
        ['sudharsan-city-image/cultural-dance-performance.jpg', 'Cultural Dance'],
        ['sudharsan-city-image/rangoli-competition-1.jpg', 'Rangoli Competition'],
        ['sudharsan-city-image/sports-badminton.jpg', 'Badminton'],
        ['sudharsan-city-image/independence-day-dance.jpg', 'Independence Day'],
        ['sudharsan-city-image/diwali-celebration.jpg', 'Diwali Celebration'],
        ['sudharsan-city-image/science-lab-practical-2.jpg', 'Lab Practical'],
        ['sudharsan-city-image/dandiya-celebration-group.jpg', 'Dandiya Celebration'],
    ];
    $heroImgs = ['sudharsan-city-image/campus-playground.jpg', 'sudharsan-city-image/science-exhibition.jpg', 'sudharsan-city-image/award-winners-students.jpg'];
@endphp

{{-- 1. INTRO: headline + photo collage --}}
<section class="w-full overflow-hidden bg-[#FBFAF5] py-14 md:py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-14 px-4 sm:px-6 lg:grid-cols-2">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-yellow-600">About Us &mdash; Est. 2001</p>
            <h2 class="mt-4 text-4xl font-black leading-[1.05] tracking-tight text-brand md:text-6xl">
                Education that goes <span class="relative inline-block"><span class="relative z-10">beyond</span><span class="absolute inset-x-0 bottom-1 z-0 h-3 bg-yellow-300 md:h-4"></span></span> textbooks.
            </h2>
            <div class="mt-7 max-w-xl space-y-4 text-base leading-8 text-slate-600">
                <p>Welcome to Sudarshan Central School, Patna City. We believe that every child is unique and possesses unlimited potential.</p>
                <p>We focus on building a strong foundation of knowledge, discipline, confidence, creativity and good values, and encourage students to explore their interests, discover their talents and become responsible individuals.</p>
            </div>
            <p class="mt-6 text-lg font-bold text-brand">Education is not just about academic success; it is about preparing children for life.</p>
        </div>

        {{-- collage --}}
        <div class="relative mx-auto h-[26rem] w-full max-w-lg sm:h-[32rem]">
            @if ($a = $photo($heroImgs[0]))
                <img src="{{ $a }}" alt="School ground and building" class="absolute left-0 top-0 h-[62%] w-[68%] rounded-[2rem] object-cover shadow-xl">
            @endif
            @if ($b = $photo($heroImgs[1]))
                <img src="{{ $b }}" alt="Science exhibition" class="absolute right-0 top-[18%] h-[44%] w-[44%] rounded-[2rem] border-8 border-[#FBFAF5] object-cover shadow-xl">
            @endif
            @if ($c = $photo($heroImgs[2]))
                <img src="{{ $c }}" alt="Students with award trophies" class="absolute bottom-0 left-[14%] h-[44%] w-[58%] rounded-[2rem] border-8 border-[#FBFAF5] object-cover shadow-xl">
            @endif
            <div class="absolute bottom-[6%] right-0 flex h-28 w-28 flex-col items-center justify-center rounded-full bg-yellow-400 text-center text-brand shadow-xl">
                <span class="text-3xl font-black leading-none">25</span>
                <span class="text-[10px] font-bold uppercase leading-tight tracking-wider">Years of<br>Journey</span>
            </div>
        </div>
    </div>
</section>

{{-- MOTTO BAND --}}
<section class="w-full overflow-hidden bg-brand py-5">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-center gap-x-10 gap-y-2 px-4 text-center text-white">
        <span class="text-lg font-extrabold md:text-2xl">"Learn Today, Lead Tomorrow!"</span>
        <span class="hidden text-yellow-400 md:inline"><i class="fas fa-star"></i></span>
        <span class="text-sm font-medium text-blue-100 md:text-base">Nurturing Young Minds, Building Bright Futures</span>
    </div>
</section>

{{-- 2. HISTORY: giant year + text --}}
<section class="w-full bg-white py-14 md:py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-8 px-4 sm:px-6 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
        <div class="relative text-center lg:text-left">
            <p class="select-none text-[7rem] font-black leading-none text-transparent sm:text-[10rem] lg:text-[11rem]" style="-webkit-text-stroke: 2px #00327b;">2001</p>
            <p class="-mt-2 text-sm font-bold uppercase tracking-[0.3em] text-yellow-600">1st January &middot; Established</p>
        </div>
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-yellow-600">Our History</p>
            <h2 class="mt-3 text-3xl font-black tracking-tight text-brand md:text-4xl">Our Journey</h2>
            <div class="mt-6 space-y-4 leading-8 text-slate-600">
                <p>Sudarshan Central School, Patna City, was established on <strong class="text-brand">1st January 2001</strong> with a vision to provide quality education and create opportunities for children to achieve their dreams.</p>
                <p>Since its establishment, our school has remained committed to educational excellence, discipline, innovation and the holistic development of every student.</p>
                <p>Over the years, we have encouraged students to participate in academic, cultural, creative and sporting activities, creating an environment where learning becomes enjoyable and meaningful.</p>
            </div>
            <p class="mt-6 border-t-2 border-brand pt-5 text-lg font-bold italic leading-relaxed text-brand">
                Our journey is driven by the trust of parents, dedication of teachers and achievements of our students.
            </p>
        </div>
    </div>
</section>

{{-- 3. ACADEMIC FOCUS: numbered list --}}
<section class="w-full bg-[#F5F8FD] py-14 md:py-24">
    <div class="mx-auto grid max-w-6xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:gap-20">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-yellow-600">Academic Excellence</p>
            <h2 class="mt-3 text-3xl font-black leading-tight tracking-tight text-brand md:text-4xl">A strong academic foundation is the key to a successful future.</h2>
            <p class="mt-5 leading-8 text-slate-600">Our approach focuses on conceptual understanding, regular assessments, interactive classroom teaching and individual attention. We encourage students to ask questions, think independently, participate actively and develop a lifelong love for learning.</p>
        </div>
        <ol class="divide-y divide-brand/10 border-y border-brand/10">
            @foreach ($focus as $i => $item)
                <li class="group flex items-center gap-5 py-4 transition hover:pl-3">
                    <span class="w-10 text-2xl font-black text-brand/20 transition group-hover:text-yellow-500">{{ sprintf('%02d', $i + 1) }}</span>
                    <span class="text-base font-semibold text-brand md:text-lg">{{ $item }}</span>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- 4. BEYOND THE CLASSROOM: photo strip + tags --}}
<section class="w-full overflow-hidden bg-white py-14 md:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <p class="text-xs font-bold uppercase tracking-[0.3em] text-yellow-600">Beyond Classroom Learning</p>
        <div class="mt-3 grid gap-4 lg:grid-cols-2 lg:gap-16">
            <h2 class="text-3xl font-black leading-tight tracking-tight text-brand md:text-4xl">True education happens inside and outside the classroom.</h2>
            <p class="leading-8 text-slate-600">We regularly encourage students to take part in activities that help them discover their talents and develop confidence.</p>
        </div>
    </div>

    <div class="mt-10 flex snap-x snap-mandatory gap-4 overflow-x-auto px-4 pb-4 sm:px-6 lg:pl-[max(1.5rem,calc((100vw-72rem)/2+1.5rem))]">
        @foreach ($strip as $n => [$p, $cap])
            @if ($src = $photo($p))
                <figure class="group relative h-80 w-64 shrink-0 snap-start overflow-hidden rounded-[1.75rem] sm:h-96 sm:w-72 {{ $n % 2 ? 'mt-8' : '' }}">
                    <img src="{{ $src }}" alt="{{ $cap }}" loading="lazy" class="h-full w-full object-cover transition duration-700 group-hover:scale-110">
                    <figcaption class="absolute inset-x-3 bottom-3 rounded-xl bg-white/90 px-3 py-2 text-xs font-bold uppercase tracking-wider text-brand backdrop-blur">{{ $cap }}</figcaption>
                </figure>
            @endif
        @endforeach
    </div>

    <div class="mx-auto mt-6 flex max-w-6xl flex-wrap gap-2.5 px-4 sm:px-6">
        @foreach ($activities as $label)
            <span class="rounded-full border-2 border-brand/15 px-4 py-2 text-sm font-semibold text-brand transition hover:border-brand hover:bg-brand hover:text-white">{{ $label }}</span>
        @endforeach
    </div>
</section>

{{-- 5. TEACHERS + PARENTS --}}
<section class="w-full bg-brand-dark py-14 text-white md:py-24">
    <div class="mx-auto grid max-w-6xl gap-12 px-4 sm:px-6 md:grid-cols-2 md:gap-0">
        <div class="md:pr-14">
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-yellow-400">Our Teachers</p>
            <h3 class="mt-3 text-3xl font-black tracking-tight">Our Strength</h3>
            <p class="mt-5 leading-8 text-blue-100">Our teachers are the foundation of our educational journey. A teacher is not just an instructor but also a mentor, guide and inspiration.</p>
            <p class="mt-3 leading-8 text-blue-100">Our teaching team works towards a friendly, disciplined and encouraging atmosphere where every student feels valued, supported and motivated.</p>
        </div>
        <div class="border-white/15 md:border-l md:pl-14">
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-yellow-400">Parent-School Partnership</p>
            <h3 class="mt-3 text-3xl font-black tracking-tight">Together, for every child</h3>
            <p class="mt-5 leading-8 text-blue-100">The successful development of a child requires a strong partnership between parents and the school.</p>
            <p class="mt-3 leading-8 text-blue-100">Through regular parent-teacher meetings, academic discussions and communication, we keep parents informed about their children's progress. Together, we work towards a brighter future for every child.</p>
        </div>
    </div>
</section>

{{-- 6. WHY CHOOSE US --}}
<section class="w-full bg-[#FBFAF5] py-14 md:py-24">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <p class="text-xs font-bold uppercase tracking-[0.3em] text-yellow-600">Why Choose Us</p>
        <h2 class="mt-3 max-w-2xl text-3xl font-black leading-tight tracking-tight text-brand md:text-4xl">Why choose Sudarshan Central School?</h2>

        <div class="mt-10 grid gap-x-14 gap-y-8 md:grid-cols-2">
            @foreach ($why as $i => [$t, $d])
                <div class="flex gap-5 border-t-2 border-brand/15 pt-5">
                    <span class="text-4xl font-black leading-none text-yellow-400">{{ sprintf('%02d', $i + 1) }}</span>
                    <div>
                        <h3 class="text-lg font-bold text-brand">{{ $t }}</h3>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $d }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 7. MESSAGE: full-bleed photo --}}
<section class="relative w-full overflow-hidden bg-brand-dark py-20 text-center text-white md:py-28">
    @if ($bg = $photo('sudharsan-city-image/school-assembly-group.jpg'))
        <img src="{{ $bg }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover opacity-30">
    @endif
    <div class="absolute inset-0 bg-gradient-to-t from-brand-dark via-brand-dark/70 to-brand-dark/50"></div>
    <div class="relative mx-auto max-w-3xl px-4 sm:px-6">
        <p class="text-xs font-bold uppercase tracking-[0.3em] text-yellow-400">Our Message</p>
        <p class="mt-5 text-2xl font-bold leading-snug md:text-4xl">Every child carries a dream and every dream deserves an opportunity.</p>
        <p class="mt-5 leading-8 text-blue-100">Our commitment is to nurture young minds, strengthen their abilities and guide them towards a successful and meaningful future. We welcome parents and students to become a part of the Sudarshan family.</p>
        <p class="mt-6 font-semibold italic text-yellow-300">"Education for Excellence, Values for Life!"</p>
        <a href="{{ url('/contact') }}" class="mt-8 inline-flex items-center gap-3 rounded-full bg-yellow-400 px-8 py-4 text-sm font-extrabold uppercase tracking-wider text-brand transition hover:bg-white">
            Get in Touch <i class="fas fa-arrow-right text-xs"></i>
        </a>
    </div>
</section>
