@extends('admin.include.layout')

@section('title', 'Online Registrations')

{{-- Admin > Online Registrations: entries from /online-registration (App\Models\AdmissionRegistration). --}}
@section('content')
@php use App\Models\AdmissionRegistration as Reg; @endphp

<div class="mx-auto max-w-7xl">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Online Registrations</h1>
            <p class="text-sm text-gray-500">{{ $registrations->count() }} {{ Str::plural('registration', $registrations->count()) }}{{ $status ? ' with status "' . $status . '"' : '' }}, newest first</p>
        </div>
        <button type="button" onclick="exportToExcel()" @disabled($registrations->isEmpty())
            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 disabled:cursor-not-allowed disabled:opacity-50">
            <i class="fas fa-file-excel"></i> Export to Excel
        </button>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    {{-- Status filter --}}
    <div class="mb-5 flex flex-wrap gap-2">
        <a href="{{ route('admin.registrations.index') }}"
            class="rounded-full px-4 py-1.5 text-sm font-semibold {{ !$status ? 'bg-brand text-white' : 'bg-white text-gray-600 shadow hover:bg-gray-50' }}">
            All <span class="ml-1 opacity-70">{{ $counts->sum() }}</span>
        </a>
        @foreach (Reg::STATUSES as $s)
            <a href="{{ route('admin.registrations.index', ['status' => $s]) }}"
                class="rounded-full px-4 py-1.5 text-sm font-semibold {{ $status === $s ? 'bg-brand text-white' : 'bg-white text-gray-600 shadow hover:bg-gray-50' }}">
                {{ $s }} <span class="ml-1 opacity-70">{{ $counts[$s] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    @if ($registrations->isEmpty())
        <div class="rounded-xl bg-white p-10 text-center text-gray-500 shadow">
            <i class="fas fa-user-plus text-3xl text-gray-300"></i>
            <p class="mt-3">No registrations yet.</p>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl bg-white shadow">
            <table class="w-full min-w-[56rem] text-sm">
                <thead class="bg-gray-50 text-left text-xs uppercase tracking-wide text-gray-500">
                    <tr>
                        <th class="px-4 py-3">Reg. No.</th>
                        <th class="px-4 py-3">Student</th>
                        <th class="px-4 py-3">Class / Session</th>
                        <th class="px-4 py-3">Parent</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($registrations as $r)
                        <tr class="border-t align-middle hover:bg-gray-50">
                            <td class="px-4 py-3 font-mono text-xs font-bold text-brand">{{ $r->registration_no }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($r->photo)
                                        <img src="{{ asset($r->photo) }}" alt="" class="h-10 w-10 rounded-full object-cover">
                                    @else
                                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand/10 text-brand"><i class="fas fa-user"></i></span>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $r->student_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $r->gender }} · DOB {{ $r->dob?->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3"><span class="font-semibold">{{ $r->class }}</span><br><span class="text-xs text-gray-500">{{ $r->session }}</span></td>
                            <td class="px-4 py-3">
                                <p class="text-gray-800">{{ $r->father_name }}</p>
                                <a href="tel:{{ $r->father_mobile }}" class="text-xs text-brand hover:underline">{{ $r->father_mobile }}</a>
                            </td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ Reg::STATUS_COLORS[$r->status] ?? 'bg-gray-100 text-gray-600' }}">{{ $r->status }}</span></td>
                            <td class="px-4 py-3 text-xs text-gray-500">{{ $r->created_at->format('d M Y') }}<br>{{ $r->created_at->format('H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.registrations.show', $r->id) }}" title="View" class="rounded bg-brand px-3 py-1.5 text-white hover:bg-brand/90"><i class="fas fa-eye"></i></a>
                                    <form action="{{ route('admin.registrations.destroy', $r->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" onclick="return confirm('Delete this registration?')" title="Delete" class="rounded bg-red-600 px-3 py-1.5 text-white hover:bg-red-700"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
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
