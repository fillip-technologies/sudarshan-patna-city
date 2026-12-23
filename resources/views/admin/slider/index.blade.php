@extends('admin.include.layout')

@section('title', 'Manage Hero Video')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-800">Homepage Hero Video</h2>
            <p class="mt-1 text-sm text-slate-500">
                The homepage hero shows video only. The newest video here is the one that plays. Old slider photos are not shown.
            </p>
        </div>
        <a href="{{ route('admin.slider.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
            <i class="fas fa-cloud-arrow-up text-xs"></i>
            <span>Upload New Video</span>
        </a>
    </div>

    @php
        $isVideoFile = fn ($s) => (bool) preg_match('/\.(mp4|webm|ogg|mov|m4v)$/i', $s->slider_img ?? '');
        $playingId = $sliders->last(fn ($s) => $isVideoFile($s) && is_file(public_path($s->slider_img)))?->id;
        $videoPlays = $playingId || is_file(public_path('video/hero-video.mp4'));
    @endphp
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($sliders as $slider)
            @php
                $isVideo = $isVideoFile($slider);
            @endphp
            <div class="group flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand/10">
                <div class="relative aspect-[16/10] overflow-hidden bg-slate-900">
                    @if ($isVideo)
                        <video src="{{ asset($slider->slider_img) }}" controls muted loop playsinline preload="metadata"
                            class="h-full w-full object-cover"></video>
                        <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-yellow-400 px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-brand shadow">
                            <i class="fas fa-video text-[9px]"></i> Hero Video{{ $slider->id === $playingId ? ' (playing)' : ' (not showing)' }}
                        </span>
                    @else
                        <img src="{{ asset($slider->slider_img) }}" alt="{{ $slider->title ?: 'Slider Image' }}"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-brand px-3 py-1 text-[10px] font-extrabold uppercase tracking-wider text-white shadow">
                            <i class="fas fa-image text-[9px]"></i> Photo{{ $videoPlays ? ' (not showing)' : '' }}
                        </span>
                    @endif
                </div>

                <div class="flex-1 p-5">
                    <h3 class="truncate text-base font-bold text-slate-800">
                        {{ $slider->title ?: ($isVideo ? 'Hero Video' : 'Slider Image') }}
                    </h3>
                    @if ($slider->description)
                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">
                            {{ Str::limit($slider->description, 80) }}
                        </p>
                    @else
                        <p class="mt-1.5 text-xs italic text-slate-400">No description added</p>
                    @endif
                </div>

                <div class="flex items-center justify-between gap-2 border-t border-slate-100 bg-[#F5F8FD]/50 px-5 py-3">
                    <a href="{{ route('admin.slider.edit', $slider->id) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700 ring-1 ring-amber-200 transition hover:bg-yellow-400 hover:text-brand">
                        <i class="fas fa-pen text-[10px]"></i> Edit
                    </a>
                    <form action="{{ route('admin.slider.destroy', $slider->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this hero media?')"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 ring-1 ring-red-200 transition hover:bg-red-600 hover:text-white">
                            <i class="fas fa-trash text-[10px]"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white p-12 text-center shadow-sm ring-1 ring-brand/10">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand/10 text-xl text-brand">
                    <i class="fas fa-video"></i>
                </span>
                <p class="mt-4 text-sm font-semibold text-slate-700">No hero video uploaded yet</p>
                <p class="mt-1 text-xs text-slate-400">Click <strong>Upload New Video</strong> to add one.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
