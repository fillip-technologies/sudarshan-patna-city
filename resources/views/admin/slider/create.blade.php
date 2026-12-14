@extends('admin.include.layout')

@section('title', 'Upload Hero Media')

@section('content')
<div class="content-wrapper min-h-screen bg-gray-100 py-8">
    <div class="container mx-auto px-4 max-w-2xl">
        <h2 class="text-2xl font-semibold mb-6">Upload Hero Video or Slider Image</h2>

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.slider.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md space-y-6">
            @csrf

            <!-- Hero Video / Image -->
            <div>
                <label for="slider_img" class="block text-gray-700 font-medium mb-2">
                    Hero Video or Slider Image <span class="text-xs text-gray-500 font-normal">(MP4, WebM, JPG, PNG, WEBP — max 50 MB)</span>
                </label>
                <input type="file" name="slider_img" id="slider_img" accept="video/mp4,video/webm,video/ogg,video/quicktime,image/*" required
                    class="block w-full border border-gray-300 rounded-md p-2 text-gray-700 focus:ring-2 focus:ring-pink-300 focus:outline-none">
            </div>

            <!-- Title (optional) -->
            <div>
                <label for="title" class="block text-gray-700 font-medium mb-2">Title <span class="text-xs text-gray-500 font-normal">(optional)</span></label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" placeholder="e.g. Campus Hero Video"
                    class="block w-full border border-gray-300 rounded-md p-2 text-gray-700 focus:ring-2 focus:ring-pink-300 focus:outline-none">
            </div>

            <!-- Description (optional) -->
            <div>
                <label for="description" class="block text-gray-700 font-medium mb-2">Description <span class="text-xs text-gray-500 font-normal">(optional)</span></label>
                <textarea name="description" id="description" rows="3" placeholder="Optional note or subtitle"
                    class="block w-full border border-gray-300 rounded-md p-2 text-gray-700 focus:ring-2 focus:ring-pink-300 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <!-- Buttons -->
            <div class="flex space-x-4">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 transition">Upload</button>
                <a href="{{ route('admin.slider.index') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-400 transition">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
