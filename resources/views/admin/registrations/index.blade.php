@extends('admin.include.layout')

@section('title', 'Online Registrations')

{{-- Admin > Online Registrations: entries from /online-registration (App\Models\AdmissionRegistration). --}}
@section('content')
@php use App\Models\AdmissionRegistration as Reg; @endphp

<div class="mx-auto max-w-7xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-800">Online Registrations</h1>
            <p class="mt-1 text-sm text-slate-500">
                {{ $registrations->count() }} {{ Str::plural('registration', $registrations->count()) }}{{ $status ? ' with status "' . $status . '"' : '' }}, newest first
            </p>
        </div>
        <button type="button" onclick="exportToExcel()" @disabled($registrations->isEmpty())
            class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-emerald-700 disabled:cursor-not-allowed disabled:opacity-50">
            <i class="fas fa-file-excel text-xs"></i> Export to Excel
        </button>
    </div>

    {{-- Status filter --}}
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.registrations.index') }}"
            class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold transition {{ !$status ? 'bg-brand text-white shadow-md shadow-brand/20' : 'bg-white text-slate-600 ring-1 ring-brand/10 hover:bg-brand/5 hover:text-brand' }}">
            <span>All</span>
            <span class="rounded-full px-2 py-0.5 text-[11px] {{ !$status ? 'bg-yellow-400 text-brand' : 'bg-[#F5F8FD] text-slate-500' }}">{{ $counts->sum() }}</span>
        </a>
        @foreach (Reg::STATUSES as $s)
            <a href="{{ route('admin.registrations.index', ['status' => $s]) }}"
                class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-xs font-bold transition {{ $status === $s ? 'bg-brand text-white shadow-md shadow-brand/20' : 'bg-white text-slate-600 ring-1 ring-brand/10 hover:bg-brand/5 hover:text-brand' }}">
                <span>{{ $s }}</span>
                <span class="rounded-full px-2 py-0.5 text-[11px] {{ $status === $s ? 'bg-yellow-400 text-brand' : 'bg-[#F5F8FD] text-slate-500' }}">{{ $counts[$s] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    @if ($registrations->isEmpty())
        <div class="rounded-2xl bg-white p-12 text-center shadow-sm ring-1 ring-brand/10">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand/10 text-xl text-brand">
                <i class="fas fa-user-plus"></i>
            </span>
            <p class="mt-4 text-sm font-semibold text-slate-700">No registrations yet</p>
        </div>
    @else
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[56rem] text-sm">
                    <thead class="bg-[#F5F8FD] text-left text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-5 py-3.5">Reg. No.</th>
                            <th class="px-5 py-3.5">Student</th>
                            <th class="px-5 py-3.5">Class / Session</th>
                            <th class="px-5 py-3.5">Parent</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Date</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($registrations as $r)
                            <tr class="align-middle transition hover:bg-[#F5F8FD]/60">
                                <td class="px-5 py-4 font-mono text-xs font-extrabold text-brand">{{ $r->registration_no }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if ($r->photo)
                                            <img src="{{ asset($r->photo) }}" alt="" class="h-10 w-10 rounded-full object-cover ring-2 ring-brand/15">
                                        @else
                                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand/10 text-brand"><i class="fas fa-user text-xs"></i></span>
                                        @endif
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $r->student_name }}</p>
                                            <p class="text-xs text-slate-400">{{ $r->gender }} &middot; DOB {{ $r->dob?->format('d M Y') }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="font-semibold text-slate-800">{{ $r->class }}</span><br>
                                    <span class="text-xs text-slate-400">{{ $r->session }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-800">{{ $r->father_name }}</p>
                                    <a href="tel:{{ $r->father_mobile }}" class="text-xs font-semibold text-brand hover:underline">{{ $r->father_mobile }}</a>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-[11px] font-bold {{ Reg::STATUS_COLORS[$r->status] ?? 'bg-slate-100 text-slate-600' }}">{{ $r->status }}</span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-xs text-slate-400">
                                    {{ $r->created_at->format('d M Y') }}<br>{{ $r->created_at->format('H:i') }}
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.registrations.show', $r->id) }}" title="View Details"
                                            class="inline-flex items-center gap-1.5 rounded-lg bg-brand/10 px-3 py-1.5 text-xs font-bold text-brand transition hover:bg-brand hover:text-white">
                                            <i class="fas fa-eye text-[10px]"></i> View
                                        </a>
                                        <form action="{{ route('admin.registrations.destroy', $r->id) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this registration?')" title="Delete"
                                                class="inline-flex items-center justify-center rounded-lg bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 ring-1 ring-red-200 transition hover:bg-red-600 hover:text-white">
                                                <i class="fas fa-trash text-[10px]"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Hidden: every field, for the Excel export --}}
        <table id="regExport" class="hidden">
            <thead><tr>
                <th>Reg. No.</th><th>Session</th><th>Class</th><th>Student Name</th><th>DOB</th><th>Gender</th><th>Blood Group</th><th>Aadhaar</th>
                <th>Previous School</th><th>Last Class</th><th>Father</th><th>Father Occupation</th><th>Father Mobile</th>
                <th>Mother</th><th>Mother Occupation</th><th>Mother Mobile</th><th>Email</th><th>Address</th><th>City</th><th>PIN</th>
                <th>Status</th><th>Admin Note</th><th>Submitted At</th>
            </tr></thead>
            <tbody>
                @foreach ($registrations as $r)
                    <tr>
                        <td>{{ $r->registration_no }}</td><td>{{ $r->session }}</td><td>{{ $r->class }}</td><td>{{ $r->student_name }}</td>
                        <td>{{ $r->dob?->format('d-m-Y') }}</td><td>{{ $r->gender }}</td><td>{{ $r->blood_group }}</td><td>{{ $r->aadhaar }}</td>
                        <td>{{ $r->previous_school }}</td><td>{{ $r->previous_class }}</td><td>{{ $r->father_name }}</td><td>{{ $r->father_occupation }}</td>
                        <td>{{ $r->father_mobile }}</td><td>{{ $r->mother_name }}</td><td>{{ $r->mother_occupation }}</td><td>{{ $r->mother_mobile }}</td>
                        <td>{{ $r->email }}</td><td>{{ $r->address }}</td><td>{{ $r->city }}</td><td>{{ $r->pincode }}</td>
                        <td>{{ $r->status }}</td><td>{{ $r->admin_note }}</td><td>{{ $r->created_at->format('d M, Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
function exportToExcel() {
    var wb = XLSX.utils.table_to_book(document.getElementById("regExport"), { sheet: "Registrations", raw: true });
    XLSX.writeFile(wb, "online_registrations.xlsx");
}
</script>
@endsection
