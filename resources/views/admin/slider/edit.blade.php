@extends('admin.include.layout')

@section('title', 'Edit Hero Video')

@section('content')
@php
    $isVideo = (bool) preg_match('/\.(mp4|webm|ogg|mov|m4v)$/i', $slider->slider_img ?? '');
@endphp
<div class="mx-auto max-w-3xl">
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="flex items-center justify-between gap-4 border-b border-slate-100 bg-gradient-to-r from-brand to-brand-dark px-6 py-5 text-white">
            <div>
                <h2 class="text-lg font-extrabold">Edit Hero Video</h2>
                <p class="mt-0.5 text-xs text-blue-100/85">Update title, caption, or replace the current video</p>
            </div>
            <a href="{{ route('admin.slider.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-yellow-400 hover:text-brand">
                <i class="fas fa-arrow-left text-[10px]"></i> Back
            </a>
        </div>

        <form action="{{ route('admin.slider.update', $slider->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-2 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Current {{ $isVideo ? 'Hero Video' : 'Slider Image' }}
                </label>
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-900 sm:max-w-md">
                    @if ($isVideo)
                        <video src="{{ asset($slider->slider_img) }}" controls muted loop playsinline class="w-full"></video>
                    @else
                        <img src="{{ asset($slider->slider_img) }}" alt="Slider Image" class="w-full object-cover">
                    @endif
                </div>
            </div>

            <div>
                <label for="slider_img" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Upload New Video <span class="font-normal normal-case text-slate-400">(optional, max {{ ini_get('upload_max_filesize') }}B)</span>
                </label>
                <input type="file" name="slider_img" id="slider_img" accept="video/mp4,video/webm,video/ogg,video/quicktime"
                    class="block w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 p-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-brand file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-brand-dark">
            </div>

            <div>
                <label for="title" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Title <span class="font-normal normal-case text-slate-400">(optional)</span>
                </label>
                <input type="text" name="title" id="title" value="{{ old('title', $slider->title) }}"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Description <span class="font-normal normal-case text-slate-400">(optional)</span>
                </label>
                <textarea name="description" id="description" rows="4"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">{{ old('description', $slider->description) }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:bg-yellow-400 hover:text-brand">
                    <i class="fas fa-save text-xs"></i> Update Video
                </button>
                <a href="{{ route('admin.slider.index') }}"
                    class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-200">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
