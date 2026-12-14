<!-- Import Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

<section class="relative bg-white py-20 px-6 sm:px-12 md:px-20">
  <div class="max-w-7xl mx-auto text-center">

    <!-- Heading -->
    <div class="text-center mb-16">
      <p class="text-sm text-gray-600 tracking-wider uppercase mb-2">
        OUR ALUMNI AND THEIR EXPERIENCES
      </p>
      <h1 class="text-4xl md:text-5xl text-brand">
        See Yourself Here
      </h1>
    </div>

    <!-- Swiper Container -->
    <div class="swiper mySwiper py-12">
      <div class="swiper-wrapper">
        @foreach($alumni as $alumnus)
          <div class="swiper-slide">
            <div class="relative group h-[50vh] overflow-hidden">
              <img src="{{ $alumnus['photo'] }}" alt="{{ $alumnus['name'] }}"
                   class="w-full h-full object-cover transform transition duration-500 group-hover:scale-110">
              <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-transparent 
                          opacity-0 group-hover:opacity-100 transition duration-500 flex flex-col 
                          justify-end text-center p-6">
                <p class="text-white italic mb-4 text-lg leading-relaxed">
                  "{{ $alumnus['quote'] }}"
                </p>
                <h4 class="text-yellow-300 font-bold text-xl">{{ $alumnus['name'] }}</h4>
                <span class="text-gray-200 text-sm">{{ $alumnus['designation'] }}</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Swiper Pagination -->
      <div class="swiper-pagination mt-12"></div>
    </div>
  </div>
</section>

<style>
  .swiper-pagination {
    position: relative !important;
    margin-top: 2rem;
  }
</style>

<!-- Import Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  var swiper = new Swiper(".mySwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
      pauseOnMouseEnter: true,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      640: { slidesPerView: 1 },
      768: { slidesPerView: 2 },
      1024: { slidesPerView: 3 },
      1280: { slidesPerView: 4 },
    },
  });
</script>
