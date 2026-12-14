@extends('admin.include.layout')

@section('title', 'Career Openings')

@section('content')
<div class="max-w-7xl mx-auto p-6">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-2">
        <h2 class="text-2xl font-bold">Career Openings</h2>
        <a href="{{ route('admin.career-openings.create') }}" class="px-4 py-2 bg-brand text-white rounded-md hover:bg-brand/90">
            + Add Opening
        </a>
    </div>
    <p class="mb-6 text-sm text-gray-500">
        Each opening shows as a job card on the <a href="{{ url('/careers') }}" target="_blank" class="text-brand underline">Careers page</a>,
        with "Apply by Email" and "Apply Online" buttons. Online applications appear in <a href="{{ url('career/list') }}" class="text-brand underline">Careers</a>.
    </p>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-gray-700 text-left">
                <tr>
                    <th class="px-4 py-2">Order</th>
                    <th class="px-4 py-2">Post</th>
                    <th class="px-4 py-2">Eligibility</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($openings as $o)
                    <tr class="border-b align-top hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $o->sort_order }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand text-yellow-400"><i class="fas {{ $o->icon }}"></i></span>
                                <div>
                                    <p class="font-semibold text-brand">{{ $o->title }}</p>
                                    <p class="text-gray-500">{{ $o->subtitle }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <ul class="list-disc pl-4 text-gray-600">
                                @foreach ($o->points() as $p)
                                    <li>{{ $p }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-4 py-3">
                            @if ($o->is_active)
                                <span class="rounded bg-green-100 px-2 py-0.5 text-xs font-semibold text-green-700">Shown</span>
                            @else
                                <span class="rounded bg-gray-100 px-2 py-0.5 text-xs font-semibold text-gray-600">Hidden</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.career-openings.edit', $o) }}" class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Edit</a>
                            <form action="{{ route('admin.career-openings.destroy', $o) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Delete this career opening?')" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">No career openings yet. Click "+ Add Opening" to add one.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
