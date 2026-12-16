@extends('admin.include.layout')

@section('title', 'Create Notice')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="flex items-center justify-between gap-4 border-b border-slate-100 bg-gradient-to-r from-brand to-brand-dark px-6 py-5 text-white">
            <div>
                <h2 class="text-lg font-extrabold">Add New Notice</h2>
                <p class="mt-0.5 text-xs text-blue-100/85">Publish an announcement to the homepage Notice Board and Notices page</p>
            </div>
            <a href="{{ route('admin.notice.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-yellow-400 hover:text-brand">
                <i class="fas fa-arrow-left text-[10px]"></i> Back
            </a>
        </div>

        <form action="{{ route('admin.notice.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-6 sm:p-8">
            @csrf

            <div>
                <label for="notice" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Notice Text <span class="text-red-500">*</span>
                </label>
                <textarea name="notice" id="notice" rows="6"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-3 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10"
                    placeholder="Write the announcement details...">{{ old('notice') }}</textarea>
                <p class="mt-1.5 text-xs text-slate-400">Plain text. Press Enter for a new line.</p>
                @error('notice') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Attach Image or PDF <span class="font-normal normal-case text-slate-400">(optional)</span>
                </label>
                <input type="file" name="attachment" accept="image/jpeg,image/png,image/webp,image/gif,application/pdf"
                    class="block w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 p-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-brand file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-brand-dark">
                <p class="mt-1.5 text-xs text-slate-400">JPG, PNG, WEBP, GIF or PDF, up to 10 MB. PDFs open in a viewer with a download button.</p>
                @error('attachment') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
            </div>

            <input type="hidden" name="type" value="v">
            <div class="flex items-center gap-2.5 rounded-xl bg-[#F5F8FD] px-4 py-3 text-xs font-medium text-slate-600 ring-1 ring-brand/10">
                <i class="fas fa-circle-info text-brand"></i>
                <span>This notice will be shown in the homepage <strong>Notices</strong> list and on the Notices page.</span>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:bg-yellow-400 hover:text-brand">
                    <i class="fas fa-check text-xs"></i> Save Notice
                </button>
                <a href="{{ route('admin.notice.index') }}"
                    class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-200">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
