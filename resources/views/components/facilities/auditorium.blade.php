<section class="bg-white text-brand py-16">
    <div class="max-w-6xl mx-auto px-4">

        <!-- Section Heading -->
        <h2 class="text-center text-3xl font-serif font-light mb-12 relative">
            <span class="px-4 relative z-10 bg-white">School Auditorium</span>
            <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
            <div class="col-span-12 md:col-span-9">
                <x-layout.facilities-gallery :images="[
                    '/image/Auditorium/1.jpg',
                    '/image/Auditorium/2.jpg',
                    '/image/Auditorium/3.jpg',
                    '/image/Auditorium/4.jpg',
                ]" />
            </div>
            <div class="col-span-12 md:col-span-3 py-4 px-4">
                <x-layout.sidebar />
            </div>
        </div>


        <div class="flex flex-col md:flex-row items-center mt-5 px-6">

            <!-- Left Text Content -->
            <div class="space-y-5">
                <h3 class="text:xl md:text-2xl font-semibold leading-snug ">
                    Auditorium – The Heart of Cultural Expression at SCS
                </h3>
                <p class="text-base leading-relaxed text-justify">
                   The state-of-the-art auditorium at Sudarshan Central School , fondly known as Shanti Niwas , is a perfect blend of elegance, space, and modern technology . Designed to host a wide range of events, it serves as the vibrant cultural and intellectual hub of the campus. As the best English medium school in Patna, SCS ensures students experience the highest standards in learning and extracurricular activities.
                </p>


                <ul class="space-y-3 text-sm">
                    <p class="text-base leading-relaxed text-justify font-semibold">
                        With a seating capacity of over 1000 students, the auditorium offers:
                    </p>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-circle-check text-brand text-lg"></i>

                        <p class="mt-0.5 text-justify">Impeccable acoustics and professional-grade lighting</p>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-circle-check text-brand text-lg"></i>

                        <p class="mt-0.5 text-justify">Cutting-edge multimedia and projection systems</p>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-circle-check text-brand text-lg"></i>

                        <p class="mt-0.5 text-justify">A spacious stage suitable for performances, presentations, and
                            ceremonies</p>
                    </li>
                </ul>
                <p class="text-base leading-relaxed text-justify">
                   Shanti Niwas is the venue for our school assemblies, cultural programs, annual functions, seminars, conferences, workshops, and various inter-school events. It provides students a platform to showcase their talents, speak confidently, and engage in meaningful dialogue.

                </p>
                <p class="text-base leading-relaxed text-justify">
                   At SCS, recognized as a top ranking school in Patna, we believe every performance is a moment of learning and celebration—and our auditorium ensures those moments are truly unforgettable.

                </p>
            </div>
        </div>
    </div>
</section>
