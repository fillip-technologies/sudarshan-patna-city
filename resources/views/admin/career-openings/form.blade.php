@extends('admin.include.layout')

@php $editing = $opening->exists; @endphp

@section('title', $editing ? 'Edit Career Opening' : 'Add Career Opening')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h2 class="text-2xl font-semibold mb-6">{{ $editing ? 'Edit Career Opening' : 'Add Career Opening' }}</h2>

    <form action="{{ $editing ? route('admin.career-openings.update', $opening) : route('admin.career-openings.store') }}" method="POST"
        class="bg-white p-6 rounded-lg shadow-md space-y-5">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div>
            <label class="block mb-1 font-medium">Post *</label>
            <input type="text" name="title" value="{{ old('title', $opening->title) }}" required maxlength="255" placeholder="e.g. TGT" class="w-full border rounded p-2">
            @error('title') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block mb-1 font-medium">Full name of the post <span class="font-normal text-gray-500">(optional)</span></label>
            <input type="text" name="subtitle" value="{{ old('subtitle', $opening->subtitle) }}" maxlength="255" placeholder="e.g. Trained Graduate Teacher" class="w-full border rounded p-2">
            @error('subtitle') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block mb-1 font-medium">Eligibility <span class="font-normal text-gray-500">(one point per line)</span></label>
            <textarea name="eligibility" rows="5" class="w-full border rounded p-2"
                placeholder="Minimum Graduate with B.Ed.&#10;Minimum 2 years of teaching experience">{{ old('eligibility', $opening->eligibility) }}</textarea>
            @error('eligibility') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="block mb-1 font-medium">Icon</label>
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand text-yellow-400"><i id="iconPreview" class="fas {{ old('icon', $opening->icon ?: 'fa-chalkboard-user') }}"></i></span>
                    <select name="icon" class="w-full border rounded p-2" onchange="document.getElementById('iconPreview').className = 'fas ' + this.value">
                        @foreach (\App\Models\CareerOpening::ICONS as $cls => $label)
                            <option value="{{ $cls }}" @selected(old('icon', $opening->icon ?: 'fa-chalkboard-user') === $cls)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block mb-1 font-medium">Order <span class="font-normal text-gray-500">(smaller shows first)</span></label>
                <input type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $opening->sort_order ?? 0) }}" class="w-full border rounded p-2">
            </div>
        </div>

        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $opening->is_active)) class="h-4 w-4">
            <span>Show on the Careers page</span>
        </label>

        <div>
            <button class="px-4 py-2 bg-brand text-white rounded hover:bg-brand/90">Save</button>
            <a href="{{ route('admin.career-openings.index') }}" class="ml-2 px-4 py-2 bg-gray-300 rounded">Cancel</a>
        </div>
    </form>
</div>
@endsection
