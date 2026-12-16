@extends('admin.include.layout')

@section('title', 'Add Gallery')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="flex items-center justify-between gap-4 border-b border-slate-100 bg-gradient-to-r from-brand to-brand-dark px-6 py-5 text-white">
            <div>
                <h2 class="text-lg font-extrabold">Add New Gallery</h2>
                <p class="mt-0.5 text-xs text-blue-100/85">Create a category and upload one or more photos</p>
            </div>
            <a href="{{ route('admin.gallery.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-yellow-400 hover:text-brand">
                <i class="fas fa-arrow-left text-[10px]"></i> Back
            </a>
        </div>

        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-6 sm:p-8">
            @csrf

            <div>
                <label for="gallery_type" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Gallery Type / Category
                </label>
                <input type="text" id="gallery_type" name="gallery_type" value="{{ old('gallery_type') }}"
                    placeholder="e.g. Campus, Academics, Cultural, Sports"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">
            </div>

            <div>
                <label for="images" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Upload Images <span class="text-red-500">*</span>
                </label>
                <input type="file" id="images" name="images[]" multiple accept="image/*"
                    class="block w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 p-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-brand file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-brand-dark">
                <p class="mt-1.5 text-xs text-slate-400">You can select multiple photos at once.</p>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:bg-yellow-400 hover:text-brand">
                    <i class="fas fa-check text-xs"></i> Save Gallery
                </button>
                <a href="{{ route('admin.gallery.index') }}"
                    class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-200">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
