@extends('admin.include.layout')

@section('title', 'Upload Hero Media')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="flex items-center justify-between gap-4 border-b border-slate-100 bg-gradient-to-r from-brand to-brand-dark px-6 py-5 text-white">
            <div>
                <h2 class="text-lg font-extrabold">Upload Slider Photos or Hero Video</h2>
                <p class="mt-0.5 text-xs text-blue-100/85">Supported: JPG, PNG, WEBP, MP4, WebM (max {{ ini_get('post_max_size') }}B in total per upload)</p>
            </div>
            <a href="{{ route('admin.slider.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-yellow-400 hover:text-brand">
                <i class="fas fa-arrow-left text-[10px]"></i> Back
            </a>
        </div>

        <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-6 sm:p-8">
            @csrf

            <div>
                <label for="slider_img" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Slider Photos or Hero Video <span class="text-red-500">*</span>
                </label>
                <input type="file" name="slider_img[]" id="slider_img" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/ogg,video/quicktime" multiple required
                    class="block w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 p-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-brand file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-brand-dark">
                <p class="mt-1.5 text-xs text-slate-500">You can choose up to 6 photos at once (hold Ctrl to select several). Wide photos look best, about 1920 x 800.</p>
            </div>

            <div>
                <label for="title" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Title <span class="font-normal normal-case text-slate-400">(optional)</span>
                </label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" placeholder="e.g. Campus Hero Video"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">
            </div>

            <div>
                <label for="description" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Description <span class="font-normal normal-case text-slate-400">(optional)</span>
                </label>
                <textarea name="description" id="description" rows="3" placeholder="Optional note or subtitle"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">{{ old('description') }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:bg-yellow-400 hover:text-brand">
                    <i class="fas fa-cloud-arrow-up text-xs"></i> Upload Media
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
