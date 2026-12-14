@extends('admin.include.layout')

@section('title', 'Edit Notice')

@section('content')
<div class="max-w-3xl mx-auto p-6">
    <h2 class="text-xl font-bold mb-4">Edit Notice</h2>

    <form action="{{ route('admin.notice.update', $notice) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')

        <div>
            <label class="block mb-1 font-medium">Notice</label>
            {{-- Plain text box (no editor toolbar). Older formatted notices open as plain text; saving removes their formatting. --}}
            <textarea name="notice" id="notice" rows="6" class="w-full border rounded p-2 focus:outline-none focus:ring-2 focus:ring-brand/30">{{ old('notice', $notice->plainText()) }}</textarea>
            <p class="mt-1 text-xs text-gray-500">Plain text. Press Enter for a new line.</p>
            @error('notice') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        @php
            $isFile = $notice->link && str_starts_with($notice->link, 'uploads/notices/');
            $isPdf = $isFile && preg_match('/\.pdf$/i', $notice->link);
        @endphp

        <div>
            <label class="block mb-1 font-medium">Attach an image or PDF <span class="font-normal text-gray-500">(optional)</span></label>

            @if ($isFile)
                <div class="mb-2 flex items-center gap-3 rounded border bg-gray-50 p-2">
                    @if ($isPdf)
                        <span class="flex h-14 w-14 items-center justify-center rounded bg-red-50 text-2xl text-red-600"><i class="fas fa-file-pdf"></i></span>
                    @else
                        <img src="{{ asset($notice->link) }}" alt="" class="h-14 w-14 rounded object-cover">
                    @endif
                    <div class="min-w-0 flex-1 text-sm">
                        <p class="font-medium">Current file</p>
                        <a href="{{ asset($notice->link) }}" target="_blank" class="block truncate text-brand underline">{{ basename($notice->link) }}</a>
                    </div>
                    <label class="flex items-center gap-1 text-sm text-red-600">
                        <input type="checkbox" name="remove_attachment" value="1"> Remove
                    </label>
                </div>
            @endif

            <input type="file" name="attachment" accept="image/jpeg,image/png,image/webp,image/gif,application/pdf"
                class="block w-full rounded border p-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand file:px-3 file:py-1.5 file:text-white">
            <p class="mt-1 text-xs text-gray-500">JPG, PNG, WEBP, GIF or PDF, up to 10 MB.{{ $isFile ? ' Choosing a new file replaces the current one.' : '' }}</p>
            @error('attachment') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        {{-- "Or a web link" field removed on request (2026-12-11). Notices take an image or PDF only. --}}

        <div>
            {{-- Every notice added here goes to the homepage "Notices" list and the Notices pages (type v). --}}
            <input type="hidden" name="type" value="v">
            <p class="text-sm text-gray-500"><i class="fas fa-circle-info mr-1 text-brand"></i>This notice will be shown in the homepage <strong>Notices</strong> list and on the Notices page.</p>
        </div>

        <button class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">Update</button>
        <a href="{{ route('admin.notice.index') }}" class="ml-2 px-4 py-2 bg-gray-300 rounded">Cancel</a>
    </form>
</div>

@endsection
