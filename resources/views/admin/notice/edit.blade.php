@extends('admin.include.layout')

@section('title', 'Edit Notice')

@section('content')
@php
    $isFile = $notice->link && str_starts_with($notice->link, 'uploads/notices/');
    $isPdf = $isFile && preg_match('/\.pdf$/i', $notice->link);
@endphp
<div class="mx-auto max-w-3xl">
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="flex items-center justify-between gap-4 border-b border-slate-100 bg-gradient-to-r from-brand to-brand-dark px-6 py-5 text-white">
            <div>
                <h2 class="text-lg font-extrabold">Edit Notice</h2>
                <p class="mt-0.5 text-xs text-blue-100/85">Update notice text or replace its attachment</p>
            </div>
            <a href="{{ route('admin.notice.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-yellow-400 hover:text-brand">
                <i class="fas fa-arrow-left text-[10px]"></i> Back
            </a>
        </div>

        <form action="{{ route('admin.notice.update', $notice) }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-6 sm:p-8">
            @csrf @method('PUT')

            <div>
                <label for="notice" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Notice Text <span class="text-red-500">*</span>
                </label>
                <textarea name="notice" id="notice" rows="6"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-3 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">{{ old('notice', $notice->plainText()) }}</textarea>
                <p class="mt-1.5 text-xs text-slate-400">Plain text. Press Enter for a new line.</p>
                @error('notice') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Attach Image or PDF <span class="font-normal normal-case text-slate-400">(optional)</span>
                </label>

                @if ($isFile)
                    <div class="mb-3 flex items-center gap-3 rounded-xl border border-slate-200 bg-[#F5F8FD] p-3">
                        @if ($isPdf)
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-red-50 text-xl text-red-600 ring-1 ring-red-200">
                                <i class="fas fa-file-pdf"></i>
                            </span>
                        @else
                            <img src="{{ asset($notice->link) }}" alt="" class="h-12 w-12 shrink-0 rounded-xl object-cover ring-1 ring-slate-200">
                        @endif
                        <div class="min-w-0 flex-1 text-sm">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Current file</p>
                            <a href="{{ asset($notice->link) }}" target="_blank" class="block truncate font-semibold text-brand hover:underline">
                                {{ basename($notice->link) }}
                            </a>
                        </div>
                        <label class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 ring-1 ring-red-200">
                            <input type="checkbox" name="remove_attachment" value="1" class="rounded text-red-600"> Remove
                        </label>
                    </div>
                @endif

                <input type="file" name="attachment" accept="image/jpeg,image/png,image/webp,image/gif,application/pdf"
                    class="block w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 p-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-brand file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-brand-dark">
                <p class="mt-1.5 text-xs text-slate-400">JPG, PNG, WEBP, GIF or PDF, up to 10 MB.{{ $isFile ? ' Choosing a new file replaces the current one.' : '' }}</p>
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
                    <i class="fas fa-save text-xs"></i> Update Notice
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
