@extends('admin.include.layout')

@section('title', 'Manage Gallery')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-800">All Galleries</h2>
            <p class="mt-1 text-sm text-slate-500">Organize photo albums shown on the homepage and Gallery page.</p>
        </div>
        <a href="{{ route('admin.gallery.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
            <i class="fas fa-plus text-xs"></i>
            <span>Add New Gallery</span>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($galleries as $gallery)
            @php $count = count($gallery->image_path ?? []); @endphp
            <div class="group flex flex-col justify-between overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand/10">
                <div>
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100">
                        @if (isset($gallery->image_path[0]))
                            <img src="{{ asset($gallery->image_path[0]) }}" alt="{{ $gallery->alt_text }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-slate-300">
                                <i class="fas fa-images text-3xl"></i>
                            </div>
                        @endif
                        <span class="absolute right-3 top-3 rounded-full bg-brand-dark/80 px-2.5 py-1 text-[10px] font-bold text-white backdrop-blur-sm">
                            {{ $count }} {{ Str::plural('photo', $count) }}
                        </span>
                    </div>

                    <div class="p-5">
                        <span class="inline-flex rounded-full bg-brand/10 px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">
                            {{ $gallery->gallery_type ?: 'Gallery' }}
                        </span>
                        <h3 class="mt-2 truncate text-base font-bold text-slate-800">
                            {{ $gallery->alt_text ?: ($gallery->gallery_type ?: 'Campus Gallery') }}
                        </h3>
                        @if ($gallery->description)
                            <p class="mt-1 line-clamp-2 text-xs text-slate-500">{{ Str::limit($gallery->description, 60) }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 border-t border-slate-100 bg-[#F5F8FD]/50 px-5 py-3">
                    <a href="{{ route('admin.gallery.edit', $gallery->id) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700 ring-1 ring-amber-200 transition hover:bg-yellow-400 hover:text-brand">
                        <i class="fas fa-pen text-[10px]"></i> Edit
                    </a>
                    <form action="{{ route('admin.gallery.destroy', $gallery->id) }}" method="POST"
                        onsubmit="return confirm('Delete this gallery and all its images?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 ring-1 ring-red-200 transition hover:bg-red-600 hover:text-white">
                            <i class="fas fa-trash text-[10px]"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white p-12 text-center shadow-sm ring-1 ring-brand/10">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand/10 text-xl text-brand">
                    <i class="fas fa-photo-video"></i>
                </span>
                <p class="mt-4 text-sm font-semibold text-slate-700">No galleries created yet</p>
                <p class="mt-1 text-xs text-slate-400">Click <strong>Add New Gallery</strong> to upload campus photos.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
