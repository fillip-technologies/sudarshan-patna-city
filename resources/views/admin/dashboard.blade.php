@extends('admin.include.layout')

@section('title', 'Dashboard')

{{--
    Admin dashboard: totals (with "last 7 days") and the 5 latest entries of each form.
    Data comes from the dashboard route in routes/admin.php.
    Enquiry = enenquiries table, Feedback = feedbacks, Career applications = careers, open jobs = career_openings.
--}}
@section('content')
@php
    $cards = [
        ['Enquiries', $stats['enquiries'], 'fa-clipboard-list', url('list/enquiry')],
        ['Feedback', $stats['feedback'], 'fa-comment-dots', route('admin.feedback.index')],
        ['Job Applications', $stats['careers'], 'fa-file-signature', url('career/list')],
    ];
    $ratingOrder = \App\Models\Feedback::SATISFACTION;
    $ratingTotal = max(1, $ratings->sum());
    $ratingColor = ['Excellent' => 'bg-green-500', 'Very Good' => 'bg-emerald-400', 'Good' => 'bg-brand', 'Average' => 'bg-yellow-400', 'Poor' => 'bg-red-500'];
    $th = 'px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-gray-500';
    $td = 'px-4 py-3 border-t border-gray-100';
@endphp

<div class="space-y-6">

    {{-- Welcome strip --}}
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl bg-brand p-6 text-white shadow">
        <div>
            <h1 class="text-2xl font-bold">Welcome to the Admin Panel</h1>
            <p class="mt-1 text-white/80">Here is what came in through the website forms.</p>
        </div>
        <p class="text-sm text-white/80"><i class="far fa-calendar mr-1 text-yellow-400"></i>{{ now()->format('l, d M Y') }}</p>
    </div>

    {{-- Totals --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as [$label, $s, $fa, $href])
            <a href="{{ $href }}" class="block rounded-xl border-l-4 border-brand bg-white p-6 shadow transition hover:-translate-y-0.5 hover:shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-gray-500">{{ $label }}</p>
                        <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $s['total'] }}</h3>
                    </div>
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-brand/10 text-xl text-brand"><i class="fas {{ $fa }}"></i></span>
                </div>
                <p class="mt-4 text-sm">
                    <span class="font-semibold {{ $s['week'] ? 'text-green-600' : 'text-gray-400' }}">+{{ $s['week'] }}</span>
                    <span class="text-gray-500">in the last 7 days</span>
                </p>
            </a>
        @endforeach

        <a href="{{ route('admin.career-openings.index') }}" class="block rounded-xl border-l-4 border-yellow-400 bg-white p-6 shadow transition hover:-translate-y-0.5 hover:shadow-lg">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-gray-500">Open Jobs</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-800">{{ $openJobs }}</h3>
                </div>
                <span class="flex h-12 w-12 items-center justify-center rounded-full bg-yellow-400/20 text-xl text-yellow-500"><i class="fas fa-user-tie"></i></span>
            </div>
            <p class="mt-4 text-sm text-gray-500">Shown on the Careers page</p>
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Latest enquiries --}}
        <div class="rounded-xl bg-white shadow xl:col-span-2">
            <div class="flex items-center justify-between p-5">
                <h2 class="text-lg font-semibold text-gray-800"><i class="fas fa-clipboard-list mr-2 text-brand"></i>Latest Enquiries</h2>
                <a href="{{ url('list/enquiry') }}" class="text-sm font-medium text-brand hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50"><tr>
                        <th class="{{ $th }}">Student</th><th class="{{ $th }}">Class</th><th class="{{ $th }}">Mobile</th><th class="{{ $th }}">Location</th><th class="{{ $th }}">Date</th>
                    </tr></thead>
                    <tbody>
                        @forelse ($enquiries as $e)
                            <tr class="hover:bg-gray-50">
                                <td class="{{ $td }} font-medium text-gray-800">{{ $e->student_name }}</td>
                                <td class="{{ $td }}">{{ $e->class }}</td>
                                <td class="{{ $td }}"><a href="tel:{{ $e->mobile_number }}" class="text-brand hover:underline">{{ $e->mobile_number }}</a></td>
                                <td class="{{ $td }}">{{ $e->current_location }}</td>
                                <td class="{{ $td }} whitespace-nowrap text-gray-500">{{ $e->created_at?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="{{ $td }} py-6 text-center text-gray-400">No enquiries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Feedback ratings --}}
        <div class="rounded-xl bg-white p-5 shadow">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-800"><i class="fas fa-star mr-2 text-yellow-400"></i>Feedback Ratings</h2>
                <span class="text-sm text-gray-500">{{ $ratings->sum() }} total</span>
            </div>
            <div class="mt-5 space-y-4">
                @foreach ($ratingOrder as $r)
                    @php $n = $ratings[$r] ?? 0; @endphp
                    <div>
                        <div class="flex justify-between text-sm"><span class="text-gray-700">{{ $r }}</span><span class="font-semibold text-gray-800">{{ $n }}</span></div>
                        <div class="mt-1 h-2 rounded-full bg-gray-100">
                            <div class="h-2 rounded-full {{ $ratingColor[$r] ?? 'bg-brand' }}" style="width: {{ round($n / $ratingTotal * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Latest feedback --}}
        <div class="rounded-xl bg-white shadow xl:col-span-2">
            <div class="flex items-center justify-between p-5">
                <h2 class="text-lg font-semibold text-gray-800"><i class="fas fa-comment-dots mr-2 text-brand"></i>Latest Feedback</h2>
                <a href="{{ route('admin.feedback.index') }}" class="text-sm font-medium text-brand hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50"><tr>
                        <th class="{{ $th }}">Name</th><th class="{{ $th }}">You Are</th><th class="{{ $th }}">Type</th><th class="{{ $th }}">Area</th><th class="{{ $th }}">Rating</th><th class="{{ $th }}">Date</th>
                    </tr></thead>
                    <tbody>
                        @forelse ($feedbacks as $f)
                            <tr class="hover:bg-gray-50">
                                <td class="{{ $td }} font-medium text-gray-800">{{ $f->name }}</td>
                                <td class="{{ $td }}">{{ $f->you_are }}</td>
                                <td class="{{ $td }}">{{ $f->feedback_type }}</td>
                                <td class="{{ $td }}">{{ $f->area }}</td>
                                <td class="{{ $td }}"><span class="rounded px-2 py-0.5 text-xs font-semibold text-white {{ $ratingColor[$f->satisfaction] ?? 'bg-gray-400' }}">{{ $f->satisfaction }}</span></td>
                                <td class="{{ $td }} whitespace-nowrap text-gray-500">{{ $f->created_at?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="{{ $td }} py-6 text-center text-gray-400">No feedback yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Latest job applications --}}
        <div class="rounded-xl bg-white shadow">
            <div class="flex items-center justify-between p-5">
                <h2 class="text-lg font-semibold text-gray-800"><i class="fas fa-file-signature mr-2 text-brand"></i>Job Applications</h2>
                <a href="{{ url('career/list') }}" class="text-sm font-medium text-brand hover:underline">View all</a>
            </div>
            <ul>
                @forelse ($careers as $c)
                    <li class="flex items-center justify-between gap-3 border-t border-gray-100 px-5 py-3">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-gray-800">{{ $c->name }}</p>
                            <p class="truncate text-xs text-gray-500">{{ $c->email }} · {{ $c->phone }}</p>
                        </div>
                        @if ($c->resume)
                            <a href="{{ asset($c->resume) }}" target="_blank" class="shrink-0 rounded bg-brand/10 px-2 py-1 text-xs font-semibold text-brand hover:bg-brand hover:text-white">
                                <i class="fas fa-file-arrow-down mr-1"></i>Resume
                            </a>
                        @endif
                    </li>
                @empty
                    <li class="border-t border-gray-100 px-5 py-6 text-center text-sm text-gray-400">No applications yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
