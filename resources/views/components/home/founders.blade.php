{{--
    Founders section (homepage, right after the hero slider).
    Photos: public/home/maa-ji.jpg and public/home/acharyaji.jpg
    Background uses the brand blue #00327b only.
--}}
<section class="w-full bg-brand py-14 sm:py-16 md:py-20">
    <div class="mx-auto grid max-w-6xl grid-cols-1 gap-14 px-6 text-center sm:grid-cols-2 sm:gap-8">

        {{-- Maa Ji --}}
        <figure class="group flex flex-col items-center">
            <div
                class="h-60 w-48 overflow-hidden rounded-[50%] ring-4 ring-white shadow-2xl shadow-black/30 transition-transform duration-500 group-hover:scale-105 md:h-72 md:w-56">
                <img src="{{ asset('home/maa-ji.jpg') }}" alt="Maa Ji" loading="lazy"
                    class="h-full w-full object-cover object-[50%_28%]">
            </div>
            <figcaption class="mt-8">
                <h3 class="text-xl font-semibold tracking-wide text-white md:text-2xl">MAA Ji</h3>
                <p class="mt-1 text-sm text-white/90 md:text-base">1937-1997</p>
            </figcaption>
        </figure>

        {{-- Acharya Shri Sudarshan Ji Maharaj --}}
        <figure class="group flex flex-col items-center">
            <div
                class="h-60 w-48 overflow-hidden rounded-[50%] ring-4 ring-white shadow-2xl shadow-black/30 transition-transform duration-500 group-hover:scale-105 md:h-72 md:w-56">
                <img src="{{ asset('home/acharyaji.jpg') }}" alt="Acharya Shri Sudarshan Ji Maharaj" loading="lazy"
                    class="h-full w-full object-cover object-[50%_18%]">
            </div>
            <figcaption class="mt-8">
                <h3 class="text-xl font-semibold uppercase tracking-wide text-white md:text-2xl">Acharya Shri Sudarshan Ji Maharaj</h3>
            </figcaption>
        </figure>

    </div>
</section>
