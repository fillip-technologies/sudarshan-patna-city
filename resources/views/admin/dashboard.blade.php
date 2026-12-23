@extends('admin.include.layout')

@section('title', 'Dashboard')

{{--
    Admin dashboard: totals (with "last 7 days") and the 5 latest entries of each form.
    Data comes from the dashboard route in routes/admin.php.
--}}
@section('content')
@php
    $cards = [
        ['Enquiries', $stats['enquiries'], 'fa-clipboard-list', url('list/enquiry'), 'bg-brand/10 text-brand', 'border-brand'],
        ['Feedback', $stats['feedback'], 'fa-comment-dots', route('admin.feedback.index'), 'bg-emerald-50 text-emerald-600', 'border-emerald-500'],
        ['Job Applications', $stats['careers'], 'fa-file-signature', url('career/list'), 'bg-sky-50 text-sky-600', 'border-sky-500'],
    ];
    $quickLinks = [
        ['Add Notice', route('admin.notice.create'), 'fa-bullhorn'],
        ['Add Event', route('admin.event.create'), 'fa-calendar-plus'],
        ['Add Media Coverage', route('admin.media-coverage.create'), 'fa-newspaper'],
        ['Add Gallery', route('admin.gallery.create'), 'fa-images'],
        ['Registrations', route('admin.registrations.index'), 'fa-user-plus'],
        ['Hero Video', route('admin.slider.index'), 'fa-video'],
    ];
    $ratingOrder = \App\Models\Feedback::SATISFACTION;
    $ratingTotal = max(1, $ratings->sum());
    $ratingColor = [
        'Excellent' => 'bg-emerald-500',
        'Very Good' => 'bg-teal-400',
        'Good'      => 'bg-brand',
        'Average'   => 'bg-yellow-400',
        'Poor'      => 'bg-red-500',
    ];
    $th = 'px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400';
    $td = 'px-5 py-3.5 border-t border-slate-100 text-slate-700';
@endphp

<div class="mx-auto max-w-7xl space-y-6">

    {{-- Welcome card + quick actions (redesigned 2026-12-16) --}}
    @php
        $hour = (int) now()->format('G');
        $greet = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    @endphp
    <div class="grid gap-5 lg:grid-cols-[1.3fr_1fr]">
        <div class="relative overflow-hidden rounded-3xl border border-slate-200/80 bg-white p-6 sm:p-7">
            <span class="pointer-events-none absolute -right-10 -top-16 h-48 w-48 rounded-full bg-brand/10 blur-2xl"></span>
            <span class="pointer-events-none absolute -bottom-20 right-24 h-40 w-40 rounded-full bg-yellow-400/20 blur-2xl"></span>
            <div class="relative">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-light px-3 py-1 text-[11px] font-semibold text-brand">
                    <i class="far fa-calendar text-[10px]"></i>{{ now()->format('l, d F Y') }}
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-[1.7rem]">
                    {{ $greet }}, {{ \Illuminate\Support\Str::of(auth()->user()->name ?? 'Admin')->before(' ') }}
                </h1>
                <p class="mt-1.5 max-w-lg text-sm leading-relaxed text-slate-500">
                    Here is what is happening on the {{ config('school.full_name') }} website: new enquiries, feedback and job applications.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-2 xl:grid-cols-3">
            @foreach ($quickLinks as [$label, $href, $icon])
                <a href="{{ $href }}"
                    class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-4 transition hover:-translate-y-0.5 hover:border-brand/40 hover:shadow-lg hover:shadow-brand/10">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-light text-sm text-brand transition group-hover:bg-brand group-hover:text-white">
                        <i class="fas {{ $icon }}"></i>
                    </span>
                    <span class="mt-3 flex items-center justify-between text-[13px] font-semibold text-slate-700 group-hover:text-brand">
                        {{ $label }}
                        <i class="fas fa-arrow-right text-[10px] opacity-0 transition group-hover:translate-x-0.5 group-hover:opacity-100"></i>
                    </span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- KPI Stat Cards --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as [$label, $s, $fa, $href, $iconBg, $borderAccent])
            <a href="{{ $href }}"
                class="stat-card group block rounded-2xl border border-slate-200/80 bg-white p-5 transition duration-300">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[13px] font-medium text-slate-500">{{ $label }}</p>
                        <h3 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $s['total'] }}</h3>
                    </div>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $iconBg }} text-lg transition group-hover:scale-110">
                        <i class="fas {{ $fa }}"></i>
                    </span>
                </div>
                <div class="mt-4 flex items-center justify-between text-xs">
                    <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 font-bold {{ $s['week'] ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-400' }}">
                        +{{ $s['week'] }} this week
                    </span>
                    <span class="font-semibold text-brand opacity-0 transition group-hover:opacity-100">
                        View <i class="fas fa-arrow-right ml-0.5 text-[10px]"></i>
                    </span>
                </div>
            </a>
        @endforeach

        <a href="{{ route('admin.career-openings.index') }}"
            class="stat-card group block rounded-2xl border border-slate-200/80 bg-white p-5 transition duration-300">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[13px] font-medium text-slate-500">Open Jobs</p>
                    <h3 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">{{ $openJobs }}</h3>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-yellow-400/20 text-lg text-yellow-600 transition group-hover:scale-110">
                    <i class="fas fa-user-tie"></i>
                </span>
            </div>
            <div class="mt-4 flex items-center justify-between text-xs">
                <span class="inline-flex items-center gap-1 rounded-full bg-yellow-50 px-2.5 py-0.5 font-bold text-yellow-700">
                    Live on Careers
                </span>
                <span class="font-semibold text-brand opacity-0 transition group-hover:opacity-100">
                    Manage <i class="fas fa-arrow-right ml-0.5 text-[10px]"></i>
                </span>
            </div>
        </a>
    </div>

    {{-- Media Coverage --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h2 class="flex items-center gap-2.5 text-[15px] font-bold text-slate-900">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-brand/10 text-xs text-brand"><i class="fas fa-newspaper"></i></span>
                Media Coverage
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-500">{{ $mediaCount }}</span>
            </h2>
            <a href="{{ route('admin.media-coverage.index') }}"
                class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-brand hover:text-brand">Manage</a>
        </div>
        @if ($latestMedia->isEmpty())
            <p class="px-6 py-8 text-center text-sm text-slate-400">No newspaper clippings yet.</p>
        @else
            <div class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($latestMedia as $m)
                    <a href="{{ route('admin.media-coverage.edit', $m) }}" class="flex items-center gap-3 rounded-xl border border-slate-100 p-2.5 transition hover:border-brand/40">
                        <img src="{{ asset($m->image) }}" alt="" class="h-14 w-16 shrink-0 rounded-lg bg-slate-100 object-cover object-top">
                        <span class="min-w-0">
                            <span class="line-clamp-2 text-[13px] font-semibold leading-snug text-slate-800">{{ $m->title }}</span>
                            @if ($m->newspaper)<span class="mt-0.5 block truncate text-xs text-slate-500">{{ $m->newspaper }}</span>@endif
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Tables & Analytics Grid --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Latest Enquiries --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="flex items-center gap-2.5 text-[15px] font-bold text-slate-900">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-brand/10 text-xs text-brand">
                        <i class="fas fa-clipboard-list"></i>
                    </span>
                    Latest Enquiries
                </h2>
                <a href="{{ url('list/enquiry') }}"
                    class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-brand hover:text-brand">
                    View all
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="{{ $th }}">Student</th>
                            <th class="{{ $th }}">Class</th>
                            <th class="{{ $th }}">Mobile</th>
                            <th class="{{ $th }}">Location</th>
                            <th class="{{ $th }}">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($enquiries as $e)
                            <tr class="transition hover:bg-[#F5F8FD]/60">
                                <td class="{{ $td }} font-semibold text-slate-800">{{ $e->student_name }}</td>
                                <td class="{{ $td }}">{{ $e->class }}</td>
                                <td class="{{ $td }}">
                                    <a href="tel:{{ $e->mobile_number }}" class="font-semibold text-brand hover:underline">{{ $e->mobile_number }}</a>
                                </td>
                                <td class="{{ $td }}">{{ $e->current_location }}</td>
                                <td class="{{ $td }} whitespace-nowrap text-xs text-slate-400">{{ $e->created_at?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="{{ $td }} py-8 text-center text-slate-400">No enquiries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Feedback Ratings --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h2 class="flex items-center gap-2.5 text-[15px] font-bold text-slate-900">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-yellow-400/20 text-xs text-yellow-600">
                        <i class="fas fa-star"></i>
                    </span>
                    Feedback Ratings
                </h2>
                <span class="rounded-full bg-[#F5F8FD] px-3 py-1 text-xs font-bold text-slate-600">{{ $ratings->sum() }} total</span>
            </div>
            <div class="mt-5 space-y-4">
                @foreach ($ratingOrder as $r)
                    @php
                        $n = $ratings[$r] ?? 0;
                        $pct = round($n / $ratingTotal * 100);
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-slate-600">{{ $r }}</span>
                            <span class="text-slate-800">{{ $n }} <span class="text-slate-400">({{ $pct }}%)</span></span>
                        </div>
                        <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $ratingColor[$r] ?? 'bg-brand' }} transition-all duration-500" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Latest Feedback --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="flex items-center gap-2.5 text-[15px] font-bold text-slate-900">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-50 text-xs text-emerald-600">
                        <i class="fas fa-comment-dots"></i>
                    </span>
                    Latest Feedback
                </h2>
                <a href="{{ route('admin.feedback.index') }}"
                    class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-brand hover:text-brand">
                    View all
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50/80">
                        <tr>
                            <th class="{{ $th }}">Name</th>
                            <th class="{{ $th }}">You Are</th>
                            <th class="{{ $th }}">Type</th>
                            <th class="{{ $th }}">Area</th>
                            <th class="{{ $th }}">Rating</th>
                            <th class="{{ $th }}">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($feedbacks as $f)
                            <tr class="transition hover:bg-[#F5F8FD]/60">
                                <td class="{{ $td }} font-semibold text-slate-800">{{ $f->name }}</td>
                                <td class="{{ $td }}">{{ $f->you_are }}</td>
                                <td class="{{ $td }}">{{ $f->feedback_type }}</td>
                                <td class="{{ $td }}">{{ $f->area }}</td>
                                <td class="{{ $td }}">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-bold text-white {{ $ratingColor[$f->satisfaction] ?? 'bg-slate-400' }}">
                                        {{ $f->satisfaction }}
                                    </span>
                                </td>
                                <td class="{{ $td }} whitespace-nowrap text-xs text-slate-400">{{ $f->created_at?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="{{ $td }} py-8 text-center text-slate-400">No feedback yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Latest Job Applications --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white">
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <h2 class="flex items-center gap-2.5 text-[15px] font-bold text-slate-900">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-50 text-xs text-sky-600">
                        <i class="fas fa-file-signature"></i>
                    </span>
                    Job Applications
                </h2>
                <a href="{{ url('career/list') }}"
                    class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-brand hover:text-brand">
                    View all
                </a>
            </div>
            <ul class="divide-y divide-slate-100">
                @forelse ($careers as $c)
                    <li class="flex items-center justify-between gap-3 px-6 py-3.5 transition hover:bg-[#F5F8FD]/60">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $c->name }}</p>
                            <p class="truncate text-xs text-slate-400">{{ $c->email }} &middot; {{ $c->phone }}</p>
                        </div>
                        @if ($c->resume)
                            <a href="{{ asset($c->resume) }}" target="_blank"
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-brand/10 px-3 py-1.5 text-xs font-bold text-brand transition hover:bg-brand hover:text-white">
                                <i class="fas fa-file-arrow-down text-[11px]"></i>Resume
                            </a>
                        @endif
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-sm text-slate-400">No applications yet.</li>
                @endforelse
            </ul>
        </div>

    </div>
</div>
@endsection
