@extends('admin.include.layout')

@section('title', 'Notices')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">All Notices</h2>
        <a href="{{ route('admin.notice.create') }}" 
           class="px-4 py-2 bg-brand text-white rounded-md hover:bg-brand/90">
            + Add Notice
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Notice</th>
                    <th class="px-4 py-2">Link</th>
                    <th class="px-4 py-2">Shows in</th>
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notices as $notice)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $notice->id }}</td>
                    <td class="px-4 py-2">{{ Str::limit(trim(html_entity_decode(strip_tags(str_replace('<', ' <', $notice->notice)))), 60) }}</td>
                    <td class="px-4 py-2 text-brand">
                        @if ($notice->link)
                            @php
                                $up = str_starts_with($notice->link, 'uploads/notices/');
                                $icon = preg_match('/\.pdf$/i', $notice->link) ? 'fa-file-pdf' : (preg_match('/\.(jpe?g|png|webp|gif)$/i', $notice->link) ? 'fa-file-image' : 'fa-link');
                            @endphp
                            <a href="{{ $up ? asset($notice->link) : $notice->link }}" target="_blank" class="inline-flex max-w-[16rem] items-center gap-1">
                                <i class="fas {{ $icon }}"></i><span class="truncate">{{ $up ? basename($notice->link) : $notice->link }}</span>
                            </a>
                        @endif
                    </td>
                    <td class="px-4 py-2">
                        @if ($notice->type === 'v')
                            <span class="rounded bg-brand/10 px-2 py-0.5 text-xs font-semibold text-brand">Notices section</span>
                        @else
                            <span class="rounded bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-600">News ticker</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap text-gray-500">{{ $notice->created_at ? \Illuminate\Support\Carbon::parse($notice->created_at)->format('d M Y') : '-' }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('admin.notice.edit', $notice) }}" 
                           class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a>
                        <form action="{{ route('admin.notice.destroy', $notice) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete this notice?')" 
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-gray-500">No notices found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $notices->links() }}
    </div>
</div>
@endsection
