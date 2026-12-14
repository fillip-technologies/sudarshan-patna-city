<section class="bg-white">
    <div>
        <div class="flex flex-col lg:flex-row bg-white overflow-hidden min-h-[500px] sm:min-h-[600px]">
            <!-- Left Column - Image Carousel -->
            <div
                class="w-full lg:w-3/5 relative bg-whitle flex items-center justify-center p-4 sm:p-6 lg:p-8 min-h-[300px] sm:min-h-[400px]">
                <div class="relative w-full max-w-2xl">
                    <div class="relative overflow-hidden shadow-lg">
                        <img id="carousel-image" src="" alt="Campus Image"
                            class="w-full h-auto object-cover min-h-[250px] sm:min-h-[300px]">
                        <!-- Arrows -->
                        <button id="prev-btn"
                            class="absolute left-2 sm:left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-70 hover:bg-opacity-90 text-white rounded-full w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center transition-all duration-200">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <button id="next-btn"
                            class="absolute right-2 sm:right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-70 hover:bg-opacity-90 text-white rounded-full w-10 h-10 sm:w-12 sm:h-12 flex items-center justify-center transition-all duration-200">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Column - Text -->
            <div class="w-full lg:w-2/5 bg-brand text-white p-6 sm:p-8 lg:p-12 flex flex-col justify-center">
                <div class="space-y-4 sm:space-y-6">
                    <!-- Dynamic Heading -->
                    <div>
                        <h1 id="carousel-title" class="font-medium text-3xl sm:text-4xl leading-tight">O'Quinn
                            Schools</h1>
                        <p id="carousel-date" class="text-sm sm:text-base text-gray-300 mt-2">Published: July 2025</p>
                    </div>

                    <!-- Dynamic Description -->
                    <p id="carousel-text" class="text-sm sm:text-base lg:text-lg leading-relaxed"></p>

                    <!-- Call to Action -->
                    <div class="pt-2 sm:pt-4">
                        <button
                            class="text-white font-semibold text-xs sm:text-sm lg:text-base tracking-wider hover:opacity-80 transition-opacity duration-200 border-b-2 border-white pb-1">SEE
                            AND FEEL IT
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@props(['schoolevent'])

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const data = @json($schoolevent);

        let currentIndex = 0;
        const image = document.getElementById("carousel-image");
        const text = document.getElementById("carousel-text");
        const title = document.getElementById("carousel-title");
        const date = document.getElementById("carousel-date");
        const prev = document.getElementById("prev-btn");
        const next = document.getElementById("next-btn");

        function renderCarousel() {
            const item = data[currentIndex];
            image.src = item.src;
            title.textContent = item.title;
            date.textContent = item.date;
            text.textContent = item.text;
        }

        prev.addEventListener("click", () => {
            currentIndex = (currentIndex - 1 + data.length) % data.length;
            renderCarousel();
        });

        next.addEventListener("click", () => {
            currentIndex = (currentIndex + 1) % data.length;
            renderCarousel();
        });

        renderCarousel();
    });
</script>
