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

<div class="mx-auto max-w-6xl">
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ route('admin.registrations.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-brand hover:underline"><i class="fas fa-arrow-left"></i> All registrations</a>
        <div class="flex gap-2">
            <button type="button" onclick="window.print()" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow hover:bg-gray-50"><i class="fas fa-print mr-1"></i> Print</button>
            <form action="{{ route('admin.registrations.destroy', $r->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this registration?')" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700"><i class="fas fa-trash mr-1"></i> Delete</button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-2 text-sm text-green-700">{{ session('success') }}</div>
    @endif

    <div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
        <div class="overflow-hidden rounded-xl bg-white shadow">
            <div class="flex items-center gap-4 border-b bg-gray-50 p-5">
                @if ($r->photo)
                    <a href="{{ asset($r->photo) }}" target="_blank"><img src="{{ asset($r->photo) }}" alt="" class="h-20 w-16 rounded-lg object-cover ring-2 ring-white shadow"></a>
                @else
                    <span class="flex h-20 w-16 items-center justify-center rounded-lg bg-brand/10 text-2xl text-brand"><i class="fas fa-user"></i></span>
                @endif
                <div>
                    <h1 class="text-xl font-bold text-gray-800">{{ $r->student_name }}</h1>
                    <p class="font-mono text-sm font-bold text-brand">{{ $r->registration_no }}</p>
                    <p class="text-xs text-gray-500">Submitted {{ $r->created_at->format('d M Y, H:i') }}</p>
                </div>
                <span class="ml-auto rounded-full px-3 py-1 text-xs font-semibold {{ Reg::STATUS_COLORS[$r->status] ?? 'bg-gray-100 text-gray-600' }}">{{ $r->status }}</span>
            </div>
            <div class="divide-y">
                @foreach ($groups as $title => $fields)
                    <div class="p-5">
                        <h2 class="mb-3 text-xs font-bold uppercase tracking-wider text-gray-500">{{ $title }}</h2>
                        <dl class="grid gap-x-6 gap-y-3 sm:grid-cols-2">
                            @foreach ($fields as $label => $value)
                                <div class="{{ $label === 'Address' ? 'sm:col-span-2' : '' }}">
                                    <dt class="text-xs text-gray-500">{{ $label }}</dt>
                                    <dd class="whitespace-pre-line break-words font-medium text-gray-800">
                                        @if ($value && str_contains($label, 'Mobile'))
                                            <a href="tel:{{ $value }}" class="text-brand hover:underline">{{ $value }}</a>
                                        @elseif ($value && $label === 'Email')
                                            <a href="mailto:{{ $value }}" class="text-brand hover:underline">{{ $value }}</a>
                                        @else
                                            {{ $value ?: '-' }}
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
        <form action="{{ route('admin.registrations.update', $r->id) }}" method="POST" class="self-start rounded-xl bg-white p-5 shadow print:hidden">
            @csrf @method('PUT')
            <h2 class="font-bold text-gray-800">Update Status</h2>
            <div class="mt-4 grid grid-cols-2 gap-2">
                @foreach (Reg::STATUSES as $s)
                    <label class="cursor-pointer">
                        <input type="radio" name="status" value="{{ $s }}" class="peer sr-only" @checked($r->status === $s)>
                        <span class="block rounded-lg border-2 border-gray-200 py-2 text-center text-sm font-semibold text-gray-600 peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white">{{ $s }}</span>
                    </label>
                @endforeach
            </div>
            <label for="admin_note" class="mt-4 block text-xs font-bold uppercase tracking-wider text-gray-500">Internal Note</label>
            <textarea id="admin_note" name="admin_note" rows="5" maxlength="2000" placeholder="e.g. Called parent, visit on Monday" class="mt-1 w-full rounded-lg border border-gray-300 p-3 text-sm focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20">{{ old('admin_note', $r->admin_note) }}</textarea>
            <button type="submit" class="mt-3 w-full rounded-lg bg-brand py-2.5 text-sm font-semibold text-white hover:bg-brand/90">Save</button>
        </form>
    </div>
</div>
@endsection
