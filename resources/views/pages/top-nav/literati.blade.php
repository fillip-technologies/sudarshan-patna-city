@extends('layouts.app')

@section('title', 'LITERATI')

@section('content')
    <x-layout.nav page="LITERATI" banner="/image/JPG/About-us-school.png" />

    <section class="bg-white text-brand">
        <div class="max-w-6xl mx-auto px-4 py-12">
            <h2 class="text-center text-3xl font-serif font-light mb-10 relative">
                <span class="px-4 relative z-10 bg-white">LITERATI</span>
                <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
            </h2>

            <section class="text-brand font-sans leading-relaxed px-4">
                
                <!-- Tabs -->
                <div class="flex justify-center space-x-4 mb-8">
                    <button
                        class="tab-btn px-5 py-2 font-semibold text-brand border border-brand 
                        hover:bg-brand hover:text-white transition"
                        data-year="all">
                        All Literati
                    </button>

                    @foreach ($years as $year)
                        <button
                            class="tab-btn px-5 py-2 font-semibold text-brand border border-brand 
                            hover:bg-brand hover:text-white transition"
                            data-year="{{ $year }}">
                            {{ $year }}
                        </button>
                    @endforeach
                </div>

                <!-- Magazines -->
                <div id="magazine-container" class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
                  
                    
                    @foreach ($magazines as $magazine)
                            <div class="magazine-card" data-year="{{ $magazine->year }}">
                                <a href="{{ asset('public/'.$magazine->pdf_path) }}" target="_blank" rel="noopener noreferrer">
                                    <div class="border overflow-hidden transition hover:shadow-lg">
                                        <img src="{{ $magazine->cover_image ? asset('public/'.$magazine->cover_image) : asset('/image/placeholder.svg') }}"
                                             alt="{{ $magazine->title }}"
                                             class="w-full h-auto object-cover">
                                    </div>
                                </a>
                                <p class="mt-2 text-center font-semibold">{{ $magazine->title }}</p>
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
@endsection