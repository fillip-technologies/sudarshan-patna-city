@extends('admin.include.layout')

@section('title', 'School Event')

@section('content')
<div class="content-wrapper">
    <div class="container mx-auto px-6 py-6">
        <div class="flex justify-between items-center mb-6">
            <h4 class="text-xl font-semibold text-gray-800">Manage Recent Events</h4>
            <a href="{{ route('admin.event.create') }}" 
               class="px-4 py-2 bg-brand text-white text-sm rounded-lg hover:bg-brand/90 transition">
               Upload New
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($sliders as $slider)
                <div class="bg-white rounded-xl shadow hover:shadow-lg overflow-hidden transition flex flex-col justify-between">
                    <div>
                        <img src="{{ asset($slider->slider_img) }}" 
                             alt="{{ $slider->title }}" 
                             class="w-full h-40 object-cover">

                        <div class="p-4">
                            <h6 class="font-semibold text-gray-800">{{ $slider->title }}</h6>
                            <p class="text-gray-600 text-sm mt-1">
                                {{ Str::limit($slider->description, 80) }}
                            </p>
                            <p class="mt-2 text-xs font-semibold text-brand">{{ \Carbon\Carbon::parse($slider->published_on)->format('d-m-Y') }}</p>
                        </div>
                    </div>

                    <div class="px-4 pb-4 flex justify-between items-center">
                        <a href="{{ route('admin.event.edit', $slider->id) }}" 
                           class="px-3 py-1 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600 transition">
                           Edit
                        </a>
                        <form action="{{ route('admin.event.destroy', $slider->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600 transition"
                                    onclick="return confirm('Delete this Event?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-xl bg-white p-8 text-center text-sm text-gray-500 shadow">
                    No events added yet. Click "Upload New" to add your first event.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
