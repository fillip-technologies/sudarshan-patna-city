{{--
    Feedback page (/feedback) — v3 UI & Patna City details (2026-12-14).
    Posts to route('feedback.store') (FeedbackController@store), saved in `feedbacks` table,
    and listed in Admin > Feedback (/admin/feedback) with Excel export and delete.
    Master Poppins font, brand blue (#00327b / brand-dark) + yellow-400 + white on #F5F8FD.
--}}
@extends('layouts.app')

@section('title', 'Feedback | ' . config('school.full_name'))
@section('meta_description', 'Share your feedback, suggestions, or appreciation with ' . config('school.full_name') . '. We value our parent-school partnership.')

@section('content')
@php
    use App\Models\Feedback;

    $field = 'w-full rounded-xl border-2 border-slate-200 bg-slate-50/70 px-4 py-3 text-sm font-medium text-slate-800 placeholder-slate-400 outline-none transition focus:border-brand focus:bg-white focus:ring-4 focus:ring-brand/10';
    $label = 'mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-600';
    $bad = fn ($k) => $errors->has($k) ? 'border-red-400 bg-red-50/60 focus:border-red-500 focus:ring-red-200' : '';
    $err = fn ($k) => $errors->first($k);

    $ratingMeta = [
        'Excellent' => ['fa-face-laugh-beam', 'text-emerald-600'],
        'Very Good' => ['fa-face-smile-beam', 'text-green-600'],
        'Good'      => ['fa-face-smile', 'text-brand'],
        'Average'   => ['fa-face-meh', 'text-amber-600'],
        'Poor'      => ['fa-face-frown', 'text-red-600'],
    ];
@endphp

<x-layout.nav page="Feedback" banner="/sudharsan-city-image/school-assembly-group.jpg" />

<section id="feedback-form" class="relative w-full scroll-mt-24 overflow-hidden bg-[#F5F8FD] py-14 md:py-20">
    <span class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-yellow-400/10 blur-3xl"></span>
    <span class="pointer-events-none absolute -right-24 bottom-10 h-80 w-80 rounded-full bg-brand/5 blur-3xl"></span>

    <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        {{-- Section Heading --}}
        <div class="mx-auto max-w-2xl text-center">
            <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                <span class="h-0.5 w-8 bg-yellow-400"></span>
                We Value Your Opinion
                <span class="h-0.5 w-8 bg-yellow-400"></span>
            </p>
            <h1 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">Share Your Feedback</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600 md:text-base">
                Your insights help us strengthen academics, campus facilities, and our parent–school partnership at {{ config('school.full_name') }}.
            </p>
        </div>

        <div class="mt-10 grid items-start gap-8 lg:grid-cols-[20rem_1fr]">

            {{-- Left Column: Partnership & Direct Contact --}}
            <aside class="space-y-5 lg:sticky lg:top-24">
                <div class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand via-brand to-brand-dark p-7 text-white shadow-xl shadow-brand/20">
                    <span class="pointer-events-none absolute -right-14 -top-14 h-44 w-44 rounded-full bg-yellow-400/15"></span>
                    <span class="pointer-events-none absolute -bottom-16 -left-12 h-48 w-48 rounded-full bg-white/5"></span>

                    <div class="relative">
                        <span class="inline-flex items-center gap-2 rounded-full bg-yellow-400 px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider text-brand">
                            <i class="fas fa-handshake-angle text-[10px]"></i> Parent–School Partnership
                        </span>
                        <h2 class="mt-4 text-2xl font-extrabold leading-snug">Every Voice Matters</h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-blue-100/90">
                            Share appreciation, constructive suggestions, or concerns directly with the school administration.
                        </p>

                        <ul class="mt-6 space-y-3.5 text-sm text-blue-50">
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-yellow-400">
                                    <i class="fas fa-user-shield text-xs"></i>
                                </span>
                                <span>Reviewed directly by school leadership</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-yellow-400">
                                    <i class="fas fa-bolt text-xs"></i>
                                </span>
                                <span>Quick response when follow-up is requested</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-yellow-400">
                                    <i class="fas fa-heart text-xs"></i>
                                </span>
                                <span>Helps us build a better campus every day</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="rounded-[1.75rem] bg-white p-6 shadow-lg shadow-brand/10 ring-1 ring-brand/10">
                    <h3 class="text-xs font-extrabold uppercase tracking-[0.2em] text-yellow-600">Direct Contact</h3>
                    <div class="mt-4 space-y-3.5 text-sm">
                        <a href="tel:{{ str_replace(' ', '', config('school.phone')) }}" class="flex items-center gap-3 font-semibold text-brand hover:underline">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#F5F8FD] text-brand">
                                <i class="fas fa-phone text-xs"></i>
                            </span>
                            {{ config('school.phone') }}
                        </a>
                        <a href="mailto:{{ config('school.email') }}" class="flex items-center gap-3 break-all font-semibold text-brand hover:underline">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#F5F8FD] text-brand">
                                <i class="fas fa-envelope text-xs"></i>
                            </span>
                            {{ config('school.email') }}
                        </a>
                        <div class="flex items-start gap-3 text-xs leading-relaxed text-slate-600">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#F5F8FD] text-brand">
                                <i class="fas fa-location-dot text-xs"></i>
                            </span>
                            <span>{{ config('school.address') }}</span>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Right Column: Feedback Form / Success State --}}
            <div class="min-w-0">
                @if (session('feedback_success'))
                    <div class="mb-6 flex items-start gap-4 rounded-[1.75rem] border border-emerald-200 bg-white p-6 shadow-lg shadow-emerald-900/5">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-500 text-xl text-white shadow-md">
                            <i class="fas fa-circle-check"></i>
                        </span>
                        <div>
                            <h2 class="text-lg font-extrabold text-emerald-800">Thank You for Your Feedback!</h2>
                            <p class="mt-1 text-sm text-emerald-700">{{ session('feedback_success') }}</p>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700 shadow-sm">
                        <p class="flex items-center gap-2 font-bold">
                            <i class="fas fa-circle-exclamation"></i> Please check the highlighted fields:
                        </p>
                        <ul class="mt-2 list-disc space-y-0.5 pl-5 text-xs sm:text-sm">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('feedback.store') }}" method="POST"
                    class="space-y-8 rounded-[2rem] bg-white p-6 shadow-xl shadow-brand/10 ring-1 ring-brand/10 sm:p-8 lg:p-10">
                    @csrf

                    {{-- Step 1: Your Details --}}
                    <fieldset>
                        <legend class="mb-5 flex items-center gap-3 text-base font-extrabold text-brand sm:text-lg">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-yellow-400 text-xs font-black text-brand">1</span>
                            Your Details
                        </legend>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="fb_name" class="{{ $label }}">Full Name <span class="text-red-500">*</span></label>
                                <input id="fb_name" type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required maxlength="255"
                                    class="{{ $field }} {{ $bad('name') }}">
                                @if ($m = $err('name'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>

                            <div>
                                <label for="fb_email" class="{{ $label }}">Email Address <span class="text-red-500">*</span></label>
                                <input id="fb_email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required maxlength="255"
                                    class="{{ $field }} {{ $bad('email') }}">
                                @if ($m = $err('email'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>

                            <div>
                                <label for="fb_phone" class="{{ $label }}">Phone Number <span class="text-red-500">*</span></label>
                                <input id="fb_phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="10-digit mobile number" required maxlength="20" inputmode="numeric"
                                    class="{{ $field }} {{ $bad('phone') }}">
                                @if ($m = $err('phone'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>

                            <div>
                                <label for="fb_you_are" class="{{ $label }}">You Are <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select id="fb_you_are" name="you_are" required class="{{ $field }} {{ $bad('you_are') }} appearance-none pr-10">
                                        <option value="" disabled @selected(! old('you_are'))>Select your role</option>
                                        @foreach (Feedback::YOU_ARE as $opt)
                                            <option value="{{ $opt }}" @selected(old('you_are') === $opt)>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                </div>
                                @if ($m = $err('you_are'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>
                        </div>
                    </fieldset>

                    <hr class="border-slate-100">

                    {{-- Step 2: Category & Satisfaction Rating --}}
                    <fieldset>
                        <legend class="mb-5 flex items-center gap-3 text-base font-extrabold text-brand sm:text-lg">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-yellow-400 text-xs font-black text-brand">2</span>
                            Feedback Category &amp; Rating
                        </legend>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="fb_type" class="{{ $label }}">Feedback Type <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select id="fb_type" name="feedback_type" required class="{{ $field }} {{ $bad('feedback_type') }} appearance-none pr-10">
                                        <option value="" disabled @selected(! old('feedback_type'))>Select feedback type</option>
                                        @foreach (Feedback::TYPES as $opt)
                                            <option value="{{ $opt }}" @selected(old('feedback_type') === $opt)>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                </div>
                                @if ($m = $err('feedback_type'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>

                            <div>
                                <label for="fb_area" class="{{ $label }}">Area of Feedback <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select id="fb_area" name="area" required class="{{ $field }} {{ $bad('area') }} appearance-none pr-10">
                                        <option value="" disabled @selected(! old('area'))>Select area</option>
                                        @foreach (Feedback::AREAS as $opt)
                                            <option value="{{ $opt }}" @selected(old('area') === $opt)>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                    <i class="fas fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                                </div>
                                @if ($m = $err('area'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>
                        </div>

                        <div class="mt-5">
                            <span class="{{ $label }}">Overall Satisfaction <span class="text-red-500">*</span></span>
                            <div class="mt-2 grid grid-cols-2 gap-2.5 sm:grid-cols-5">
                                @foreach (Feedback::SATISFACTION as $opt)
                                    @php [$ico, $icoColor] = $ratingMeta[$opt] ?? ['fa-star', 'text-brand']; @endphp
                                    <label class="cursor-pointer">
                                        <input type="radio" name="satisfaction" value="{{ $opt }}" required @checked(old('satisfaction') === $opt) class="peer sr-only">
                                        <span class="flex flex-col items-center justify-center gap-1.5 rounded-2xl border-2 border-slate-200 bg-slate-50/70 px-3 py-3 text-center text-xs font-bold text-slate-700 transition hover:border-brand/40 hover:bg-white peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white peer-checked:shadow-md peer-checked:[&_.ico]:text-yellow-400">
                                            <i class="fas {{ $ico }} ico text-lg {{ $icoColor }} transition"></i>
                                            <span>{{ $opt }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @if ($m = $err('satisfaction'))<p class="mt-1.5 text-xs text-red-600">{{ $m }}</p>@endif
                        </div>
                    </fieldset>

                    <hr class="border-slate-100">

                    {{-- Step 3: Suggestions & Message --}}
                    <fieldset class="space-y-5">
                        <legend class="mb-5 flex items-center gap-3 text-base font-extrabold text-brand sm:text-lg">
                            <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-yellow-400 text-xs font-black text-brand">3</span>
                            Suggestions &amp; Comments
                        </legend>

                        <div>
                            <label for="fb_suggestions" class="{{ $label }}">Suggestions for Improvement</label>
                            <textarea id="fb_suggestions" name="suggestions" rows="3" placeholder="Share ideas on how we can serve students and parents better..."
                                class="{{ $field }} {{ $bad('suggestions') }}">{{ old('suggestions') }}</textarea>
                            @if ($m = $err('suggestions'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="fb_comments" class="{{ $label }}">Additional Comments or Questions</label>
                                <textarea id="fb_comments" name="comments" rows="3" placeholder="Any specific observation or question..."
                                    class="{{ $field }} {{ $bad('comments') }}">{{ old('comments') }}</textarea>
                                @if ($m = $err('comments'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>

                            <div>
                                <label for="fb_message" class="{{ $label }}">Additional Message (Optional)</label>
                                <textarea id="fb_message" name="message" rows="3" placeholder="Anything else you would like us to know..."
                                    class="{{ $field }} {{ $bad('message') }}">{{ old('message') }}</textarea>
                                @if ($m = $err('message'))<p class="mt-1 text-xs text-red-600">{{ $m }}</p>@endif
                            </div>
                        </div>

                        <div class="space-y-3 rounded-2xl bg-[#F5F8FD] p-4 ring-1 ring-brand/10 sm:p-5">
                            <label class="flex cursor-pointer items-start gap-3 text-sm text-slate-700">
                                <input type="checkbox" name="consent_follow_up" value="1" @checked(old('consent_follow_up'))
                                    class="mt-0.5 h-4 w-4 rounded accent-brand">
                                <span><strong>Consent for Follow-Up:</strong> I would like the school team to contact me regarding this feedback.</span>
                            </label>

                            <label class="flex cursor-pointer items-start gap-3 text-sm text-slate-700">
                                <input type="checkbox" name="agree" value="1" required @checked(old('agree'))
                                    class="mt-0.5 h-4 w-4 rounded accent-brand">
                                <span>I agree that the information provided above is accurate. <span class="text-red-500">*</span></span>
                            </label>
                        </div>
                    </fieldset>

                    <div class="flex flex-col items-center justify-between gap-4 border-t border-slate-100 pt-6 sm:flex-row">
                        <p class="text-xs text-slate-500">
                            <span class="text-red-500">*</span> Required fields
                        </p>
                        <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand px-8 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-brand/25 transition hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand sm:w-auto">
                            <i class="fas fa-paper-plane text-xs"></i> Submit Feedback
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    @if (session('feedback_success') || $errors->any())
        <script>document.addEventListener('DOMContentLoaded', () => document.getElementById('feedback-form').scrollIntoView({ behavior: 'smooth' }));</script>
    @endif
</section>
@endsection
