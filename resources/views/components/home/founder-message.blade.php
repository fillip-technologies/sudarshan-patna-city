{{--
    Founder's message section (homepage, after Mission & Vision).
    Layout: clean single portrait image on the left, message content on the right (matching the site's clean alignment).
    Photo: public/home/founder-image.jpg
    Colours: master brand blue (text-brand / bg-brand), yellow, white on soft #F5F8FD. Master Poppins font.
--}}
<section id="founder-message" class="w-full bg-[#F5F8FD] py-16 md:py-20">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-[0.85fr_1.15fr] lg:gap-14 lg:px-8">

        {{-- Left: Single portrait image --}}
        <div class="w-full">
            <img src="{{ asset('home/founder-image.jpg') }}" alt="Acharya Shri Sudarshan Ji Maharaj" loading="lazy"
                class="aspect-square w-full rounded-2xl object-cover object-top shadow-xl ring-4 ring-white">
        </div>

        {{-- Right: Content --}}
        <div class="min-w-0">
            <p class="flex items-center gap-3 text-sm font-bold uppercase tracking-[0.25em] text-yellow-500">
                <span class="h-0.5 w-10 bg-yellow-400"></span> Founder's Message
            </p>

            <h2 class="mt-3 text-3xl font-extrabold leading-tight text-brand sm:text-4xl">
                Acharya Shri Sudarshan Ji Maharaj
            </h2>
            <p class="mt-1.5 text-sm font-semibold uppercase tracking-wider text-slate-500">
                Founder &bull; Acharya Sudarshan Foundation
            </p>

            <blockquote class="mt-6 rounded-r-2xl border-l-4 border-yellow-400 bg-white px-6 py-4 shadow-sm">
                <p class="text-base font-semibold italic text-brand sm:text-lg">
                    “Education is the foundation of a progressive and enlightened society.”
                </p>
            </blockquote>

            <div class="mt-6 space-y-4 text-[15px] leading-8 text-slate-600 sm:text-base">
                <p>
                    Established on <strong class="font-semibold text-brand">1st January 2001</strong>, Sudarshan
                    Central School, Patna City, was founded with a vision to provide quality education to every child,
                    irrespective of academic abilities or background.
                </p>
                <p>
                    The institution believes that every child deserves equal opportunities to learn, grow, and achieve
                    their fullest potential. With a commitment to knowledge, values, discipline, and holistic
                    development, Sudarshan Central School continues to nurture young minds and shape a brighter future.
                </p>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="{{ url('founder-message') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-7 py-3.5 font-semibold text-white shadow-lg shadow-brand/25 transition hover:-translate-y-0.5 hover:bg-brand-dark">
                    Read Full Message <i class="fas fa-arrow-right text-sm"></i>
                </a>
            </div>
        </div>

    </div>
</section>
