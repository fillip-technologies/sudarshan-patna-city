<section class="bg-white text-brand">
    <div class="max-w-6xl mx-auto px-4 py-12">

        <h2 class="text-center text-3xl font-serif font-light mb-10 relative">
            <span class="px-4 relative z-10 bg-white">The Litera Times</span>
            <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
        </h2>


        <section class="text-brand font-sans leading-relaxed px-4">

            <div class="flex justify-center space-x-4 mb-8">
                    @foreach ($years as $year)
                        <button
                            class="tab-btn px-5 py-2 font-semibold text-brand border border-brand 
                            hover:bg-brand hover:text-white transition"
                            data-year="{{ $year }}">
                            {{ $year }}
                        </button>
                    @endforeach
                <!--<button-->
                <!--    class="tab-btn px-5 py-2 font-semibold text-brand border border-brand hover:bg-brand hover:text-white transition active"-->
                <!--    data-year="all">All Articles</button>-->
                <!--<button-->
                <!--    class="tab-btn px-5 py-2 font-semibold text-brand border border-brand hover:bg-brand hover:text-white transition active"-->
                <!--    data-year="2024">2024</button>-->
                <!--<button-->
                <!--    class="tab-btn px-5 py-2 font-semibold text-brand border border-brand hover:bg-brand hover:text-white transition"-->
                <!--    data-year="2023">2023</button>-->
                <!--<button-->
                <!--    class="tab-btn px-5 py-2 font-semibold text-brand border border-brand hover:bg-brand hover:text-white transition"-->
                <!--    data-year="2022">2022</button>-->
            </div>

            <div id="magazine-container" class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">

                <!-- 2024 Magazines -->
                 @foreach ($magazine as $magazine)
                        <div class="magazine-card" data-year="{{ $magazine->year }}">
                            <a href="public/{{ $magazine->pdf_path }}" target="_blank">
                                <div class="border overflow-hidden transition">
                                    <img src="public/{{ $magazine->cover_image ?? '/image/placeholder.svg' }}"
                                         class="w-full object-cover">
                                </div>
                                <p class="mt-2 text-center font-semibold">{{ $magazine->title }}</p>
                            </a>
                        </div>
                    @endforeach

                
            </div>


            <script>
                    const tabs = document.querySelectorAll(".tab-btn");
                    const cards = document.querySelectorAll(".magazine-card");

                    tabs.forEach(tab => {
                        tab.addEventListener("click", () => {
                            tabs.forEach(t => t.classList.remove("bg-brand", "text-white"));
                            tab.classList.add("bg-brand", "text-white");

                            const year = tab.getAttribute("data-year");

                            cards.forEach(card => {
                                if (year === "all") {
                                    card.classList.remove("hidden");
                                } else {
                                    card.classList.toggle(
                                        "hidden",
                                        card.getAttribute("data-year") !== year
                                    );
                                }
                            });
                        });
                    });

                    // Auto-click "All"
                    document.querySelector('.tab-btn[data-year="all"]').click();
                </script>
        </section>
    </div>
</section>
