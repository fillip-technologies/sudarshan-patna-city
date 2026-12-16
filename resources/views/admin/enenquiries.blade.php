@extends('admin.include.layout')

@section('title', 'Enquiries')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800">Enquiries List</h1>
            <p class="mt-1 text-sm text-slate-500">
                {{ $enquiries->count() }} {{ Str::plural('enquiry', $enquiries->count()) }} received from the website
            </p>
        </div>

        <button type="button" onclick="exportToExcel()" @disabled($enquiries->isEmpty())
            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50">
            <i class="fas fa-file-excel text-xs"></i>
            <span>Export to Excel</span>
        </button>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
        <div class="overflow-x-auto">
            <table id="enquiryTable" class="min-w-full text-sm">
                <thead class="bg-[#F5F8FD] text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-4 py-3.5">#</th>
                        <th class="px-4 py-3.5">Student Name</th>
                        <th class="px-4 py-3.5">Mobile</th>
                        <th class="px-4 py-3.5">Father's Name</th>
                        <th class="px-4 py-3.5">Mother's Name</th>
                        <th class="px-4 py-3.5">Class</th>
                        <th class="px-4 py-3.5">Location</th>
                        <th class="px-4 py-3.5">Message</th>
                        <th class="px-4 py-3.5">Submitted At</th>
                        <th class="px-4 py-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($enquiries as $index => $enquiry)
                        <tr class="align-top transition hover:bg-[#F5F8FD]/60">
                            <td class="px-4 py-3.5 font-mono text-xs font-bold text-slate-400">{{ $index + 1 }}</td>
                            <td class="px-4 py-3.5 font-semibold text-slate-800">{{ $enquiry->student_name }}</td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <a href="tel:{{ $enquiry->mobile_number }}" class="font-semibold text-brand hover:underline">
                                    {{ $enquiry->mobile_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5 text-slate-700">{{ $enquiry->father_name }}</td>
                            <td class="px-4 py-3.5 text-slate-700">{{ $enquiry->mother_name }}</td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex rounded-full bg-brand/10 px-2.5 py-0.5 text-xs font-bold text-brand">
                                    {{ $enquiry->class }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-600">{{ $enquiry->current_location }}</td>
                            <td class="max-w-xs px-4 py-3.5 text-slate-600">{{ $enquiry->message ?: '—' }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-xs text-slate-400">{{ $enquiry->created_at->format('d M, Y H:i') }}</td>
                            <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                <form action="{{ route('enquiry.delete', $enquiry->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Are you sure want to delete this enquiry?')"
                                        class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 ring-1 ring-red-200 transition hover:bg-red-600 hover:text-white">
                                        <i class="fas fa-trash text-[10px]"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-10 text-center text-sm text-slate-400">No enquiries found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- JS for Excel Export --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
function exportToExcel() {
    var table = document.getElementById("enquiryTable");
    var wb = XLSX.utils.table_to_book(table, { sheet: "Enquiries" });
    XLSX.writeFile(wb, "enquiries_data.xlsx");
}
</script>
@endsection
