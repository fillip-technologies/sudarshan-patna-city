<section class="bg-white text-brand">
    <div class="max-w-6xl mx-auto px-4 py-12">

        <!-- Section Heading -->
        <h2 class="text-center text-3xl font-serif font-light mb-10 relative">
            <span class="px-4 relative z-10 bg-white">Transfer Certificate</span>
            <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
        </h2>

        <section class="bg-white text-brand py-4">
            <div class=" mx-auto px-4 text-center">


                {{-- <div class=" uppercase tracking-widest mb-1">Academic Transfer Certificate </div>
                <p class=" mx-auto mb-3">
                    Enter your Transfer Certificate Number below to download your official certificate. Please ensure
                    the number is accurate before submitting.
                </p>

                <p class="text-sm text-gray-500 mb-6">
                    Your certificate number will not be published. <span class="text-red-600">*</span> Required fields
                </p> --}}

                <div class="text-center max-w-2xl mx-auto">
                    <p class="uppercase tracking-wider text-lg font-semibold mb-2">Student Academic Clearance</p>
                    <p class="mb-3 text-sm sm:text-base leading-relaxed">
                        Enter your Transfer Certificate Number below to download your official document. Make sure to
                        enter the correct number before submitting the form.
                    </p>
                    <p class="text-sm text-gray-500 italic mb-8">
                        Your certificate number or admission
                        number will not be published. Required
                        fields are marked <span class="text-red-600">*</span>
                    </p>
                </div>

                <form class="w-full max-w-xl mx-auto" action="{{ route('certificate.download') }}" method="POST">
                    @csrf
                    <div class="flex flex-col sm:flex-row items-center gap-4">
                        <div class="w-full sm:w-2/3">
                            <label for="certificate" class="block text-sm font-medium text-left mb-1">
                                Certificate Number / Admission
                                number <span class="text-red-600">*</span>
                            </label>
                            <input id="certificate" type="text" name="getdata" required
                                placeholder="Enter Certificate Number or Admission Number"
                                class="w-full px-5 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-brand text-sm" />
                        </div>
                        <div class="w-full sm:w-auto pt-2 sm:pt-6">
                            <button type="submit"
                                class="w-full sm:w-auto bg-brand hover:bg-brand text-white px-6 py-3 transition-all duration-300 text-sm font-medium">
                                Download
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Optional Footer Note -->
                <p class="text-xs text-gray-500 mt-6 italic">* If you face any issues, please contact the school
                    administration office.</p>
            </div>
        </section>

    </div>
</section>
