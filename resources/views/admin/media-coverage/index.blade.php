@extends('admin.include.layout')

@section('title', 'Media Coverage')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-800">Media Coverage</h2>
            <p class="mt-1 text-sm text-slate-500">Newspaper clippings shown on the homepage. The newest one you add is shown first.</p>
        </div>
        <a href="{{ route('admin.media-coverage.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
            <i class="fas fa-plus text-xs"></i> <span>Add New Clipping</span>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($items as $item)
            <div class="flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-brand/10">
                <a href="{{ asset($item->image) }}" target="_blank" class="relative block aspect-[16/11] bg-slate-100">
                    <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="absolute inset-0 h-full w-full object-contain p-2">
                </a>
                <div class="flex-1 p-5">
                    <h3 class="line-clamp-2 text-base font-bold leading-snug text-slate-800">{{ $item->title }}</h3>
                    <p class="mt-1.5 text-xs font-semibold text-brand">
                        {{ collect([$item->newspaper, $item->published_on?->format('d M Y')])->filter()->implode(' · ') ?: 'Newspaper and date not added' }}
                    </p>
                    @if ($item->description)
                        <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500">{{ $item->description }}</p>
                    @endif
                </div>
                <div class="flex items-center justify-between gap-2 border-t border-slate-100 bg-[#F5F8FD]/50 px-5 py-3">
                    <a href="{{ route('admin.media-coverage.edit', $item) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700 ring-1 ring-amber-200 transition hover:bg-yellow-400 hover:text-brand">
                        <i class="fas fa-pen text-[10px]"></i> Edit
                    </a>
                    <form action="{{ route('admin.media-coverage.destroy', $item) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this clipping?')"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 ring-1 ring-red-200 transition hover:bg-red-600 hover:text-white">
                            <i class="fas fa-trash text-[10px]"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white p-12 text-center shadow-sm ring-1 ring-brand/10">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand/10 text-xl text-brand"><i class="fas fa-newspaper"></i></span>
                <p class="mt-4 text-sm font-semibold text-slate-700">No media coverage added yet</p>
                <p class="mt-1 text-xs text-slate-400">Click <strong>Add New Clipping</strong>. The homepage section stays hidden until then.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
