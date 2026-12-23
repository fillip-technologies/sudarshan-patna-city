<!-- Enquiry Modal (redesigned 2026-12-14): split card, grouped fields with floating labels -->
@php
    $field = 'peer w-full rounded-xl border border-slate-200 bg-white px-4 pb-2 pt-6 text-sm font-medium text-slate-800 placeholder-transparent outline-none transition focus:border-brand focus:ring-4 focus:ring-brand/15';
    $label = 'pointer-events-none absolute left-4 top-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-sm peer-placeholder-shown:font-medium peer-placeholder-shown:normal-case peer-placeholder-shown:tracking-normal peer-focus:top-2 peer-focus:text-[11px] peer-focus:font-semibold peer-focus:uppercase peer-focus:tracking-wider peer-focus:text-brand';
    $ico = 'absolute right-4 top-4 text-sm text-slate-300 transition peer-focus:text-brand';
@endphp

<div id="enquiryModal"
    class="{{ $errors->any() && old('form_source') !== 'inline' ? 'flex' : 'hidden' }} fixed inset-0 z-[9998] items-center justify-center overflow-y-auto bg-brand-dark/70 p-3 backdrop-blur-md sm:p-6">

    <div class="relative my-auto w-full max-w-5xl overflow-hidden rounded-[2rem] bg-white shadow-2xl shadow-black/50 lg:grid lg:grid-cols-[2fr_3fr]">

        <!-- Close Button -->
        <button id="closeModal" type="button" aria-label="Close"
            class="absolute right-4 top-4 z-20 flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:rotate-90 hover:bg-yellow-400 hover:text-brand">
            <i class="fas fa-times"></i>
        </button>

        <!-- Info panel -->
        <div class="relative hidden overflow-hidden bg-gradient-to-br from-brand via-brand to-brand-dark p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <span class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-yellow-400/15"></span>
            <span class="pointer-events-none absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-white/5"></span>

            <div class="relative">
                <img src="{{ asset('sudharsan-logo-city.png') }}" alt="Logo" class="h-20 w-20 rounded-2xl bg-white p-1 shadow-lg">
                <p class="mt-8 text-xs font-bold uppercase tracking-[0.25em] text-yellow-400">Admissions Open</p>
                <h2 class="mt-2 text-3xl font-extrabold leading-tight">Begin your child's journey with us</h2>
                <p class="mt-3 text-sm leading-relaxed text-blue-100">Share a few details and our admission team will call you back with everything you need to know.</p>
            </div>

            <ul class="relative mt-8 space-y-4 text-sm">
                <li class="flex items-center gap-3"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-yellow-400"><i class="fas fa-clock"></i></span>Quick response from our office</li>
                <li class="flex items-center gap-3"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-yellow-400"><i class="fas fa-file-lines"></i></span>Guidance on documents &amp; age criteria</li>
                <li class="flex items-center gap-3"><span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/10 text-yellow-400"><i class="fas fa-phone-alt"></i></span><a href="tel:{{ str_replace(' ', '', config('school.phone')) }}" class="hover:underline">{{ config('school.phone') }}</a></li>
            </ul>
        </div>

        <!-- Form -->
        <div class="max-h-[85vh] overflow-y-auto p-6 sm:p-10">
            <div class="flex items-center gap-3 lg:hidden">
                <img src="{{ asset('sudharsan-logo-city.png') }}" alt="Logo" class="h-12 w-12 rounded-xl bg-brand/5 p-0.5">
                <p class="text-xs font-bold uppercase tracking-[0.2em] text-yellow-600">Admissions Open</p>
            </div>
            <h3 class="mt-3 text-2xl font-extrabold text-brand lg:mt-0">Admission Enquiry</h3>
            <p class="mt-1 text-sm text-slate-500">Fields marked * are required.</p>

            <form class="mt-6 space-y-7" action="{{ route('enquery.store') }}" method="POST">
                @csrf

                <!-- Student -->
                <fieldset>
                    <legend class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-yellow-400 text-[11px]">1</span> Student details
                    </legend>
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <div class="relative">
                            <input type="text" id="enq_student" placeholder="Student Name*" name="student_name" value="{{ old('student_name') }}" class="{{ $field }}" />
                            <label for="enq_student" class="{{ $label }}">Student Name*</label>
                            <i class="fas fa-user-graduate {{ $ico }}"></i>
                        </div>
                        <div class="relative">
                            <select name="class" id="classSelect" class="{{ $field }} appearance-none">
                                <option value="" disabled {{ old('class') ? '' : 'selected' }}>Select Class*</option>
                                @foreach (['Pre-Nursery', 'Nursery', 'LKG', 'UKG', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'] as $cls)
                                    <option value="{{ $cls }}" {{ old('class') == $cls ? 'selected' : '' }}>{{ in_array($cls, ['Pre-Nursery', 'Nursery', 'LKG', 'UKG']) ? $cls : 'Class ' . $cls }}</option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down {{ $ico }} pointer-events-none"></i>
                        </div>
                    </div>
                </fieldset>

                <!-- Parents -->
                <fieldset>
                    <legend class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-yellow-400 text-[11px]">2</span> Parent details
                    </legend>
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <div class="relative">
                            <input type="text" id="enq_father" placeholder="Father's Name*" name="father_name" value="{{ old('father_name') }}" class="{{ $field }}" />
                            <label for="enq_father" class="{{ $label }}">Father's Name*</label>
                            <i class="fas fa-user {{ $ico }}"></i>
                        </div>
                        <div class="relative">
                            <input type="text" id="enq_mother" placeholder="Mother's Name*" name="mother_name" value="{{ old('mother_name') }}" class="{{ $field }}" />
                            <label for="enq_mother" class="{{ $label }}">Mother's Name*</label>
                            <i class="fas fa-user {{ $ico }}"></i>
                        </div>
                    </div>
                </fieldset>

                <!-- Contact -->
                <fieldset>
                    <legend class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-brand">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-yellow-400 text-[11px]">3</span> Contact &amp; message
                    </legend>
                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <div class="relative">
                            <input type="tel" id="enq_mobile" placeholder="Mobile Number*" name="mobile_number" value="{{ old('mobile_number') }}" class="{{ $field }}" />
                            <label for="enq_mobile" class="{{ $label }}">Mobile Number*</label>
                            <i class="fas fa-phone-alt {{ $ico }}"></i>
                        </div>
                        <div class="relative">
                            <input type="text" id="enq_loc" placeholder="Current Location*" name="current_location" value="{{ old('current_location') }}" class="{{ $field }}" />
                            <label for="enq_loc" class="{{ $label }}">Current Location*</label>
                            <i class="fas fa-map-marker-alt {{ $ico }}"></i>
                        </div>
                        <div class="relative sm:col-span-2">
                            <textarea id="enq_msg" placeholder="Message*" rows="3" name="message" class="{{ $field }} resize-none">{{ old('message') }}</textarea>
                            <label for="enq_msg" class="{{ $label }}">Message*</label>
                        </div>
                    </div>
                </fieldset>

                <button type="submit"
                    class="group flex w-full items-center justify-center gap-3 rounded-2xl bg-yellow-400 py-4 text-base font-extrabold text-brand shadow-lg shadow-yellow-400/40 transition duration-300 hover:-translate-y-0.5 hover:bg-brand hover:text-white hover:shadow-xl hover:shadow-brand/30 focus:outline-none focus:ring-4 focus:ring-yellow-300">
                    Submit Enquiry
                    <i class="fas fa-paper-plane text-sm transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-0.5"></i>
                </button>
            </form>

            <p class="mt-4 flex items-center justify-center gap-2 text-center text-xs text-slate-400">
                <i class="fas fa-lock"></i>
                We respect your privacy. Your information will not be shared.
            </p>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Open / close the enquiry pop-up from anywhere: onclick="openEnquiryForm()" (e.g. the navbar "Admission Enquiry" button)
    window.openEnquiryForm = function () {
        const modal = document.getElementById("enquiryModal");
        if (!modal) return;
        modal.classList.remove("hidden");
        modal.classList.add("flex");
        document.body.style.overflow = "hidden";
    };
    window.closeEnquiryForm = function () {
        const modal = document.getElementById("enquiryModal");
        if (!modal) return;
        modal.classList.add("hidden");
        modal.classList.remove("flex");
        document.body.style.overflow = "";
    };

    document.addEventListener("DOMContentLoaded", function() {
        const closeModal = document.getElementById("closeModal");
        const modal = document.getElementById("enquiryModal");

        if (closeModal && modal) {
            closeModal.addEventListener("click", window.closeEnquiryForm);
            // click on the dark background or Esc also closes it
            modal.addEventListener("click", (e) => { if (e.target === modal) window.closeEnquiryForm(); });
            document.addEventListener("keydown", (e) => { if (e.key === "Escape" && !modal.classList.contains("hidden")) window.closeEnquiryForm(); });
        }
    });
</script>


@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#00327b',
        });
    </script>
@endif

<!-- SweetAlert: Validation Errors -->
@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops!',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonColor: '#E3342F',
        });
    </script>
@endif
