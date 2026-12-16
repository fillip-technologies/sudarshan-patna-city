@extends('admin.include.layout')

@section('title', 'Job Applications')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800">Job Applications</h1>
            <p class="mt-1 text-sm text-slate-500">
                {{ $careers->count() }} {{ Str::plural('application', $careers->count()) }} submitted through the Careers page
            </p>
        </div>
        <a href="{{ route('admin.career-openings.index') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-bold text-brand shadow-sm ring-1 ring-brand/15 transition hover:bg-brand hover:text-white">
            <i class="fas fa-user-tie"></i> Manage Career Openings
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-[#F5F8FD] text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">#</th>
                        <th class="px-5 py-3.5">Applicant</th>
                        <th class="px-5 py-3.5">Email</th>
                        <th class="px-5 py-3.5">Phone</th>
                        <th class="px-5 py-3.5">Cover Note</th>
                        <th class="px-5 py-3.5 text-right">Resume</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($careers as $index => $enquiry)
                        <tr class="align-top transition hover:bg-[#F5F8FD]/60">
                            <td class="px-5 py-4 font-mono text-xs font-bold text-slate-400">{{ $index + 1 }}</td>
                            <td class="px-5 py-4 font-bold text-slate-800">{{ $enquiry->name }}</td>
                            <td class="px-5 py-4">
                                <a href="mailto:{{ $enquiry->email }}" class="font-medium text-brand hover:underline">{{ $enquiry->email }}</a>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4">
                                <a href="tel:{{ $enquiry->phone }}" class="font-medium text-brand hover:underline">{{ $enquiry->phone }}</a>
                            </td>
                            <td class="max-w-md px-5 py-4 text-slate-600">{{ $enquiry->cover ?: '—' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                @if ($enquiry->resume)
                                    <a href="{{ asset($enquiry->resume) }}" target="_blank"
                                        class="inline-flex items-center gap-1.5 rounded-full bg-brand/10 px-3.5 py-1.5 text-xs font-bold text-brand transition hover:bg-brand hover:text-white">
                                        <i class="fas fa-file-arrow-down text-[11px]"></i> View Resume
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-400">No job applications found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
