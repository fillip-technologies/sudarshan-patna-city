@extends('admin.include.layout')

@section('title', 'Career Openings')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-800">Career Openings</h2>
            <p class="mt-1 text-sm text-slate-500">
                Shown on the <a href="{{ url('/careers') }}" target="_blank" class="font-semibold text-brand hover:underline">Careers page</a>.
                Online applications appear in <a href="{{ url('career/list') }}" class="font-semibold text-brand hover:underline">Job Applications</a>.
            </p>
        </div>
        <a href="{{ route('admin.career-openings.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
            <i class="fas fa-plus text-xs"></i>
            <span>Add Opening</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-[#F5F8FD] text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">Order</th>
                        <th class="px-5 py-3.5">Post</th>
                        <th class="px-5 py-3.5">Eligibility</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($openings as $o)
                        <tr class="align-top transition hover:bg-[#F5F8FD]/60">
                            <td class="px-5 py-4 font-mono text-xs font-bold text-slate-400">{{ $o->sort_order }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand text-yellow-400 shadow-sm">
                                        <i class="fas {{ $o->icon }}"></i>
                                    </span>
                                    <div>
                                        <p class="font-bold text-brand">{{ $o->title }}</p>
                                        <p class="text-xs text-slate-500">{{ $o->subtitle }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <ul class="list-disc space-y-1 pl-4 text-xs text-slate-600">
                                    @foreach ($o->points() as $p)
                                        <li>{{ $p }}</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="px-5 py-4">
                                @if ($o->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700 ring-1 ring-emerald-200">Shown</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-500">Hidden</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.career-openings.edit', $o) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700 ring-1 ring-amber-200 transition hover:bg-yellow-400 hover:text-brand">
                                        <i class="fas fa-pen text-[10px]"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.career-openings.destroy', $o) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Delete this career opening?')"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 ring-1 ring-red-200 transition hover:bg-red-600 hover:text-white">
                                            <i class="fas fa-trash text-[10px]"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-400">
                                No career openings yet. Click <strong>Add Opening</strong> to add one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
