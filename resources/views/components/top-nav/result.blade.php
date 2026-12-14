<section class="bg-white text-brand">
    <div class="max-w-6xl mx-auto px-4 py-12">

        <!-- Section Heading -->
        <h2 class="text-center text-3xl font-serif font-light mb-10 relative">
            <span class="px-4 relative z-10 bg-white">Examination Results</span>
            <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
        </h2>

        <section class="bg-white text-brand py-4">
            <div class="mx-auto px-4 text-center">

                <!-- Intro Text -->
                <div class="text-center max-w-2xl mx-auto">
                    <p class="uppercase tracking-wider text-lg font-semibold mb-2">Student Academic Results</p>
                    <p class="mb-3 text-sm sm:text-base leading-relaxed">
                        Select your class and section below to view or download your result in PDF format. Please ensure
                        you
                        choose the correct details before submitting.
                    </p>
                    <p class="text-sm text-gray-500 italic mb-8">
                        Your result data is secure and will not be published. Required fields are marked
                        <span class="text-red-600">*</span>
                    </p>
                </div>

                <!-- Form -->
                <form action="" method="POST" class="w-full max-w-xl mx-auto">
                    @csrf
                    <div class="flex flex-col gap-6">


                        <div class="w-full">
                            <label for="class" class="block text-sm font-medium text-left mb-1">
                                Select Class <span class="text-red-600">*</span>
                            </label>
                            <select id="class" name="class" required
                                class="w-full px-5 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-brand text-sm">
                                <option value="" disabled selected>-- Select Class --</option>
                                <option value="2">Class 1</option>
                                <option value="2">Class 2</option>
                                <option value="3">Class 3</option>
                                <option value="4">Class 4</option>
                                <option value="5">Class 5</option>
                                <option value="6">Class 6</option>
                                <option value="7">Class 7</option>
                                <option value="8">Class 8</option>
                                <option value="9">Class 9</option>
                                <option value="10">Class 10</option>
                                <option value="11">Class 11</option>
                                <option value="12">Class 12</option>
                            </select>
                        </div>


                        <div class="w-full">
                            <label for="section" class="block text-sm font-medium text-left mb-1">
                                Select Section <span class="text-red-600">*</span>
                            </label>
                            <select id="section" name="section" required
                                class="w-full px-5 py-3 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-brand text-sm">
                                <option value="" disabled selected>-- Select Section --</option>
                                <option value="A">Section A</option>
                                <option value="B">Section B</option>
                                 <option value="C">Section C</option>
                            </select>
                        </div>


                        <div class="w-full sm:w-auto">
                            <button type="submit"
                                class="w-full sm:w-auto bg-brand hover:bg-brand text-white px-6 py-3 transition-all duration-300 text-sm font-medium">
                                View Result
                            </button>
                        </div>
                    </div>
                </form>

                {{-- @if (session('pdf'))
        <div id="resultArea" class="mt-8">
          <h3 class="text-lg font-semibold mb-3">Your Result:</h3>
          <a href="{{ session('pdf') }}" target="_blank"
            class="text-brand underline font-medium hover:text-yellow-400">
            Download Result PDF
          </a>
        </div>
        @endif --}}

                <p class="text-xs text-gray-500 mt-6 italic">
                    * If you face any issues, please contact the school administration office.
                </p>
            </div>
        </section>
    </div>
</section>
