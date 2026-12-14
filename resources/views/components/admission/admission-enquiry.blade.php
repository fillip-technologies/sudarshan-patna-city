{{--
    Admission Overview page content (/admission-overview). (File name kept from the old site.)
    Redesigned 2026-12-14 for Sudarshan Central School, Patna City.
    The steps and documents list below are general guidance: confirm them with the school office and edit here.
--}}
@php
    $phone = '+91 9204759418';
    $email = 'principalscsp.city@gmail.com';
    $steps = [
        ['fa-file-pen', 'Send an Enquiry', 'Tell us about your child and the class you are applying for. Our team will call you back.', route('admission-enquiry')],
        ['fa-user-plus', 'Register Online', 'Fill in the online registration form with student and parent details. You will get a registration number.', route('online-registration')],
        ['fa-school', 'Visit & Interaction', 'Visit the school office with your child for an interaction and to see our campus.', null],
        ['fa-circle-check', 'Confirm Admission', 'Submit the documents and complete the admission formalities at the school office.', null],
    ];
    $docs = [
        'Birth certificate of the child',
        'Recent passport-size photographs (child and parents)',
        'Aadhaar card of the child and parents',
        'Report card of the previous class (if applicable)',
        'Transfer certificate from the previous school (Class II onwards)',
        'Address proof',
    ];
    $photo = fn ($p) => file_exists(public_path($p)) ? asset($p) : null;
@endphp

{{-- Intro --}}
<section class="w-full bg-white py-14 md:py-20">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-[1.1fr_0.9fr] lg:gap-16">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-yellow-400 px-4 py-1.5 text-xs font-extrabold uppercase tracking-[0.2em] text-brand">
                <span class="h-2 w-2 animate-pulse rounded-full bg-brand"></span> Admissions Open &middot; Session 2027&ndash;28
            </span>
            <h1 class="mt-5 text-3xl font-black leading-tight tracking-tight text-brand md:text-5xl">Begin your child's journey with us</h1>
            <p class="mt-5 leading-8 text-slate-600">
                At Sudarshan Central School, Patna City, every child is unique and possesses unlimited potential. Our admission
                process is simple and transparent, so every family gets a fair opportunity to be part of the Sudarshan family.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('online-registration') }}" class="inline-flex items-center gap-2 rounded-full bg-brand px-7 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-brand/30 transition hover:bg-yellow-400 hover:text-brand">
                    <i class="fas fa-user-plus"></i> Register Online
                </a>
                <a href="{{ route('admission-enquiry') }}" class="inline-flex items-center gap-2 rounded-full border-2 border-brand px-7 py-3 text-sm font-extrabold text-brand transition hover:bg-brand hover:text-white">
                    <i class="fas fa-file-pen"></i> Send Enquiry
                </a>
            </div>
        </div>
        <div class="relative">
            @if ($src = $photo('sudharsan-city-image/award-winners-students.jpg'))
                <img src="{{ $src }}" alt="Students of Sudarshan Central School, Patna City" class="aspect-[4/3] w-full rounded-[2rem] object-cover shadow-2xl">
            @endif
            <div class="absolute -bottom-6 left-6 right-6 flex items-center gap-4 rounded-2xl bg-white p-4 shadow-xl ring-1 ring-brand/10 sm:left-auto sm:right-6">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand text-yellow-400"><i class="fas fa-phone"></i></span>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Admission Helpline</p>
                    <a href="tel:{{ str_replace(' ', '', $phone) }}" class="text-lg font-extrabold text-brand hover:underline">{{ $phone }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Process --}}
<section class="w-full bg-[#F5F8FD] py-14 md:py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">How it works</p>
            <h2 class="mt-3 text-3xl font-black tracking-tight text-brand md:text-4xl">Admission Process</h2>
        </div>
        <div class="relative mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <span class="absolute left-[12%] right-[12%] top-8 hidden h-0.5 border-t-2 border-dashed border-brand/20 lg:block"></span>
            @foreach ($steps as $i => [$icon, $title, $text, $href])
                <div class="relative rounded-3xl bg-white p-6 text-center shadow-sm ring-1 ring-brand/10 transition duration-300 hover:-translate-y-1.5 hover:shadow-xl">
                    <span class="relative mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-brand text-2xl text-yellow-400 shadow-lg">
                        <i class="fas {{ $icon }}"></i>
                        <span class="absolute -right-2 -top-2 flex h-7 w-7 items-center justify-center rounded-full bg-yellow-400 text-xs font-black text-brand ring-4 ring-white">{{ $i + 1 }}</span>
                    </span>
                    <h3 class="mt-5 text-lg font-extrabold text-brand">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                    @if ($href)
                        <a href="{{ $href }}" class="mt-4 inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-brand hover:text-yellow-600">
                            Start now <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Age criteria + Documents --}}
<section class="w-full bg-white py-14 md:py-20">
    <div class="mx-auto grid max-w-6xl gap-6 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="flex flex-col justify-between rounded-[2rem] bg-gradient-to-br from-brand to-brand-dark p-8 text-white shadow-xl">
            <div>
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-400 text-2xl text-brand"><i class="fas fa-child-reaching"></i></span>
                <h2 class="mt-5 text-2xl font-extrabold">Age Criteria</h2>
                <p class="mt-3 leading-8 text-blue-100">
                    The age criteria differ for each class. Please contact the school office for the exact age requirement for
                    the class you are applying for.
                </p>
            </div>
            <div class="mt-8 space-y-3 text-sm">
                <a href="tel:{{ str_replace(' ', '', $phone) }}" class="flex items-center gap-3 rounded-xl bg-white/10 px-4 py-3 hover:bg-white/20"><i class="fas fa-phone text-yellow-400"></i>{{ $phone }}</a>
                <a href="mailto:{{ $email }}" class="flex items-center gap-3 break-all rounded-xl bg-white/10 px-4 py-3 hover:bg-white/20"><i class="fas fa-envelope text-yellow-400"></i>{{ $email }}</a>
            </div>
        </div>

        <div class="rounded-[2rem] bg-[#F5F8FD] p-8 ring-1 ring-brand/10">
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand text-2xl text-yellow-400"><i class="fas fa-folder-open"></i></span>
            <h2 class="mt-5 text-2xl font-extrabold text-brand">Documents Required</h2>
            <p class="mt-2 text-sm text-slate-500">To be submitted at the time of admission. Please confirm the final list with the school office.</p>
            <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                @foreach ($docs as $doc)
                    <li class="flex items-start gap-3 rounded-xl bg-white p-3.5 text-sm text-slate-700 shadow-sm">
                        <i class="fas fa-circle-check mt-0.5 text-green-500"></i>{{ $doc }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- CTA cards --}}
<section class="w-full bg-[#F5F8FD] py-14 md:py-20">
    <div class="mx-auto grid max-w-6xl gap-6 px-4 sm:px-6 md:grid-cols-2">
        <a href="{{ route('admission-enquiry') }}" class="group relative overflow-hidden rounded-[2rem] bg-white p-8 shadow-sm ring-1 ring-brand/10 transition duration-300 hover:-translate-y-1 hover:shadow-xl">
            <i class="fas fa-file-pen absolute -right-4 -top-4 text-9xl text-brand/5"></i>
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-400 text-2xl text-brand"><i class="fas fa-file-pen"></i></span>
            <h3 class="mt-5 text-2xl font-extrabold text-brand">Have a question?</h3>
            <p class="mt-2 leading-relaxed text-slate-600">Send a quick enquiry and our admission team will call you back.</p>
            <span class="mt-6 inline-flex items-center gap-2 font-extrabold text-brand">Admission Enquiry <i class="fas fa-arrow-right text-xs transition group-hover:translate-x-1"></i></span>
        </a>
        <a href="{{ route('online-registration') }}" class="group relative overflow-hidden rounded-[2rem] bg-brand p-8 text-white shadow-xl transition duration-300 hover:-translate-y-1">
            <i class="fas fa-user-plus absolute -right-4 -top-4 text-9xl text-white/5"></i>
            <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-400 text-2xl text-brand"><i class="fas fa-user-plus"></i></span>
            <h3 class="mt-5 text-2xl font-extrabold">Ready to apply?</h3>
            <p class="mt-2 leading-relaxed text-blue-100">Complete the online registration form in a few minutes and get your registration number.</p>
            <span class="mt-6 inline-flex items-center gap-2 font-extrabold text-yellow-300">Online Registration <i class="fas fa-arrow-right text-xs transition group-hover:translate-x-1"></i></span>
        </a>
    </div>
</section>
