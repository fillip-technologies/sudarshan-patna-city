@extends('admin.include.layout')

@section('title', 'Feedback')

{{--
    Admin > Feedback. Responsive: cards on phones/tablets, a compact table on wide screens (xl).
    A hidden full table (#feedbackExport) keeps every field for "Export Data to Excel".
--}}
@section('content')
@php
    $ratingColor = [
        'Excellent' => 'bg-emerald-500',
        'Very Good' => 'bg-teal-400',
        'Good'      => 'bg-brand',
        'Average'   => 'bg-yellow-400 text-brand',
        'Poor'      => 'bg-red-500',
    ];
    $texts = fn ($f) => array_filter([
        'Suggestions for Improvement' => $f->suggestions,
        'Additional Comments or Questions' => $f->comments,
        'Message' => $f->message,
    ]);
@endphp

<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800">Feedback</h1>
            <p class="mt-1 text-sm text-slate-500">{{ $feedbacks->count() }} {{ Str::plural('entry', $feedbacks->count()) }}, newest first</p>
        </div>
        <button type="button" onclick="exportToExcel()" @disabled($feedbacks->isEmpty())
            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50">
            <i class="fas fa-file-excel text-xs"></i> Export to Excel
        </button>
    </div>

    @if ($feedbacks->isEmpty())
        <div class="rounded-2xl bg-white p-12 text-center shadow-sm ring-1 ring-brand/10">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand/10 text-xl text-brand">
                <i class="fas fa-comment-dots"></i>
            </span>
            <p class="mt-4 text-sm font-semibold text-slate-700">No feedback yet</p>
        </div>
    @else

        {{-- Phones / tablets: cards --}}
        <div class="grid gap-4 md:grid-cols-2 xl:hidden">
            @foreach ($feedbacks as $f)
                <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-brand/10">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-bold text-slate-800">{{ $f->name }}</p>
                            <p class="text-xs text-slate-400">{{ $f->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-3 py-1 text-[11px] font-bold text-white {{ $ratingColor[$f->satisfaction] ?? 'bg-slate-400' }}">{{ $f->satisfaction }}</span>
                    </div>

                    <div class="mt-3 space-y-1 text-xs">
                        <a href="mailto:{{ $f->email }}" class="flex items-center gap-2 break-all font-medium text-brand hover:underline"><i class="fas fa-envelope w-4 text-slate-400"></i>{{ $f->email }}</a>
                        <a href="tel:{{ $f->phone }}" class="flex items-center gap-2 font-medium text-brand hover:underline"><i class="fas fa-phone w-4 text-slate-400"></i>{{ $f->phone }}</a>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-1.5 text-[11px] font-semibold">
                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-slate-700">{{ $f->you_are }}</span>
                        <span class="rounded-full bg-brand/10 px-2.5 py-0.5 text-brand">{{ $f->feedback_type }}</span>
                        <span class="rounded-full bg-yellow-100 px-2.5 py-0.5 text-yellow-800">{{ $f->area }}</span>
                        <span class="rounded-full px-2.5 py-0.5 {{ $f->consent_follow_up ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">Follow-up: {{ $f->consent_follow_up ? 'Yes' : 'No' }}</span>
                    </div>

                    @foreach ($texts($f) as $label => $text)
                        <div class="mt-3 rounded-xl bg-[#F5F8FD] p-3">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $label }}</p>
                            <p class="mt-1 whitespace-pre-line break-words text-xs leading-relaxed text-slate-700">{{ $text }}</p>
                        </div>
                    @endforeach

                    <form action="{{ route('admin.feedback.destroy', $f->id) }}" method="POST" class="mt-4 border-t border-slate-100 pt-3 text-right">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure want to delete this feedback?')"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 ring-1 ring-red-200 transition hover:bg-red-600 hover:text-white">
                            <i class="fas fa-trash text-[10px]"></i> Delete
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        {{-- Wide screens: compact table --}}
        <div class="hidden overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10 xl:block">
            <table class="w-full table-fixed text-sm">
                <thead class="bg-[#F5F8FD] text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="w-12 px-5 py-3.5">#</th>
                        <th class="w-56 px-5 py-3.5">From</th>
                        <th class="w-52 px-5 py-3.5">Details</th>
                        <th class="px-5 py-3.5">Feedback</th>
                        <th class="w-28 px-5 py-3.5">Date</th>
                        <th class="w-20 px-5 py-3.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($feedbacks as $i => $f)
                        <tr class="align-top transition hover:bg-[#F5F8FD]/60">
                            <td class="px-5 py-4 font-mono text-xs font-bold text-slate-400">{{ $i + 1 }}</td>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-800">{{ $f->name }}</p>
                                <a href="mailto:{{ $f->email }}" class="mt-0.5 block break-all text-xs font-medium text-brand hover:underline">{{ $f->email }}</a>
                                <a href="tel:{{ $f->phone }}" class="block text-xs font-medium text-brand hover:underline">{{ $f->phone }}</a>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold text-white {{ $ratingColor[$f->satisfaction] ?? 'bg-slate-400' }}">{{ $f->satisfaction }}</span>
                                <p class="mt-1.5 text-xs font-medium text-slate-600">{{ $f->you_are }} &middot; {{ $f->feedback_type }}</p>
                                <p class="text-xs text-slate-500">{{ $f->area }}</p>
                                <p class="mt-0.5 text-xs {{ $f->consent_follow_up ? 'font-semibold text-emerald-600' : 'text-slate-400' }}">Follow-up: {{ $f->consent_follow_up ? 'Yes' : 'No' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                @forelse ($texts($f) as $label => $text)
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 {{ $loop->first ? '' : 'mt-2.5' }}">{{ $label }}</p>
                                    <p class="mt-0.5 whitespace-pre-line break-words text-sm text-slate-700">{{ $text }}</p>
                                @empty
                                    <span class="text-slate-400">—</span>
                                @endforelse
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-400">{{ $f->created_at->format('d M Y') }}<br>{{ $f->created_at->format('H:i') }}</td>
                            <td class="px-5 py-4 text-right">
                                <form action="{{ route('admin.feedback.destroy', $f->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure want to delete this feedback?')" title="Delete"
                                        class="inline-flex items-center justify-center rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 ring-1 ring-red-200 transition hover:bg-red-600 hover:text-white">
                                        <i class="fas fa-trash text-[10px]"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Hidden: every field, one column each, for the Excel export --}}
        <table id="feedbackExport" class="hidden">
            <thead><tr>
                <th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>You Are</th><th>Feedback Type</th><th>Satisfaction</th><th>Area</th>
                <th>Suggestions</th><th>Follow-Up</th><th>Comments / Questions</th><th>Message</th><th>Submitted At</th>
            </tr></thead>
            <tbody>
                @foreach ($feedbacks as $i => $f)
                    <tr>
                        <td>{{ $i + 1 }}</td><td>{{ $f->name }}</td><td>{{ $f->email }}</td><td>{{ $f->phone }}</td><td>{{ $f->you_are }}</td>
                        <td>{{ $f->feedback_type }}</td><td>{{ $f->satisfaction }}</td><td>{{ $f->area }}</td><td>{{ $f->suggestions }}</td>
                        <td>{{ $f->consent_follow_up ? 'Yes' : 'No' }}</td><td>{{ $f->comments }}</td><td>{{ $f->message }}</td>
                        <td>{{ $f->created_at->format('d M, Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
function exportToExcel() {
    var wb = XLSX.utils.table_to_book(document.getElementById("feedbackExport"), { sheet: "Feedback", display: false });
    XLSX.writeFile(wb, "feedback_data.xlsx");
}
</script>
@endsection
