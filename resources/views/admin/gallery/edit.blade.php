@extends('admin.include.layout')

@section('title', 'Edit Gallery')

@section('content')
<div class="mx-auto max-w-4xl space-y-6">
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="flex items-center justify-between gap-4 border-b border-slate-100 bg-gradient-to-r from-brand to-brand-dark px-6 py-5 text-white">
            <div>
                <h2 class="text-lg font-extrabold">Edit Gallery</h2>
                <p class="mt-0.5 text-xs text-blue-100/85">Update category or add more photos to this album</p>
            </div>
            <a href="{{ route('admin.gallery.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-yellow-400 hover:text-brand">
                <i class="fas fa-arrow-left text-[10px]"></i> Back
            </a>
        </div>

        <form action="{{ route('admin.gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div>
                <label for="gallery_type" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Gallery Type / Category
                </label>
                <input type="text" id="gallery_type" name="gallery_type" value="{{ old('gallery_type', $gallery->gallery_type) }}"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">
            </div>

            <div>
                <label for="images" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Upload Additional Images <span class="font-normal normal-case text-slate-400">(optional)</span>
                </label>
                <input type="file" id="images" name="images[]" multiple accept="image/*"
                    class="block w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 p-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-brand file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-brand-dark">
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:bg-yellow-400 hover:text-brand">
                    <i class="fas fa-save text-xs"></i> Update Gallery
                </button>
                <a href="{{ route('admin.gallery.index') }}"
                    class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-200">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-brand/10">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-700">Current Images</h3>
            <span class="rounded-full bg-[#F5F8FD] px-3 py-1 text-xs font-bold text-slate-500">
                {{ count($gallery->image_path ?? []) }} photos
            </span>
        </div>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
            @forelse ($gallery->image_path ?? [] as $index => $img)
                <div class="group relative overflow-hidden rounded-xl bg-slate-100 ring-1 ring-brand/10">
                    <img src="{{ asset($img) }}" alt="" class="aspect-[4/3] w-full object-cover">
                    <form action="{{ route('admin.gallery.image.delete', [$gallery->id, $index]) }}" method="POST"
                        onsubmit="return confirm('Remove this image?')"
                        class="absolute right-2 top-2">
                        @csrf @method('DELETE')
                        <button type="submit" title="Delete image"
                            class="flex h-7 w-7 items-center justify-center rounded-full bg-red-600/90 text-xs text-white shadow transition hover:bg-red-700">
                            <i class="fas fa-xmark"></i>
                        </button>
                    </form>
                </div>
            @empty
                <p class="col-span-full py-6 text-center text-sm text-slate-400">No images in this gallery yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
