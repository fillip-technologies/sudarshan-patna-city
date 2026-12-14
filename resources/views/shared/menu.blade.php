<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
    integrity="sha512-k6RqeWeci5ZR/Lv4MR0sA0FfDOM6a+RbF2JZl3PFFxeAnXqI5UPTP6gM0HZrYI1Hko+yl8qzFZqtZKsFHjzDQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />


<nav id="drawer"
    class="fixed top-0 right-0 w-3/4 md:w-1/5 bg-brand text-white z-[1200]
        transform translate-x-full transition-transform duration-500 ease-[cubic-bezier(0.86,0,0.07,1)]
        shadow-2xl overflow-y-auto max-h-screen">


    <!-- Close Icon -->
    <button onclick="toggleDrawer()"
        class="absolute top-2 right-4 text-4xl text-white hover:text-gray-300 rounded-full z-50">
        &times;
    </button>




    <!-- Top Section -->
    {{-- Quick shortcuts (3 equal columns so they always fit). Replaced the old school's
         "Online Registration" / "Fee Payment" portal shortcuts (2026-12-10). --}}
    <div class="mt-14 grid grid-cols-3 border-b border-white/20 py-4 text-center">
        <a class="flex flex-col items-center gap-1 px-1 hover:text-yellow-300" href="{{ url('/') }}">
            <i class="fas fa-home text-xl"></i>
            <span class="text-xs font-semibold text-white/90">Home</span>
        </a>
        <a class="flex flex-col items-center gap-1 px-1 hover:text-yellow-300" href="#open-enquiry" onclick="toggleDrawer()">
            <i class="fas fa-file-pen text-xl"></i>
            <span class="text-xs font-semibold text-white/90">Enquiry</span>
        </a>
        <a class="flex flex-col items-center gap-1 px-1 hover:text-yellow-300" href="tel:{{ str_replace(' ', '', config('school.phone')) }}">
            <i class="fas fa-phone text-xl"></i>
            <span class="text-xs font-semibold text-white/90">Call Us</span>
        </a>
    </div>


    <!-- Navigation Links -->
    <ul class="w-11/12 mx-auto text-sm font-semibold tracking-wide md:text-lg space-y-5 mt-5 pb-5">

        <!-- HOME -->
        <li x-data="{ open: false }"
            class="bg-brand border border-white/30 px-4 py-2 hover:bg-yellow-300 group transition-colors duration-300">
            <div class="flex items-center gap-4">
                <i
                    class="fas fa-home text-white w-6 text-center group-hover:text-brand transition-colors duration-300"></i>
                <a href="/" class="text-white group-hover:text-brand transition-colors duration-300">HOME</a>
            </div>
        </li>

        <!-- ABOUT US -->
        <li x-data="{ open: false }" @click="open = !open"
            class="bg-brand border border-white/30 px-4 py-2 hover:bg-yellow-300 group transition-colors duration-300">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <i
                        class="fas fa-info-circle w-6 text-center text-white group-hover:text-brand transition-colors duration-300"></i>
                    <p class="text-white group-hover:text-brand transition-colors duration-300 cursor-pointer">
                        ABOUT US
                    </p>
                </div>
                <button class="focus:outline-none">
                    <i :class="open ? 'rotate-90' : ''"
                        class="fas fa-chevron-right text-xl transform transition-transform duration-300 text-white group-hover:text-brand"></i>
                </button>
            </div>
            <ul x-show="open" x-transition class="mt-3 ml-10 space-y-2 text-base">
                <li><a href="/about-school"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300">About School</a>
                </li>
                <li><a href="/mission-vision"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300">Mission &
                        Vision</a></li>
                <li><a href="/founder-message"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300">Founder's
                        Message</a></li>
                <li><a href="/manager-message"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300">Manager's
                        Message</a></li>
                {{-- hidden 2026-12-10
                <li><a href="/director-message"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300">Meet the
                        Director</a></li>
                --}}
                <li><a href="/principal-message"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300">Meet the
                        Principal</a></li>
                {{-- hidden 2026-12-10
                <li><a href="/headmistress-message"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300">Meet the
                        Headmistress</a></li>
                <li><a href="/our-team"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300">Our
                        Educators</a></li>
                --}}
            </ul>
        </li>

        <!-- ACADEMIC -->
        <li x-data="{ open: false }"
            class="bg-brand border border-white/30 px-4 py-2 hover:bg-yellow-300 group transition-colors duration-300">


            <div @click="open = !open" class="flex justify-between items-center cursor-pointer">
                <div class="flex items-center gap-4">
                    <i
                        class="fas fa-book text-white w-6 text-center group-hover:text-brand transition-colors duration-300"></i>
                    <p class="text-white group-hover:text-brand transition-colors duration-300">ACADEMICS</p>
                </div>
                <i :class="open ? 'rotate-90' : ''"
                    class="fas fa-chevron-right text-xl transition-transform duration-300 transform text-white group-hover:text-brand"></i>
            </div>


            {{-- Academics (updated 2026-12-10): same items as the desktop menu. '#' = page not made yet. --}}
            <ul x-show="open" x-transition class="mt-3 ml-10 space-y-3 text-base">
                @foreach ([['Activity Calendar', '#'], ['Education Policy', '#'], ['Educational Excursions', '#'], ['Fee Structure', '#'], ['Image Gallery', '/gallery-view']] as [$text, $href])
                    <li><a href="{{ $href }}" @if ($href === '#') onclick="return false;" title="Coming soon" @endif
                            class="text-white/80 group-hover:text-brand transition-colors duration-300">{{ $text }}</a></li>
                @endforeach
            </ul>
        </li>


        {{-- Phone menu order (2026-12-10) matches the navbar: Home, About Us, Academics, Feedback, Facilities, News & Events, Image Gallery, Admission, Contact Us. Co-Curricular and Download removed. --}}
        <!-- FEEDBACK -->
        <li class="bg-brand border border-white/30 px-4 py-2 hover:bg-yellow-300 group transition-colors duration-300">
            <a href="{{ url('/feedback') }}" class="flex items-center gap-4">
                <i class="fas fa-comment-dots text-white w-6 text-center group-hover:text-brand transition-colors duration-300"></i>
                <span class="text-white group-hover:text-brand transition-colors duration-300">FEEDBACK</span>
            </a>
        </li>

        <!-- FACILITIES -->
        <li x-data="{ open: false }" @click="open = !open"
            class="bg-brand border border-white/30 px-4 py-2 hover:bg-yellow-300 group transition-colors duration-300">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <i
                        class="fas fa-building-columns text-white w-6 text-center group-hover:text-brand transition-colors duration-300"></i>
                    <p class="text-white group-hover:text-brand transition-colors duration-300 cursor-pointer">
                        FACILITIES</p>
                </div>
                <button class="focus:outline-none">
                    <i :class="open ? 'rotate-90' : ''"
                        class="fas fa-chevron-right text-xl transition-transform duration-300 transform text-white group-hover:text-brand"></i>
                </button>
            </div>
            <ul x-show="open" x-transition class="mt-3 ml-10 space-y-3 text-base">
                {{-- Facilities list comes from resources/data/facilities.php (excluding unconfirmed items) --}}
                @foreach (array_filter(include resource_path('data/facilities.php'), fn ($f) => empty($f['hidden'])) as $fac)
                    <li><a href="/{{ $fac['slug'] }}"
                            class="text-white/80 group-hover:text-brand transition-colors duration-300">{{ $fac['title'] }}</a>
                    </li>
                @endforeach
            </ul>
        </li>

        <!-- NEWS & EVENTS -->
        <li x-data="{ open: false }" @click="open = !open"
            class="bg-brand border border-white/30 px-4 py-2 hover:bg-yellow-300 group transition-colors duration-300">
            <div class="flex justify-between items-center cursor-pointer">
                <div class="flex items-center gap-4">
                    <i class="fas fa-newspaper text-white w-6 text-center group-hover:text-brand transition-colors duration-300"></i>
                    <p class="text-white group-hover:text-brand transition-colors duration-300">NEWS &amp; EVENTS</p>
                </div>
                <button class="focus:outline-none">
                    <i :class="open ? 'rotate-90' : ''"
                        class="fas fa-chevron-right text-xl transition-transform duration-300 transform text-white group-hover:text-brand"></i>
                </button>
            </div>
            <ul x-show="open" x-transition class="mt-3 ml-10 space-y-3 text-base">
                <li><a href="{{ url('notices') }}" class="text-white/80 group-hover:text-brand transition-colors duration-300">Notices</a></li>
                <li><a href="{{ url('events') }}" class="text-white/80 group-hover:text-brand transition-colors duration-300">Recent Events</a></li>
            </ul>
        </li>

        <!-- IMAGE GALLERY -->
        <li class="bg-brand border border-white/30 px-4 py-2 hover:bg-yellow-300 group transition-colors duration-300">
            <a href="{{ route('gallery-view') }}" class="flex items-center gap-4">
                <i class="fas fa-image text-white w-6 text-center group-hover:text-brand transition-colors duration-300"></i>
                <span class="text-white group-hover:text-brand transition-colors duration-300">IMAGE GALLERY</span>
            </a>
        </li>

        <!-- ADMISSION -->
        <li x-data="{ open: false }" @click="open = !open"
            class="bg-brand border border-white/30 px-4 py-2 hover:bg-yellow-300 group transition-colors duration-300">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <i
                        class="fas fa-user-plus text-white w-6 text-center group-hover:text-brand transition-colors duration-300"></i>
                    <p class="text-white group-hover:text-brand transition-colors duration-300 cursor-pointer">
                        ADMISSION</p>
                </div>
                <button class="focus:outline-none">
                    <i :class="open ? 'rotate-90' : ''"
                        class="fas fa-chevron-right text-xl transition-transform duration-300 transform text-white group-hover:text-brand"></i>
                </button>
            </div>
            <ul x-show="open" x-transition class="mt-3 ml-10 space-y-3 text-base">
                <li><a href="/admission-overview"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300">Admission
                        Overview</a></li>
                <!--<li> <button id="enquiryBtn" type="button"-->
                <!--        class="text-white/80 group-hover:text-brand transition-colors duration-300">Admission Enquiry-->
                <!--        </button>-->
                <!--</li>-->
                 <li><a href="/admission-enquiry"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300">Admission Enquiry
                        </a>
                </li>
                <li><a href="/online-registration"
                        class="text-white/80 group-hover:text-brand transition-colors duration-300 w-4">Online
                        Registration</a>
                </li>
            </ul>
        </li>
        
        <!-- CONTACT -->
        <li x-data="{ open: false }"
            class="bg-brand border border-white/30 px-4 py-2 hover:bg-yellow-300 group transition-colors duration-300">
            <div class="flex items-center gap-4">
                <i
                    class="fas fa-phone-alt text-white w-6 text-center group-hover:text-brand transition-colors duration-300"></i>
                <a href="{{ url('contact') }}"
                    class="text-white group-hover:text-brand transition-colors duration-300">CONTACT US</a>
            </div>
        </li>
    </ul>

    <div class="h-1 bg-yellow-400"></div>
</nav>

<style>
    #drawer::-webkit-scrollbar {
        width: 4px;
    }

    #drawer::-webkit-scrollbar-track {
        background: var(--brand);
    }

    #drawer::-webkit-scrollbar-thumb {
        background-color: #555;
        border-radius: 10px;
    }
</style>
