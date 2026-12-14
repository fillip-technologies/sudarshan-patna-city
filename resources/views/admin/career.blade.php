@extends('admin.include.layout')

@section('title', 'Enquiries')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Careers List</h1>
    <table class="w-full bg-white shadow-md rounded border">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="px-4 py-2 border">#</th>
                <th class="px-4 py-2 border">Name</th>
                <th class="px-4 py-2 border">Email</th>
                <th class="px-4 py-2 border">Phone</th>
                <th class="px-4 py-2 border">Cover</th>
                <th class="px-4 py-2 border">Resum</th>

            </tr>
        </thead>
        <tbody>
            @forelse ($careers as $index => $enquiry)
                <tr>
                    <td class="border px-4 py-2">{{ $index + 1 }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->name }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->email }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->phone }}</td>
                    <td class="border px-4 py-2">{{ $enquiry->cover }}</td>
                    <td class="border px-4 py-2">
                       <a href="{{ asset($enquiry->resume) }}" class="text-brand">View-Resume</a>
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center px-4 py-6 text-gray-500">
                        No enquiries found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
