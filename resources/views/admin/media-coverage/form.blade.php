@extends('admin.include.layout')

@php
    $editing = $item->exists;
    $input = 'w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10';
    $label = 'mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600';
@endphp

@section('title', $editing ? 'Edit Media Coverage' : 'Add Media Coverage')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="flex items-center justify-between gap-4 border-b border-slate-100 bg-gradient-to-r from-brand to-brand-dark px-6 py-5 text-white">
            <div>
                <h2 class="text-lg font-extrabold">{{ $editing ? 'Edit' : 'Add' }} Media Coverage</h2>
                <p class="mt-0.5 text-xs text-blue-100/85">Newspaper clipping shown on the homepage</p>
            </div>
            <a href="{{ route('admin.media-coverage.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-yellow-400 hover:text-brand">
                <i class="fas fa-arrow-left text-[10px]"></i> Back
            </a>
        </div>

        <form action="{{ $editing ? route('admin.media-coverage.update', $item) : route('admin.media-coverage.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 p-6 sm:p-8">
            @csrf
            @if ($editing) @method('PUT') @endif

            @if ($editing)
                <div>
                    <span class="{{ $label }}">Current Clipping</span>
                    <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="max-h-72 rounded-2xl border border-slate-200 shadow-sm">
                </div>
            @endif

            <div>
                <label for="image" class="{{ $label }}">
                    {{ $editing ? 'Replace Clipping' : 'Newspaper Clipping' }}
                    @if ($editing) <span class="font-normal normal-case text-slate-400">(optional)</span> @else <span class="text-red-500">*</span> @endif
                </label>
                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" @required(! $editing)
                    class="block w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 p-2 text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-brand file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-brand-dark">
                <p class="mt-1.5 text-xs text-slate-500">JPG, PNG or WEBP, up to 10 MB. Use a clear, straight photo so the text can be read.</p>
            </div>

            <div>
                <label for="title" class="{{ $label }}">Headline <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" value="{{ old('title', $item->title) }}" placeholder="Hindi or English" maxlength="255" required class="{{ $input }}">
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="newspaper" class="{{ $label }}">Newspaper <span class="font-normal normal-case text-slate-400">(optional)</span></label>
                    <input type="text" name="newspaper" id="newspaper" value="{{ old('newspaper', $item->newspaper) }}" placeholder="e.g. Dainik Bhaskar" maxlength="255" class="{{ $input }}">
                </div>
                <div>
                    <label for="published_on" class="{{ $label }}">Published Date <span class="font-normal normal-case text-slate-400">(optional)</span></label>
                    <input type="date" name="published_on" id="published_on" value="{{ old('published_on', $item->published_on?->format('Y-m-d')) }}" class="{{ $input }}">
                </div>
            </div>

            <div>
                <label for="description" class="{{ $label }}">Short Description <span class="font-normal normal-case text-slate-400">(optional)</span></label>
                <textarea name="description" id="description" rows="3" maxlength="1000" placeholder="One line about the news" class="{{ $input }}">{{ old('description', $item->description) }}</textarea>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:bg-yellow-400 hover:text-brand">
                    <i class="fas fa-check text-xs"></i> {{ $editing ? 'Update' : 'Save' }}
                </button>
                <a href="{{ route('admin.media-coverage.index') }}"
                    class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-200">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
