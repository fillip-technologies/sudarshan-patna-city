@include('shared.menu')

<x-layout.header :utility="true" />

<style>
    [x-cloak] {
        display: none !important;
    }
</style>

<!-- Hero Section: photo slides from Admin > Manage Slider; the hero video plays only when there are no slide photos -->
@props(['sliders'])
@php
    $isVideoPath = fn (?string $p) => $p && preg_match('/\.(mp4|webm|ogg|mov|m4v)$/i', $p);

    // 1) Slide photos from Admin > Manage Slider come first
    $imageSliders = collect($sliders)->filter(fn ($s) => !$isVideoPath($s->slider_img) && is_file(public_path($s->slider_img)))->values();

    // 2) No slide photos: play the admin video, else public/video/hero-video.mp4
    $adminVideo = collect($sliders)->first(fn ($s) => $isVideoPath($s->slider_img) && is_file(public_path($s->slider_img)));
    $heroVideo = $imageSliders->count() ? null : ($adminVideo
        ? asset($adminVideo->slider_img)
        : (is_file(public_path('video/hero-video.mp4')) ? asset('video/hero-video.mp4') : null));

    // 3) Slides to show (built-in photos if there are neither slides nor a video)
    $heroSlides = $imageSliders->count()
        ? $imageSliders->map(fn ($s) => ['image' => asset($s->slider_img), 'heading' => $s->title, 'subheading' => $s->description])
        : collect([
            ['school-assembly-group.jpg',     'Sudarshan Central School, Patna City', 'Nurturing Young Minds, Building Bright Futures'],
            ['dandiya-celebration-group.jpg', 'Learn Today, Lead Tomorrow!',          'Celebrating culture, joy and togetherness'],
            ['award-winners-students.jpg',    'Education for Excellence',             'Values for Life!'],
            ['cultural-dance-performance.jpg','Beyond Classroom Learning',            'Where every child discovers their talent'],
            ['science-exhibition.jpg',        'Curiosity. Creativity. Confidence.',   'Preparing children for life'],
        ])->map(fn ($s) => ['image' => asset('sudharsan-city-image/' . $s[0]), 'heading' => $s[1], 'subheading' => $s[2]]);
@endphp

@if (!$heroVideo && $heroSlides->count())
    <link rel="preload" as="image" href="{{ $heroSlides->first()['image'] }}" fetchpriority="high">
@endif

<section
    x-data="{
        activeSlide: 0,
        slides: {{ $heroVideo ? '[]' : $heroSlides->values()->toJson() }},
        videoPaused: false,

        toggleVideo() {
            const v = this.$refs.heroVideo;
            if (!v) return;
            v.paused ? v.play() : v.pause();
            this.videoPaused = v.paused;
        },

        timer: null,
        startCarousel() {
            clearInterval(this.timer);
            if (this.slides.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            this.timer = setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slides.length;
            }, 5000);
        },
        goTo(i) {
            this.activeSlide = (i + this.slides.length) % this.slides.length;
            this.startCarousel(); // restart the 5 seconds
        },

        fitHeight() {
            const set = () => {
                const header = document.querySelector('header');
                this.$el.style.height = (window.innerWidth >= 1024 && header)
                    ? Math.max(440, window.innerHeight - header.getBoundingClientRect().height) + 'px'
                    : '';
            };
            set();
            window.addEventListener('resize', set);
        }
    }"
    x-init="startCarousel(); fitHeight()"
    class="relative w-full h-[calc(100vh-11rem)] min-h-[440px] overflow-hidden bg-brand-dark">

    @if ($heroVideo)
        {{-- Video-only hero: renders immediately at opacity-100 with no poster or fallback image flashing first --}}
        <video x-ref="heroVideo"
            x-init="if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { $el.pause(); $el.removeAttribute('autoplay'); videoPaused = true; }"
            class="absolute inset-0 z-[5] h-full w-full object-cover"
            autoplay muted loop playsinline preload="auto" aria-hidden="true">
            <source src="{{ $heroVideo }}" type="video/mp4">
        </video>

        {{-- Pause / play toggle --}}
        <button type="button" @click="toggleVideo()"
            :aria-label="videoPaused ? 'Play background video' : 'Pause background video'"
            class="absolute bottom-4 right-4 z-30 flex h-10 w-10 items-center justify-center rounded-full bg-black/40 text-white ring-1 ring-white/40 backdrop-blur-sm transition hover:bg-yellow-400 hover:text-brand">
            <i class="fas" :class="videoPaused ? 'fa-play' : 'fa-pause'"></i>
        </button>
    @else
        {{-- Photo carousel --}}
        <template x-for="(slide, index) in slides" :key="index">
            <div x-show="activeSlide === index" x-transition:enter="transition-opacity duration-1000"
                x-transition:enter-start="opacity-60" x-transition:enter-end="opacity-100"
                class="absolute top-0 left-0 w-full h-full z-0">
                <img :src="slide.image" :alt="slide.heading" :fetchpriority="index === 0 ? 'high' : 'low'" decoding="async" class="w-full h-full object-cover">
            </div>
        </template>

        @if ($heroSlides->count() > 1)
            <button type="button" @click="goTo(activeSlide - 1)" aria-label="Previous slide"
                class="absolute left-3 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-black/40 text-white ring-1 ring-white/40 transition hover:bg-yellow-400 hover:text-brand md:left-6">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
            </button>
            <button type="button" @click="goTo(activeSlide + 1)" aria-label="Next slide"
                class="absolute right-3 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-black/40 text-white ring-1 ring-white/40 transition hover:bg-yellow-400 hover:text-brand md:right-6">
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </button>
        @endif

        <div class="absolute bottom-16 left-1/2 transform -translate-x-1/2 z-10 md:flex space-x-3 hidden">
            <template x-for="(slide, index) in slides" :key="index">
                <button type="button" @click="goTo(index)" :aria-label="'Show slide ' + (index + 1)" :class="activeSlide === index ? 'bg-white' : 'bg-white/50'"
                    class="w-3 h-3 rounded-full transition-all duration-300"></button>
            </template>
        </div>
    @endif
</section>

@props(['hnews'])
@if($hnews->count())
<div class="absolute bottom-0 w-full bg-yellow-300 text-brand font-medium py-1 sm:py-2 overflow-hidden flex items-center">
  <div class="flex animate-marquee gap-8 sm:gap-12 font-serif text-xs sm:text-base">
    @foreach($hnews as $notice)
      <span class="inline-block whitespace-nowrap flex items-center">
        <span class="mr-2 text-lg sm:text-xl" aria-hidden="true">•</span>

        @if($notice->link)
          <a href="{{ $notice->link }}" target="_blank" class="hover:underline">
            {!! $notice->notice !!}
          </a>
        @else
          {!! $notice->notice !!}
        @endif
      </span>
    @endforeach
  </div>
</div>
@endif

<style>
@keyframes marquee {
  0% { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}
.animate-marquee {
  animation: marquee 60s linear infinite;
}
</style>
