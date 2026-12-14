{{--
    "Insights into Our School" (homepage, after Our Facilities).
    Layout from the user's reference (coloured band, centred heading, 4 cards: word / line / meaning);
    colours and font are the site's own (blue #00327b, white, yellow, master Poppins).
--}}
@php
    $insights = [
        ['Sanskar', 'Restoration of Humanity'],
        ['Sanskriti', 'Tradition of Meritocracy'],
        ['Virasat', 'Commitment to the Core'],
        ['Samridhi', 'Total Salvation'],
    ];
@endphp

<section id="insights" class="relative w-full overflow-hidden bg-brand py-14 md:py-16">
    {{-- faint dot pattern --}}
    <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
        style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 18px 18px;"></div>

    <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
        <div class="text-center">
            <h2 class="text-3xl font-bold text-white md:text-4xl">Insights into Our School</h2>
            <span class="mx-auto mt-3 block h-1 w-16 rounded-full bg-yellow-400"></span>
        </div>

        <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4 lg:gap-6">
            @foreach ($insights as [$word, $meaning])
                <div class="group rounded-lg bg-brand-dark px-3 py-5 text-center sm:px-6 sm:py-6 shadow-lg ring-1 ring-white/10 transition duration-300 hover:-translate-y-1 hover:bg-yellow-400">
                    <h3 class="text-xl font-semibold sm:text-2xl text-white transition group-hover:text-brand">{{ $word }}</h3>
                    <span class="mx-auto my-3 block h-px w-4/5 sm:my-4 bg-yellow-400/80 transition group-hover:bg-brand/40"></span>
                    <p class="text-sm leading-snug text-blue-100 sm:text-base transition group-hover:font-medium group-hover:text-brand">{{ $meaning }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
