<section class="bg-white text-brand py-16">
    <div class="max-w-6xl mx-auto px-4">

        <!-- Section Heading -->
        <h2 class="text-center text-3xl font-serif font-light mb-12 relative">
            <span class="px-4 relative z-10 bg-white">State-of-the-Art Swimming Pool Facility</span>
            <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
            <div class="col-span-12 md:col-span-9">
                <x-layout.facilities-gallery :images="[
                    '/image/Swimming Pool/1.jpg',
                    '/image/Swimming Pool/2.jpg',
                    '/image/Swimming Pool/3.jpg',
                    '/image/Swimming Pool/4.jpg',
                ]" />
            </div>
            <div class="col-span-12 md:col-span-3 py-4 px-4">
                <x-layout.sidebar />
            </div>
        </div>


        <div class="flex flex-col md:flex-row items-center mt-5 px-6">

            <!-- Left Text Content -->
            <div class="space-y-5">

                <p class="text-base leading-relaxed text-justify">
                   At Sudarshan Central School (SCS), we take pride in being one of the few Best school in Patna with swimming pool—a modern, fully operational swimming pool on campus—designed to promote fitness, confidence, and life skills among our students.

                </p>

                <p class="text-base leading-relaxed text-justify">
                    Our swimming pool has become a training ground for many talented swimmers, guided by certified coaches and lifeguards for both boys and girls. Whether learning the basics or preparing for competitions, students receive structured and safe instruction at every level.

                </p>

                <ul class="space-y-3 text-sm">
                    <p class="text-base leading-relaxed text-justify font-bold">
                        Safety, Hygiene & Comfort
                    </p>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-circle-check text-brand text-lg"></i>
                        <p class="mt-0.5 text-justify">Automated purification and cleaning systems ensure
                            crystal-clear water and hygienic conditions at all times.</p>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-circle-check text-brand text-lg"></i>
                        <p class="mt-0.5 text-justify">Separate changing rooms and rest facilities provide comfort and
                            privacy.</p>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-circle-check text-brand text-lg"></i>
                        <p class="mt-0.5 text-justify">Trained lifeguards are always present during sessions, ensuring
                            maximum safety and supervision.</p>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-circle-check text-brand text-lg"></i>
                        <p class="mt-0.5 text-justify">Regular maintenance guarantees a clean, secure, and welcoming
                            environment for all swimmers.</p>
                    </li>
                </ul>
                <p class="text-base leading-relaxed text-justify">
                   Swimming at SCS is more than just a sport—it’s a part of our commitment to holistic education, helping students build endurance, discipline, and confidence through every stroke. With its world-class infrastructure, SCS truly stands out as a School in Patna with best sports infrastructure.

                </p>
            </div>
        </div>
    </div>
</section>
