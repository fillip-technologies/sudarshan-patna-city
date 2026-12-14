{{--
    Careers page (/careers) — v3 UI & Patna City details (2026-12-14).
    Job cards come from Admin > Manage Career Openings (career_openings table); none = open general application card.
    Apply by email or via the "Apply Online" modal, which posts to route('career.store')
    and lists entries in Admin > Careers (/career/list).
    Master Poppins font, brand blue (#00327b / brand-dark) + yellow-400 + white on #F5F8FD.
--}}
@php
    $email = config('school.email');
    $phone = config('school.phone');
    $posts = \App\Models\CareerOpening::shown()->get();
    $documents = [
        'PAN Card',
        'Aadhaar Card (not mandatory)',
        'Passport size photograph',
        'B.Ed. degree certificate',
        'Post Graduate certificate (if any)',
        'Graduation degree certificate',
        'Class XII certificate',
        'Class X certificate',
    ];
    $guidelines = [
        "Email your resume to <a href=\"mailto:$email\" class=\"font-bold text-brand hover:underline break-all\">$email</a>. Hard copies are also accepted at the school office during working hours.",
        'Ensure your email ID and mobile number are accurate, as they are our primary channels of communication during recruitment.',
        'Incomplete or inaccurate details may lead to rejection at any stage of the selection process.',
        'Once submitted, no changes can be made to the submitted email application.',
        'Please avoid sending multiple duplicate applications for the same role.',
        'Shortlisted candidates are contacted by email within the first week with an overview of the next steps.',
    ];
    $applyFailed = $errors->any() && old('position') !== null;
    $modalInput = 'w-full rounded-xl border-2 border-slate-200 bg-slate-50/70 px-4 py-3 text-sm font-medium text-slate-800 placeholder-slate-400 outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-brand/10';
@endphp

<section class="relative w-full overflow-hidden bg-[#F5F8FD] py-14 md:py-20">
    <span class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-yellow-400/10 blur-3xl"></span>
    <span class="pointer-events-none absolute -right-24 bottom-10 h-80 w-80 rounded-full bg-brand/5 blur-3xl"></span>

    <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        {{-- Heading --}}
        <div class="mx-auto max-w-2xl text-center">
            <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                <span class="h-0.5 w-8 bg-yellow-400"></span>
                Careers at {{ config('school.branch') }}
                <span class="h-0.5 w-8 bg-yellow-400"></span>
            </p>
            <h1 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">Join Our Team</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600 md:text-base">
                Our teachers are the foundation of our educational journey. Explore current teaching openings or submit your resume to become part of {{ config('school.full_name') }}.
            </p>
        </div>

        {{-- Job Openings / General Application --}}
        @if ($posts->isEmpty())
            <div class="mx-auto mt-10 flex max-w-4xl flex-col items-center justify-between gap-6 rounded-[2rem] bg-white p-7 text-center shadow-lg shadow-brand/10 ring-1 ring-brand/10 sm:flex-row sm:p-9 sm:text-left">
                <div class="flex flex-col items-center gap-4 sm:flex-row sm:items-start">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand text-xl text-yellow-400 shadow-md">
                        <i class="fas fa-briefcase"></i>
                    </span>
                    <div>
                        <span class="inline-flex items-center rounded-full bg-yellow-400/25 px-3 py-0.5 text-[11px] font-extrabold uppercase tracking-wider text-brand">Open Talent Pool</span>
                        <h2 class="mt-2 text-xl font-extrabold text-brand">No active openings listed right now</h2>
                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                            Passionate educators are always welcome. Send your resume to
                            <a href="mailto:{{ $email }}" class="font-bold text-brand hover:underline break-all">{{ $email }}</a>
                            or apply online for future opportunities.
                        </p>
                    </div>
                </div>
                <div class="flex shrink-0 flex-wrap justify-center gap-3">
                    <button type="button" data-position="General Teaching / Staff Application"
                        class="applyBtn inline-flex items-center gap-2 rounded-full bg-brand px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand/20 transition hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
                        <i class="fas fa-file-arrow-up text-xs"></i> Apply Online
                    </button>
                </div>
            </div>
        @else
            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @foreach ($posts as $job)
                    @php [$post, $full, $fa, $quals] = [$job->title, $job->subtitle, $job->icon, $job->points()]; @endphp
                    <div class="group flex flex-col justify-between rounded-[2rem] bg-white p-7 shadow-lg shadow-brand/10 ring-1 ring-brand/10 transition duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-brand/20">
                        <div>
                            <div class="flex items-start gap-4">
                                <span class="flex h-13 w-13 h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand text-lg text-yellow-400 shadow-md transition group-hover:bg-yellow-400 group-hover:text-brand">
                                    <i class="fas {{ $fa }}"></i>
                                </span>
                                <div>
                                    <h2 class="text-xl font-extrabold text-brand">{{ $post }}</h2>
                                    @if ($full)<p class="mt-0.5 text-sm font-medium text-slate-500">{{ $full }}</p>@endif
                                </div>
                            </div>

                            @if ($quals)
                                <p class="mt-6 text-[11px] font-extrabold uppercase tracking-[0.2em] text-yellow-600">Eligibility &amp; Requirements</p>
                                <ul class="mt-3 space-y-2.5 text-sm text-slate-700">
                                    @foreach ($quals as $q)
                                        <li class="flex items-start gap-2.5">
                                            <span class="mt-1 flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-yellow-400/30 text-[9px] text-brand">
                                                <i class="fas fa-check"></i>
                                            </span>
                                            <span>{{ $q }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        <div class="mt-7 flex flex-wrap gap-3 border-t border-slate-100 pt-5">
                            <a href="mailto:{{ $email }}?subject={{ rawurlencode('Application for ' . $post) }}"
                                class="inline-flex items-center gap-2 rounded-full bg-brand px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-white shadow-md transition hover:bg-yellow-400 hover:text-brand">
                                <i class="fas fa-envelope"></i> Apply by Email
                            </a>
                            <button type="button" data-position="{{ $post }}"
                                class="applyBtn inline-flex items-center gap-2 rounded-full border-2 border-brand px-5 py-2 text-xs font-extrabold uppercase tracking-wider text-brand transition hover:bg-brand hover:text-white">
                                <i class="fas fa-file-arrow-up"></i> Apply Online
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Guidelines + Documents --}}
        <div class="mt-10 grid gap-6 lg:grid-cols-5">
            <div class="rounded-[2rem] bg-white p-7 shadow-lg shadow-brand/10 ring-1 ring-brand/10 sm:p-9 lg:col-span-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-yellow-400 text-brand shadow-sm">
                        <i class="fas fa-list-check"></i>
                    </span>
                    <div>
                        <h2 class="text-xl font-extrabold text-brand">Application Guidelines</h2>
                        <p class="text-xs font-medium text-slate-500">Please read carefully before applying</p>
                    </div>
                </div>

                <ol class="mt-6 space-y-4">
                    @foreach ($guidelines as $n => $g)
                        <li class="flex items-start gap-3.5 text-sm leading-relaxed text-slate-700 sm:text-[15px]">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#F5F8FD] text-xs font-extrabold text-brand ring-1 ring-brand/15">
                                {{ $n + 1 }}
                            </span>
                            <span>{!! $g !!}</span>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand via-brand to-brand-dark p-7 text-white shadow-xl shadow-brand/20 sm:p-9 lg:col-span-2">
                <span class="pointer-events-none absolute -right-12 -top-12 h-40 w-40 rounded-full bg-yellow-400/15"></span>
                <span class="pointer-events-none absolute -bottom-14 -left-10 h-44 w-44 rounded-full bg-white/5"></span>

                <div class="relative">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-yellow-400 text-brand shadow-sm">
                            <i class="fas fa-folder-open"></i>
                        </span>
                        <div>
                            <h2 class="text-xl font-extrabold">Documents Checklist</h2>
                            <p class="text-xs text-blue-100/80">Keep these ready if shortlisted</p>
                        </div>
                    </div>

                    <ul class="mt-6 space-y-3 text-sm text-blue-50">
                        @foreach ($documents as $d)
                            <li class="flex items-center gap-3 rounded-xl bg-white/[0.07] px-3.5 py-2.5 ring-1 ring-white/10">
                                <i class="fas fa-file-lines text-yellow-400"></i>
                                <span>{{ $d }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        {{-- Contact / CTA Strip --}}
        <div class="mt-10 flex flex-col items-center justify-between gap-6 rounded-[2rem] bg-white p-7 text-center shadow-lg shadow-brand/10 ring-1 ring-brand/10 sm:flex-row sm:p-9 sm:text-left">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-yellow-600">Recruitment Desk</p>
                <h2 class="mt-1 text-xl font-extrabold text-brand sm:text-2xl">Send your resume or ask a question</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Email: <a href="mailto:{{ $email }}" class="font-bold text-brand hover:underline break-all">{{ $email }}</a>
                    <span class="mx-2 text-slate-300">|</span>
                    Phone: <a href="tel:{{ str_replace(' ', '', $phone) }}" class="font-bold text-brand hover:underline">{{ $phone }}</a>
                </p>
            </div>
            <div class="flex flex-wrap justify-center gap-3 shrink-0">
                <button type="button" onclick="openEnquiryForm()"
                    class="inline-flex items-center gap-2 rounded-full bg-brand px-6 py-3 text-xs font-extrabold uppercase tracking-wider text-white shadow-md transition hover:bg-yellow-400 hover:text-brand">
                    <i class="fas fa-file-pen"></i> Enquiry Now
                </button>
                <a href="{{ url('/contact') }}"
                    class="inline-flex items-center gap-2 rounded-full border-2 border-brand px-6 py-2.5 text-xs font-extrabold uppercase tracking-wider text-brand transition hover:bg-brand hover:text-white">
                    <i class="fas fa-phone"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Online application modal --}}
<div id="applyModal" class="fixed inset-0 z-[9998] {{ $applyFailed ? 'flex' : 'hidden' }} items-center justify-center overflow-y-auto bg-brand-dark/70 p-4 backdrop-blur-md">
    <div class="relative my-auto max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-[2rem] bg-white p-6 shadow-2xl sm:p-9">
        <button id="closeApply" type="button" aria-label="Close"
            class="absolute right-5 top-5 flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:rotate-90 hover:bg-yellow-400 hover:text-brand">
            <i class="fas fa-times"></i>
        </button>

        <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-yellow-600">Online Application</p>
        <h3 class="mt-1 pr-10 text-2xl font-extrabold text-brand">Apply for <span id="jobTitle">{{ old('position') }}</span></h3>

        @if ($applyFailed)
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('career.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            <input type="hidden" id="positionInput" name="position" value="{{ old('position') }}">

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">Full Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required maxlength="255" class="{{ $modalInput }}">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required maxlength="255" class="{{ $modalInput }}">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">Phone Number <span class="text-red-500">*</span></label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="10-digit mobile number" required maxlength="15" inputmode="numeric" class="{{ $modalInput }}">
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">Upload Resume (PDF/DOC, max 5 MB) <span class="text-red-500">*</span></label>
                <input type="file" name="resume" accept=".pdf,.doc,.docx" required class="{{ $modalInput }}">
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600">Cover Letter / Note</label>
                <textarea name="cover" rows="4" placeholder="Briefly tell us about your teaching experience or qualifications..." class="{{ $modalInput }}">{{ old('cover') }}</textarea>
            </div>

            <div class="pt-2 text-right">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand px-8 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-brand/25 transition hover:bg-yellow-400 hover:text-brand sm:w-auto">
                    <i class="fas fa-paper-plane text-xs"></i> Submit Application
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById("applyModal");
        const show = (on) => {
            modal.classList.toggle("hidden", !on);
            modal.classList.toggle("flex", on);
            document.body.style.overflow = on ? "hidden" : "";
        };
        document.querySelectorAll(".applyBtn").forEach(btn => btn.addEventListener("click", () => {
            document.getElementById("jobTitle").textContent = btn.dataset.position;
            document.getElementById("positionInput").value = btn.dataset.position;
            show(true);
        }));
        document.getElementById("closeApply").addEventListener("click", () => show(false));
        modal.addEventListener("click", (e) => { if (e.target === modal) show(false); });
        document.addEventListener("keydown", (e) => { if (e.key === "Escape" && !modal.classList.contains("hidden")) show(false); });
    })();
</script>
