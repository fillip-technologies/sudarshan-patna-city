@include('shared.menu')


@props(['page' => '', 'banner' => ''])


{{-- <!-- Slim Top Bar -->
<div class="absolute top-0 left-0 w-full bg-brand text-white text-xs sm:text-sm z-30">
    <div
        class="max-w-7xl mx-auto flex justify-end items-center px-4 sm:px-6 md:px-12 py-1 sm:py-2 space-x-4 sm:space-x-6">
        <a href="{{ url('/blog') }}" class="underline hover:text-yellow-300 transition">Blog</a>
        <a href="{{ url('/brochure') }}" class="underline hover:text-yellow-300 transition">Brochure</a>
        <a href="{{ url('/gallery') }}" class="underline hover:text-yellow-300 transition">Gallery</a>
        <a href="{{ url('/faq') }}" class="underline hover:text-yellow-300 transition">FAQ</a>
        <a href="{{ url('/alumni') }}" class="underline hover:text-yellow-300 transition">Alumni</a>
        <a href="{{ url('/results') }}" class="underline hover:text-yellow-300 transition">Results</a>
    </div>
</div> --}}

<x-layout.header />


<!-- Banner Image -->
@if ($banner)
    <div class="relative w-full h-[60vh]">
        <img src="{{ asset($banner) }}" alt="Banner"
            class="absolute inset-0 w-full h-full object-cover object-center shadow-lg" />
    </div>
@endif

<!-- Breadcrumb -->
@if ($page)
    <div class="bg-brand py-3 px-4 sm:px-6 md:px-12">
        <div class="max-w-6xl mx-auto text-yellow-300 text-sm sm:text-base">
            Home <span class="text-white">/ {{ $page }}</span>
        </div>
    </div>
@endif
