@extends('admin.include.layout')

@section('title', 'Registration ' . $r->registration_no)

@section('content')
@php
    use App\Models\AdmissionRegistration as Reg;
    $groups = [
        'Admission' => ['Registration No.' => $r->registration_no, 'Session' => $r->session, 'Class' => $r->class],
        'Student' => [
            'Name' => $r->student_name, 'Date of Birth' => $r->dob?->format('d M Y'), 'Gender' => $r->gender,
            'Blood Group' => $r->blood_group, 'Aadhaar' => $r->aadhaar, 'Previous School' => $r->previous_school, 'Last Class Attended' => $r->previous_class,
        ],
        'Father' => ['Name' => $r->father_name, 'Mobile' => $r->father_mobile, 'Occupation' => $r->father_occupation],
        'Mother' => ['Name' => $r->mother_name, 'Mobile' => $r->mother_mobile, 'Occupation' => $r->mother_occupation],
        'Contact & Address' => ['Email' => $r->email, 'Address' => $r->address, 'City' => $r->city, 'PIN Code' => $r->pincode],
    ];
@endphp

<div class="mx-auto max-w-6xl space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('admin.registrations.index') }}"
            class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-bold text-brand shadow-sm ring-1 ring-brand/15 transition hover:bg-brand hover:text-white">
            <i class="fas fa-arrow-left text-[10px]"></i> All Registrations
        </a>
        <div class="flex gap-2">
            <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2 text-xs font-bold text-slate-700 shadow-sm ring-1 ring-slate-200 transition hover:bg-slate-50">
                <i class="fas fa-print"></i> Print
            </button>
            <form action="{{ route('admin.registrations.destroy', $r->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this registration?')"
                    class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-red-700">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_21rem]">
        <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-brand/10">
            <div class="flex flex-wrap items-center gap-4 border-b border-slate-100 bg-gradient-to-r from-brand to-brand-dark p-6 text-white">
                @if ($r->photo)
                    <a href="{{ asset($r->photo) }}" target="_blank">
                        <img src="{{ asset($r->photo) }}" alt="" class="h-20 w-16 rounded-xl object-cover shadow-md ring-2 ring-yellow-400">
                    </a>
                @else
                    <span class="flex h-20 w-16 items-center justify-center rounded-xl bg-white/10 text-2xl text-yellow-300 ring-1 ring-white/20">
                        <i class="fas fa-user"></i>
                    </span>
                @endif
                <div class="min-w-0 flex-1">
                    <h1 class="text-xl font-extrabold text-white">{{ $r->student_name }}</h1>
                    <p class="mt-0.5 font-mono text-sm font-bold text-yellow-300">{{ $r->registration_no }}</p>
                    <p class="mt-0.5 text-xs text-blue-100/80">Submitted {{ $r->created_at->format('d M Y, H:i') }}</p>
                </div>
                <span class="rounded-full px-3.5 py-1 text-xs font-extrabold shadow {{ Reg::STATUS_COLORS[$r->status] ?? 'bg-white text-slate-700' }}">
                    {{ $r->status }}
                </span>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($groups as $title => $fields)
                    <div class="p-6">
                        <h2 class="mb-3 text-[11px] font-extrabold uppercase tracking-[0.2em] text-yellow-600">{{ $title }}</h2>
                        <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2">
                            @foreach ($fields as $label => $value)
                                <div class="{{ $label === 'Address' ? 'sm:col-span-2' : '' }}">
                                    <dt class="text-xs text-slate-400">{{ $label }}</dt>
                                    <dd class="mt-0.5 whitespace-pre-line break-words text-sm font-semibold text-slate-800">
                                        @if ($value && str_contains($label, 'Mobile'))
                                            <a href="tel:{{ $value }}" class="text-brand hover:underline">{{ $value }}</a>
                                        @elseif ($value && $label === 'Email')
                                            <a href="mailto:{{ $value }}" class="text-brand hover:underline">{{ $value }}</a>
                                        @else
                                            {{ $value ?: '—' }}
                                        @endif
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Status + note --}}
        <form action="{{ route('admin.registrations.update', $r->id) }}" method="POST"
            class="self-start rounded-2xl bg-white p-6 shadow-sm ring-1 ring-brand/10 print:hidden">
            @csrf @method('PUT')
            <h2 class="text-base font-extrabold text-slate-800">Update Status</h2>
            <p class="mt-1 text-xs text-slate-400">Set current admission review status and internal note.</p>

            <div class="mt-4 grid grid-cols-2 gap-2">
                @foreach (Reg::STATUSES as $s)
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="{{ $s }}" class="peer sr-only" @checked($r->status === $s)>
                        <span class="block rounded-xl border border-slate-200 bg-[#F5F8FD]/50 py-2.5 text-center text-xs font-bold text-slate-600 transition peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white peer-checked:shadow-sm">{{ $s }}</span>
                    </label>
                @endforeach
            </div>

            <label for="admin_note" class="mt-5 block text-xs font-bold uppercase tracking-wider text-slate-500">Internal Note</label>
            <textarea id="admin_note" name="admin_note" rows="5" maxlength="2000" placeholder="e.g. Called parent, visit on Monday"
                class="mt-1.5 w-full rounded-xl border border-slate-200 bg-[#F5F8FD]/60 p-3 text-sm font-medium text-slate-800 focus:border-brand focus:bg-white focus:outline-none focus:ring-4 focus:ring-brand/10">{{ old('admin_note', $r->admin_note) }}</textarea>

            <button type="submit"
                class="mt-4 w-full rounded-xl bg-brand py-3 text-sm font-bold text-white shadow-md shadow-brand/20 transition hover:bg-yellow-400 hover:text-brand">
                Save Changes
            </button>
        </form>
    </div>
</div>
@endsection
