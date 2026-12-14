@forelse($magazines as $mag)
    <div class="magazine-card" data-year="{{ $mag->year }}">
        <div class="border overflow-hidden transition flex flex-col items-center p-4 bg-gray-100 hover:bg-gray-200">

            <!-- PDF LINK -->
            <a href="{{ asset('public/'.$mag->pdf_path) }}" target="_blank" class="w-full mb-2">

                <!-- THUMBNAIL SHOW -->
                @if(!empty($mag->thumbnail_path))
                    <img src="{{ asset('public/'.$mag->thumbnail_path) }}" class="w-full object-cover">
                @else
                    <!-- Default PDF icon -->
                    <div class="flex items-center justify-center w-full h-32 bg-gray-200 text-lg font-semibold text-gray-600">
                        PDF
                    </div>
                @endif
            </a>

            <!-- EMAIL SHOW -->
            @if(!empty($mag->email))
                <p class="text-sm text-gray-700 mt-2">
                    Contact:
                    <a href="mailto:{{ $mag->email }}" class="text-brand hover:underline">
                        {{ $mag->email }}
                    </a>
                </p>
            @endif

        </div>
    </div>
@empty
    <p class="col-span-3 text-center text-gray-500">No magazines found.</p>
@endforelse
