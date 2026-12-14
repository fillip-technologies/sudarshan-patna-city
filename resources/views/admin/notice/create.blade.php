@extends('admin.include.layout')

@section('title', 'Create Notice')

@section('content')
<div class="content-wrapper min-h-screen bg-gray-100 py-8">
    <div class="container mx-auto px-4">
        <h2 class="text-2xl font-semibold mb-6">Add New Notice</h2>

        <form action="{{ route('admin.notice.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md space-y-6">
            @csrf
            <div>
                <label class="block mb-1 font-medium">Notice</label>
                {{-- Plain text box (no editor toolbar, 2026-12-11) --}}
                <textarea name="notice" id="notice" rows="6" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-brand/30">{{ old('notice') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Plain text. Press Enter for a new line.</p>
                @error('notice') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Attach an image or PDF <span class="font-normal text-gray-500">(optional)</span></label>
                <input type="file" name="attachment" accept="image/jpeg,image/png,image/webp,image/gif,application/pdf"
                    class="block w-full rounded border p-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-white">
                <p class="mt-1 text-xs text-gray-500">JPG, PNG, WEBP, GIF or PDF, up to 10 MB. An image is shown on the notice page; a PDF opens in a viewer with a download button.</p>
                @error('attachment') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            </div>

            {{-- "Or a web link" field removed on request (2026-12-11). Notices take an image or PDF only. --}}

            <div>
                {{-- Every notice added here goes to the homepage "Notices" list and the Notices pages (type v). --}}
                <input type="hidden" name="type" value="v">
                <p class="text-sm text-gray-500"><i class="fas fa-circle-info mr-1 text-brand"></i>This notice will be shown in the homepage <strong>Notices</strong> list and on the Notices page.</p>
            </div>

            <button class="px-4 py-2 bg-brand text-white rounded hover:bg-brand/90">Save</button>
            <a href="{{ route('admin.notice.index') }}" class="ml-2 px-4 py-2 bg-gray-300 rounded">Cancel</a>
        </form>
    </div>   
</div>

@endsection
