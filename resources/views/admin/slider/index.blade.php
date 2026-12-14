@extends('admin.include.layout')

@section('title', 'Manage Hero Slider')

@section('content')
<div class="content-wrapper">
    <div class="container mx-auto px-6 py-6">
        <div class="flex flex-wrap justify-between items-center gap-4 mb-4">
            <div>
                <h4 class="text-xl font-semibold text-gray-800">Hero Video &amp; Slider Media</h4>
                <p class="text-sm text-gray-500 mt-1">
                    When a Hero Video (MP4/WebM) is uploaded here, the homepage hero plays only the video. If no video exists, the homepage displays slider images.
                </p>
            </div>
            <a href="{{ route('admin.slider.create') }}"
               class="px-4 py-2 bg-brand text-white text-sm rounded-lg hover:bg-brand/90 transition">
               Upload New
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mt-6">
            @forelse($sliders as $slider)
                @php
                    $isVideo = (bool) preg_match('/\.(mp4|webm|ogg|mov|m4v)$/i', $slider->slider_img ?? '');
                @endphp
                <div class="bg-white rounded-xl shadow hover:shadow-lg overflow-hidden transition flex flex-col">
                    <div class="relative">
                        @if ($isVideo)
                            <video src="{{ asset($slider->slider_img) }}" controls muted loop playsinline preload="metadata"
                                   class="w-full h-44 object-cover bg-black"></video>
                            <span class="absolute top-2 left-2 rounded-full bg-yellow-400 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-brand shadow">
                                Hero Video
                            </span>
                        @else
                            <img src="{{ asset($slider->slider_img) }}"
                                 alt="Slider Image"
                                 class="w-full h-44 object-cover">
                            <span class="absolute top-2 left-2 rounded-full bg-brand px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-white shadow">
                                Slide Image
                            </span>
                        @endif
                    </div>

                    <div class="p-4 flex-1">
                        <h6 class="font-semibold text-gray-800">{{ $slider->title ?: ($isVideo ? 'Hero Video' : 'Slider Image') }}</h6>
                        @if ($slider->description)
                            <p class="text-gray-600 text-sm mt-1">
                                {{ Str::limit($slider->description, 60) }}
                            </p>
                        @endif
                    </div>

                    <div class="px-4 pb-4 flex justify-between items-center">
                        <a href="{{ route('admin.slider.edit', $slider->id) }}"
                           class="px-3 py-1 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600 transition">
                           Edit
                        </a>
                        <form action="{{ route('admin.slider.destroy', $slider->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600 transition"
                                    onclick="return confirm('Delete this hero media?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-xl bg-white p-8 text-center text-gray-500 shadow">
                    No hero media uploaded yet. Click <strong>Upload New</strong> to add a hero video or slider image.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
