{{--
    Online Registration (/online-registration). Dynamic: saved in the `admission_registrations` table
    (App\Models\AdmissionRegistration) and listed in Admin > Online Registrations.
    Dropdown choices (sessions, classes...) come from the model constants.
--}}
@extends('layouts.app')

@section('title', 'Online Registration | Sudarshan Central School, Patna City')
@section('meta_description', 'Register online for admission to Sudarshan Central School, Patna City. Fill in the student and parent details and get your registration number.')

@php
    use App\Models\AdmissionRegistration as Reg;
    $in = 'w-full rounded-xl border-2 border-slate-200 bg-white px-4 py-3 text-sm font-medium text-slate-800 placeholder-slate-400 outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/10';
    $bad = 'border-red-400 bg-red-50/50';
    $lbl = 'mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600';
    $req = '<span class="text-red-500">*</span>';
    $err = fn ($k) => $errors->first($k);
    $sections = [
        ['sec-admission', 'fa-graduation-cap', 'Admission'],
        ['sec-student', 'fa-user-graduate', 'Student'],
        ['sec-parents', 'fa-people-roof', 'Parents'],
        ['sec-address', 'fa-location-dot', 'Address'],
    ];
@endphp

@section('content')
    <x-layout.nav page="Online Registration" banner="/sudharsan-city-image/school-assembly-group.jpg" />
    <x-admission.tabs active="online-registration" />

    <section class="w-full bg-[#F5F8FD] py-12 md:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">

            @if (session('registration_no'))
                {{-- Success --}}
                <div id="reg-success" class="mx-auto max-w-2xl overflow-hidden rounded-[2rem] bg-white text-center shadow-xl ring-1 ring-brand/10">
                    <div class="bg-gradient-to-br from-brand to-brand-dark px-8 py-10 text-white">
                        <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-green-500 text-4xl shadow-lg ring-8 ring-white/10"><i class="fas fa-check"></i></span>
                        <h1 class="mt-5 text-2xl font-extrabold md:text-3xl">Registration Submitted!</h1>
                        <p class="mt-2 text-blue-100">Thank you. We have received the registration for <strong class="text-white">{{ session('registration_name') }}</strong>.</p>
                    </div>
                    <div class="px-8 py-8">
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-slate-500">Your Registration Number</p>
                        <p class="mt-2 inline-block rounded-2xl border-2 border-dashed border-yellow-400 bg-yellow-50 px-6 py-3 font-mono text-2xl font-black tracking-wider text-brand md:text-3xl">{{ session('registration_no') }}</p>
                        <p class="mx-auto mt-5 max-w-md text-sm leading-relaxed text-slate-600">Please note this number for future reference. Our admission team will contact you soon. For any help call <a href="tel:+919204759418" class="font-bold text-brand">+91 9204759418</a>.</p>
                        <div class="mt-7 flex flex-wrap justify-center gap-3 print:hidden">
                            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 rounded-full border-2 border-brand px-6 py-3 text-sm font-bold text-brand transition hover:bg-brand hover:text-white"><i class="fas fa-print"></i> Print</button>
                            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-6 py-3 text-sm font-bold text-white transition hover:bg-yellow-400 hover:text-brand"><i class="fas fa-house"></i> Back to Home</a>
                        </div>
                    </div>
                </div>
            @else

            <div class="grid gap-8 lg:grid-cols-[17rem_1fr]">

                {{-- Side panel --}}
                <aside class="lg:sticky lg:top-6 lg:self-start">
                    <div class="overflow-hidden rounded-[2rem] bg-brand text-white shadow-xl">
                        <div class="p-6">
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-yellow-400">Session 2027&ndash;28</p>
                            <h1 class="mt-2 text-2xl font-extrabold leading-tight">Online Registration</h1>
                            <p class="mt-2 text-sm text-blue-100">Takes about 5 minutes. Fields marked <span class="text-yellow-300">*</span> are required.</p>
                        </div>
                        <ol class="hidden space-y-1 bg-brand-dark/40 p-3 lg:block">
                            @foreach ($sections as $i => [$id, $icon, $name])
                                <li><a href="#{{ $id }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-blue-100 transition hover:bg-white/10 hover:text-white">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/10 text-xs text-yellow-400"><i class="fas {{ $icon }}"></i></span>
                                    {{ $i + 1 }}. {{ $name }}
                                </a></li>
                            @endforeach
                        </ol>
                    </div>
                    <div class="mt-4 hidden rounded-2xl bg-white p-5 text-sm shadow-sm ring-1 ring-brand/10 lg:block">
                        <p class="font-bold text-brand">Need help?</p>
                        <a href="tel:+919204759418" class="mt-2 flex items-center gap-2 text-slate-600 hover:text-brand"><i class="fas fa-phone text-yellow-500"></i>+91 9204759418</a>
                    </div>
                </aside>

                {{-- Form --}}
                <form action="{{ route('online-registration.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" novalidate>
                    @csrf

                    @if ($errors->any())
                        <div class="rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                            <p class="flex items-center gap-2 font-bold"><i class="fas fa-circle-exclamation"></i> Please correct the highlighted fields.</p>
                        </div>
                    @endif

                    {{-- 1. Admission --}}
                    <fieldset id="sec-admission" class="scroll-mt-24 rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-brand/10 sm:p-8">
                        <legend class="contents"><span class="flex items-center gap-3 text-lg font-extrabold text-brand"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-yellow-400 text-sm">1</span>Admission Details</span></legend>
                        <div class="mt-6 grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="session" class="{{ $lbl }}">Academic Session {!! $req !!}</label>
                                <select id="session" name="session" class="{{ $in }} {{ $err('session') ? $bad : '' }}">
                                    @foreach (Reg::SESSIONS as $s)
                                        <option value="{{ $s }}" @selected(old('session', Reg::SESSIONS[0]) === $s)>{{ $s }}</option>
                                    @endforeach
                                </select>
                                @if ($m = $err('session'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>
                            <div>
                                <label for="class" class="{{ $lbl }}">Class Applying For {!! $req !!}</label>
                                <select id="class" name="class" class="{{ $in }} {{ $err('class') ? $bad : '' }}">
                                    <option value="" disabled @selected(!old('class'))>Select class</option>
                                    @foreach (Reg::CLASSES as $c)
                                        <option value="{{ $c }}" @selected(old('class') === $c)>{{ $c }}</option>
                                    @endforeach
                                </select>
                                @if ($m = $err('class'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>
                        </div>
                    </fieldset>

                    {{-- 2. Student --}}
                    <fieldset id="sec-student" class="scroll-mt-24 rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-brand/10 sm:p-8">
                        <legend class="contents"><span class="flex items-center gap-3 text-lg font-extrabold text-brand"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-yellow-400 text-sm">2</span>Student Details</span></legend>
                        <div class="mt-6 grid gap-5 sm:grid-cols-[1fr_auto]">
                            <div class="grid gap-5 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label for="student_name" class="{{ $lbl }}">Student's Full Name {!! $req !!}</label>
                                    <input id="student_name" name="student_name" value="{{ old('student_name') }}" maxlength="255" placeholder="As per birth certificate" class="{{ $in }} {{ $err('student_name') ? $bad : '' }}">
                                    @if ($m = $err('student_name'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                                </div>
                                <div>
                                    <label for="dob" class="{{ $lbl }}">Date of Birth {!! $req !!}</label>
                                    <input id="dob" type="date" name="dob" value="{{ old('dob') }}" max="{{ now()->subDay()->format('Y-m-d') }}" class="{{ $in }} {{ $err('dob') ? $bad : '' }}">
                                    @if ($m = $err('dob'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                                </div>
                                <div>
                                    <span class="{{ $lbl }}">Gender {!! $req !!}</span>
                                    <div class="flex gap-2">
                                        @foreach (Reg::GENDERS as $g)
                                            <label class="flex-1 cursor-pointer">
                                                <input type="radio" name="gender" value="{{ $g }}" class="peer sr-only" @checked(old('gender') === $g)>
                                                <span class="block rounded-xl border-2 py-3 text-center text-sm font-bold transition peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-brand/20 {{ $err('gender') ? 'border-red-400' : 'border-slate-200 text-slate-600 hover:border-brand/40' }}">{{ $g }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @if ($m = $err('gender'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                                </div>
                                <div>
                                    <label for="blood_group" class="{{ $lbl }}">Blood Group</label>
                                    <select id="blood_group" name="blood_group" class="{{ $in }}">
                                        <option value="">Select</option>
                                        @foreach (Reg::BLOOD_GROUPS as $b)
                                            <option value="{{ $b }}" @selected(old('blood_group') === $b)>{{ $b }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="aadhaar" class="{{ $lbl }}">Aadhaar Number</label>
                                    <input id="aadhaar" name="aadhaar" value="{{ old('aadhaar') }}" inputmode="numeric" maxlength="12" placeholder="12 digits" class="{{ $in }} {{ $err('aadhaar') ? $bad : '' }}">
                                    @if ($m = $err('aadhaar'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                                </div>
                                <div>
                                    <label for="previous_school" class="{{ $lbl }}">Previous School</label>
                                    <input id="previous_school" name="previous_school" value="{{ old('previous_school') }}" maxlength="255" placeholder="If any" class="{{ $in }}">
                                </div>
                                <div>
                                    <label for="previous_class" class="{{ $lbl }}">Last Class Attended</label>
                                    <input id="previous_class" name="previous_class" value="{{ old('previous_class') }}" maxlength="30" placeholder="If any" class="{{ $in }}">
                                </div>
                            </div>

                            {{-- Photo --}}
                            <div class="sm:w-44">
                                <span class="{{ $lbl }}">Student Photo</span>
                                <label for="photo" class="group flex aspect-[3/4] w-full cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed bg-[#F5F8FD] text-center transition hover:border-brand {{ $err('photo') ? 'border-red-400' : 'border-slate-300' }}">
                                    <img id="photo-preview" alt="" class="hidden h-full w-full object-cover">
                                    <span id="photo-hint" class="px-3">
                                        <i class="fas fa-camera text-3xl text-brand/40 transition group-hover:text-brand"></i>
                                        <span class="mt-2 block text-xs font-semibold text-slate-500">Upload photo<br><span class="font-normal">JPG/PNG, max 2 MB</span></span>
                                    </span>
                                </label>
                                <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                @if ($m = $err('photo'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>
                        </div>
                    </fieldset>

                    {{-- 3. Parents --}}
                    <fieldset id="sec-parents" class="scroll-mt-24 rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-brand/10 sm:p-8">
                        <legend class="contents"><span class="flex items-center gap-3 text-lg font-extrabold text-brand"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-yellow-400 text-sm">3</span>Parent Details</span></legend>
                        <div class="mt-6 grid gap-6 md:grid-cols-2">
                            @foreach ([['father', "Father's", true], ['mother', "Mother's", false]] as [$p, $who, $mobileReq])
                                <div class="space-y-4 rounded-2xl bg-[#F5F8FD] p-5">
                                    <p class="flex items-center gap-2 text-sm font-extrabold uppercase tracking-wider text-brand"><i class="fas {{ $p === 'father' ? 'fa-user-tie' : 'fa-user' }} text-yellow-500"></i>{{ ucfirst($p) }}</p>
                                    <div>
                                        <label for="{{ $p }}_name" class="{{ $lbl }}">{{ $who }} Name {!! $req !!}</label>
                                        <input id="{{ $p }}_name" name="{{ $p }}_name" value="{{ old($p . '_name') }}" maxlength="255" class="{{ $in }} {{ $err($p . '_name') ? $bad : '' }}">
                                        @if ($m = $err($p . '_name'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                                    </div>
                                    <div>
                                        <label for="{{ $p }}_mobile" class="{{ $lbl }}">Mobile Number {!! $mobileReq ? $req : '' !!}</label>
                                        <input id="{{ $p }}_mobile" type="tel" name="{{ $p }}_mobile" value="{{ old($p . '_mobile') }}" inputmode="numeric" maxlength="10" placeholder="10-digit mobile" class="{{ $in }} {{ $err($p . '_mobile') ? $bad : '' }}">
                                        @if ($m = $err($p . '_mobile'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                                    </div>
                                    <div>
                                        <label for="{{ $p }}_occupation" class="{{ $lbl }}">Occupation</label>
                                        <input id="{{ $p }}_occupation" name="{{ $p }}_occupation" value="{{ old($p . '_occupation') }}" maxlength="255" class="{{ $in }}">
                                    </div>
                                </div>
                            @endforeach
                            <div class="md:col-span-2">
                                <label for="email" class="{{ $lbl }}">Email Address</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" placeholder="For updates (optional)" class="{{ $in }} {{ $err('email') ? $bad : '' }}">
                                @if ($m = $err('email'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>
                        </div>
                    </fieldset>

                    {{-- 4. Address --}}
                    <fieldset id="sec-address" class="scroll-mt-24 rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-brand/10 sm:p-8">
                        <legend class="contents"><span class="flex items-center gap-3 text-lg font-extrabold text-brand"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-yellow-400 text-sm">4</span>Address</span></legend>
                        <div class="mt-6 grid gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label for="address" class="{{ $lbl }}">Full Address {!! $req !!}</label>
                                <textarea id="address" name="address" rows="3" maxlength="1000" placeholder="House no., street, locality" class="{{ $in }} resize-none {{ $err('address') ? $bad : '' }}">{{ old('address') }}</textarea>
                                @if ($m = $err('address'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>
                            <div>
                                <label for="city" class="{{ $lbl }}">City {!! $req !!}</label>
                                <input id="city" name="city" value="{{ old('city', 'Patna') }}" maxlength="100" class="{{ $in }} {{ $err('city') ? $bad : '' }}">
                                @if ($m = $err('city'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>
                            <div>
                                <label for="pincode" class="{{ $lbl }}">PIN Code</label>
                                <input id="pincode" name="pincode" value="{{ old('pincode') }}" inputmode="numeric" maxlength="6" placeholder="6 digits" class="{{ $in }} {{ $err('pincode') ? $bad : '' }}">
                                @if ($m = $err('pincode'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>
                        </div>
                    </fieldset>

                    {{-- Declaration + submit --}}
                    <div class="rounded-[2rem] bg-white p-6 shadow-sm ring-1 ring-brand/10 sm:p-8">
                        <label class="flex cursor-pointer items-start gap-3 text-sm text-slate-700">
                            <input type="checkbox" name="agree" value="1" @checked(old('agree')) class="mt-0.5 h-5 w-5 shrink-0 rounded border-slate-300 accent-[#00327b]">
                            <span>I confirm that the information given above is true and correct to the best of my knowledge. {!! $req !!}</span>
                        </label>
                        @if ($m = $err('agree'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif

                        <button type="submit" class="group mt-6 flex w-full items-center justify-center gap-3 rounded-2xl bg-brand py-4 text-base font-extrabold text-white shadow-lg shadow-brand/30 transition duration-300 hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
                            Submit Registration <i class="fas fa-paper-plane text-sm transition group-hover:translate-x-1"></i>
                        </button>
                        <p class="mt-3 flex items-center justify-center gap-2 text-xs text-slate-400"><i class="fas fa-lock"></i> Your details are safe with us and will not be shared.</p>
                    </div>
                </form>
            </div>
            @endif
        </div>
    </section>

    <script>
        (function () {
            var input = document.getElementById('photo');
            if (!input) return;
            input.addEventListener('change', function () {
                var f = input.files && input.files[0];
                var img = document.getElementById('photo-preview'), hint = document.getElementById('photo-hint');
                if (!f) { img.classList.add('hidden'); hint.classList.remove('hidden'); return; }
                if (f.size > 2 * 1024 * 1024) { alert('Photo must be smaller than 2 MB.'); input.value = ''; return; }
                img.src = URL.createObjectURL(f);
                img.classList.remove('hidden'); hint.classList.add('hidden');
            });
            @if ($errors->any())
                var first = document.querySelector('.border-red-400');
                if (first) first.scrollIntoView({ block: 'center' });
            @endif
        })();
    </script>
@endsection
