@extends('admin.include.layout')

@section('title', 'Manage Notices')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-800">All Notices</h2>
            <p class="mt-1 text-sm text-slate-500">Announcements displayed in the homepage Notice Board and Notices page.</p>
        </div>
        <a href="{{ route('admin.notice.create') }}"
            class="inline-flex items-center gap-2 rounded-xl bg-brand px-5 py-2.5 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
            <i class="fas fa-plus text-xs"></i>
            <span>Add Notice</span>
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-[#F5F8FD] text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5">ID</th>
                        <th class="px-5 py-3.5">Notice</th>
                        <th class="px-5 py-3.5">Attachment</th>
                        <th class="px-5 py-3.5">Shows In</th>
                        <th class="px-5 py-3.5">Date</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($notices as $notice)
                        <tr class="transition hover:bg-[#F5F8FD]/60">
                            <td class="px-5 py-4 font-mono text-xs font-bold text-slate-400">#{{ $notice->id }}</td>
                            <td class="px-5 py-4 font-medium text-slate-800">
                                {{ Str::limit(trim(html_entity_decode(strip_tags(str_replace('<', ' <', $notice->notice)))), 70) }}
                            </td>
                            <td class="px-5 py-4 text-brand">
                                @if ($notice->link)
                                    @php
                                        $up = str_starts_with($notice->link, 'uploads/notices/');
                                        $icon = preg_match('/\.pdf$/i', $notice->link) ? 'fa-file-pdf text-red-500' : (preg_match('/\.(jpe?g|png|webp|gif)$/i', $notice->link) ? 'fa-file-image text-emerald-600' : 'fa-link');
                                    @endphp
                                    <a href="{{ $up ? asset($notice->link) : $notice->link }}" target="_blank"
                                        class="inline-flex max-w-[14rem] items-center gap-1.5 rounded-full bg-brand/5 px-3 py-1 text-xs font-semibold text-brand hover:bg-brand hover:text-white">
                                        <i class="fas {{ $icon }}"></i>
                                        <span class="truncate">{{ $up ? basename($notice->link) : $notice->link }}</span>
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if ($notice->type === 'v')
                                    <span class="inline-flex rounded-full bg-brand/10 px-3 py-1 text-[11px] font-bold text-brand">Notices section</span>
                                @else
                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-600">News ticker</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-400">
                                {{ $notice->created_at ? \Illuminate\Support\Carbon::parse($notice->created_at)->format('d M Y') : '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.notice.edit', $notice) }}"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700 ring-1 ring-amber-200 transition hover:bg-yellow-400 hover:text-brand">
                                        <i class="fas fa-pen text-[10px]"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.notice.destroy', $notice) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Delete this notice?')"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 ring-1 ring-red-200 transition hover:bg-red-600 hover:text-white">
                                            <i class="fas fa-trash text-[10px]"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-slate-400">No notices found. Click <strong>Add Notice</strong> to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $notices->links() }}
    </div>
</div>
@endsection
