<section class="bg-white text-brand">
    <div class="max-w-6xl mx-auto px-4 py-12">
        <h2 class="text-center text-3xl font-serif font-light mb-10 relative">
            <span class="px-4 relative z-10 bg-white">Our Team</span>
            <div class="absolute left-0 right-0 top-1/2 h-[1px] bg-gray-300 z-0"></div>
        </h2>

        @foreach ($departments as $department => $teachers)
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="mb-12 mt-12 bg-brand py-4 px-4">
                    <h2 class="text-2xl text-center font-semibold mb-1 text-white">
                        {{ $department }}
                    </h2>
                    <!--<p class="text-lg text-center text-white">-->
                    <!--    Meet the teachers of {{ $department }} department.-->
                    <!--</p>-->
                </div>

                <div class="flex flex-wrap justify-center gap-y-14 max-w-3xl mx-auto lg:max-w-full">

                    @foreach ($teachers as $teacher)
                        <div class="group block text-center lg:w-1/5 sm:w-1/3 w-1/2">
                            <div class="relative mb-3">
                                <img src="{{ $teacher->photo }}" 
                                    alt="{{ $teacher->name }} image"
                                    class="w-28 h-28 object-cover rounded-xl mx-auto transition-all duration-500 
                                    border-2 border-transparent group-hover:border-brand" />
                            </div>

                            <h4 class="font-semibold text-center mb-1">
                                {{ $teacher->name }}
                            </h4>

                            <p class="text-sm text-gray-700">
                                {{ $teacher->designation ?? '' }}
                            </p>
                        </div>
                    @endforeach

                </div>
            </div>

        @endforeach

    </div>
</section>
