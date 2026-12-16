@extends('admin.include.layout')

@php $editing = $opening->exists; @endphp

@section('title', $editing ? 'Edit Career Opening' : 'Add Career Opening')

@section('content')
<div class="mx-auto max-w-3xl">
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="flex items-center justify-between gap-4 border-b border-slate-100 bg-gradient-to-r from-brand to-brand-dark px-6 py-5 text-white">
            <div>
                <h2 class="text-lg font-extrabold">{{ $editing ? 'Edit Career Opening' : 'Add Career Opening' }}</h2>
                <p class="mt-0.5 text-xs text-blue-100/85">Configure post title, eligibility points, icon, and visibility</p>
            </div>
            <a href="{{ route('admin.career-openings.index') }}"
                class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-4 py-2 text-xs font-bold text-white ring-1 ring-white/20 transition hover:bg-yellow-400 hover:text-brand">
                <i class="fas fa-arrow-left text-[10px]"></i> Back
            </a>
        </div>

        <form action="{{ $editing ? route('admin.career-openings.update', $opening) : route('admin.career-openings.store') }}" method="POST"
            class="space-y-5 p-6 sm:p-8">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">Post <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $opening->title) }}" required maxlength="255" placeholder="e.g. TGT"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">
                @error('title') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Full Name of the Post <span class="font-normal normal-case text-slate-400">(optional)</span>
                </label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $opening->subtitle) }}" maxlength="255" placeholder="e.g. Trained Graduate Teacher"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">
                @error('subtitle') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                    Eligibility <span class="font-normal normal-case text-slate-400">(one point per line)</span>
                </label>
                <textarea name="eligibility" rows="5"
                    class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-3 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10"
                    placeholder="Minimum Graduate with B.Ed.&#10;Minimum 2 years of teaching experience">{{ old('eligibility', $opening->eligibility) }}</textarea>
                @error('eligibility') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">Icon</label>
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand text-yellow-400 shadow-sm">
                            <i id="iconPreview" class="fas {{ old('icon', $opening->icon ?: 'fa-chalkboard-user') }}"></i>
                        </span>
                        <select name="icon" onchange="document.getElementById('iconPreview').className = 'fas ' + this.value"
                            class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">
                            @foreach (\App\Models\CareerOpening::ICONS as $cls => $label)
                                <option value="{{ $cls }}" @selected(old('icon', $opening->icon ?: 'fa-chalkboard-user') === $cls)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Order <span class="font-normal normal-case text-slate-400">(smaller shows first)</span>
                    </label>
                    <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $opening->sort_order ?? 0) }}"
                        class="w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 px-4 py-2.5 text-sm font-medium text-slate-800 transition focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">
                </div>
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2.5 rounded-xl bg-[#F5F8FD] px-4 py-3 text-sm font-semibold text-slate-700 ring-1 ring-brand/10">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $opening->is_active)) class="h-4 w-4 rounded border-slate-300 text-brand focus:ring-brand">
                <span>Show on the Careers page</span>
            </label>

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-brand px-6 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:bg-yellow-400 hover:text-brand">
                    <i class="fas fa-check text-xs"></i> Save Opening
                </button>
                <a href="{{ route('admin.career-openings.index') }}"
                    class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-bold text-slate-600 transition hover:bg-slate-200">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
