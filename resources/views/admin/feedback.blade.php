@extends('admin.include.layout')

@section('title', 'Feedback')

{{--
    Admin > Feedback. Responsive: cards on phones/tablets, a compact table on wide screens (xl).
    A hidden full table (#feedbackExport) keeps every field for "Export Data to Excel".
--}}
@section('content')
@php
    $ratingColor = ['Excellent' => 'bg-green-500', 'Very Good' => 'bg-emerald-400', 'Good' => 'bg-brand', 'Average' => 'bg-yellow-400', 'Poor' => 'bg-red-500'];
    $texts = fn ($f) => array_filter([
        'Suggestions for Improvement' => $f->suggestions,
        'Additional Comments or Questions' => $f->comments,
        'Message' => $f->message,
    ]);
@endphp

<div class="mx-auto max-w-7xl">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Feedback</h1>
            <p class="text-sm text-gray-500">{{ $feedbacks->count() }} {{ Str::plural('entry', $feedbacks->count()) }}, newest first</p>
        </div>
        <button type="button" onclick="exportToExcel()" @disabled($feedbacks->isEmpty())
            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50">
            <i class="fas fa-file-excel"></i> Export to Excel
        </button>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    @if ($feedbacks->isEmpty())
        <div class="rounded-xl bg-white p-10 text-center text-gray-500 shadow">
            <i class="fas fa-comment-dots text-3xl text-gray-300"></i>
            <p class="mt-3">No feedback yet.</p>
        </div>
    @else

        {{-- Phones / tablets: cards --}}
        <div class="grid gap-4 md:grid-cols-2 xl:hidden">
            @foreach ($feedbacks as $f)
                <div class="rounded-xl bg-white p-4 shadow">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-gray-800">{{ $f->name }}</p>
                            <p class="text-xs text-gray-500">{{ $f->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <span class="shrink-0 rounded px-2 py-0.5 text-xs font-semibold text-white {{ $ratingColor[$f->satisfaction] ?? 'bg-gray-400' }}">{{ $f->satisfaction }}</span>
                    </div>

                    <div class="mt-3 space-y-1 text-sm">
                        <a href="mailto:{{ $f->email }}" class="flex items-center gap-2 break-all text-brand hover:underline"><i class="fas fa-envelope w-4 text-gray-400"></i>{{ $f->email }}</a>
                        <a href="tel:{{ $f->phone }}" class="flex items-center gap-2 text-brand hover:underline"><i class="fas fa-phone w-4 text-gray-400"></i>{{ $f->phone }}</a>
                    </div>

                    <div class="mt-3 flex flex-wrap gap-1.5 text-xs">
                        <span class="rounded bg-gray-100 px-2 py-0.5 text-gray-700">{{ $f->you_are }}</span>
                        <span class="rounded bg-brand/10 px-2 py-0.5 text-brand">{{ $f->feedback_type }}</span>
                        <span class="rounded bg-yellow-100 px-2 py-0.5 text-yellow-800">{{ $f->area }}</span>
                        <span class="rounded px-2 py-0.5 {{ $f->consent_follow_up ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">Follow-up: {{ $f->consent_follow_up ? 'Yes' : 'No' }}</span>
                    </div>

                    @foreach ($texts($f) as $label => $text)
                        <div class="mt-3">
                            <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">{{ $label }}</p>
                            <p class="mt-0.5 whitespace-pre-line break-words text-sm text-gray-700">{{ $text }}</p>
                        </div>
                    @endforeach

                    <form action="{{ route('admin.feedback.destroy', $f->id) }}" method="POST" class="mt-4 border-t pt-3 text-right">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Are you sure want to delete this feedback?')"
                            class="rounded bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-700"><i class="fas fa-trash mr-1"></i>Delete</button>
                    </form>
                </div>
            @endforeach
        </div>

        {{-- Wide screens: compact table --}}
        <div class="hidden overflow-hidden rounded-xl bg-white shadow xl:block">
            <table class="w-full table-fixed text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="w-10 px-4 py-3">#</th>
                        <th class="w-56 px-4 py-3">From</th>
                        <th class="w-52 px-4 py-3">Details</th>
                        <th class="px-4 py-3">Feedback</th>
                        <th class="w-28 px-4 py-3">Date</th>
                        <th class="w-20 px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($feedbacks as $i => $f)
                        <tr class="border-t align-top hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-500">{{ $i + 1 }}</td>
                            <td class="px-4 py-3">
                                <p class="font-semibold text-gray-800">{{ $f->name }}</p>
                                <a href="mailto:{{ $f->email }}" class="block break-all text-xs text-brand hover:underline">{{ $f->email }}</a>
                                <a href="tel:{{ $f->phone }}" class="block text-xs text-brand hover:underline">{{ $f->phone }}</a>
                            </td>
                            <td class="px-4 py-3">
                                <span class="rounded px-2 py-0.5 text-xs font-semibold text-white {{ $ratingColor[$f->satisfaction] ?? 'bg-gray-400' }}">{{ $f->satisfaction }}</span>
                                <p class="mt-1.5 text-xs text-gray-600">{{ $f->you_are }} · {{ $f->feedback_type }}</p>
                                <p class="text-xs text-gray-600">{{ $f->area }}</p>
                                <p class="text-xs {{ $f->consent_follow_up ? 'text-green-600' : 'text-gray-400' }}">Follow-up: {{ $f->consent_follow_up ? 'Yes' : 'No' }}</p>
                            </td>
                            <td class="px-4 py-3">
                                @forelse ($texts($f) as $label => $text)
                                    <p class="text-xs font-semibold text-gray-500 {{ $loop->first ? '' : 'mt-2' }}">{{ $label }}</p>
                                    <p class="whitespace-pre-line break-words text-gray-700">{{ $text }}</p>
                                @empty
                                    <span class="text-gray-400">-</span>
                                @endforelse
                            </td>
                            <td class="px-4 py-3 text-xs text-gray-500">{{ $f->created_at->format('d M Y') }}<br>{{ $f->created_at->format('H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('admin.feedback.destroy', $f->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure want to delete this feedback?')" title="Delete"
                                        class="rounded bg-red-600 px-3 py-1.5 text-white hover:bg-red-700"><i class="fas fa-trash"></i></button>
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
