<section class="bg-white text-brand">
    <div class="max-w-6xl mx-auto px-4 py-12">
        <h2 class="text-center text-3xl font-serif font-light mb-10 relative">
            <span class="px-4 relative z-10 bg-white">Right To Education - Student List</span>
            <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
        </h2>

        <section class="bg-white text-brand py-4">
            <div class="max-w-6xl mx-auto px-4">

                {{-- Add the pdf here --}}
                <div class="w-full h-[99vh] border border-gray-200 rounded-lg overflow-hidden mb-8">
                    <iframe 
                        src="{{ asset('/image/docs/RTE STUDENT DETAILS for website.pdf') }}" 
                        class="w-full h-full"
                        title="Right To Education - Student List">
                    </iframe>
                </div>

                <div class="text-center max-w-3xl mx-auto">
                    <h3 class="text-2xl font-semibold mb-2">
                        List Of Student Enrolled Under Right To Education Act
                    </h3>
                    <p class="mb-4">SUDARSHAN CENTRAL SCHOOL, PATNA</p>
                </div>

            </div>
        </section>
        
        
        <!-- CTA Buttons -->
        <!--<div class="mt-6 flex flex-col md:flex-row items-center justify-center gap-6">-->
        <!--    <button id="enquiryBtn" type="button"-->
        <!--        class="px-6 py-3 text-white bg-brand hover:bg-yellow-400 hover:text-brand  text-sm font-semibold transition">-->
        <!--        Enquiry Now-->
        <!--    </button>-->
        <!--        class="px-6 py-3 text-brand border border-brand hover:bg-brand hover:text-white  text-sm font-semibold transition">-->
        <!--        Online Registration-->
        <!--    </a>-->
        <!--</div>-->
    </div>
</section>
