{{--
    All notices (/notices). Dynamic: reads the notices added in Admin > Notice with type "Vertical"
    (the same ones shown in the homepage Notices list), newest first. Each opens /notices/{id}.
--}}
@extends('layouts.app')

@use('Illuminate\Support\Str')
@use('Illuminate\Support\Carbon')

@php
    $notices = \App\Models\HNews::where('type', 'v')
        ->orderByDesc('id')   // newest added first (notices from the admin have no date)
        ->get();
@endphp

@section('title', 'Notices | Sudarshan Central School, Patna City')
@section('meta_description', 'Latest notices and announcements from Sudarshan Central School, Patna City.')

@section('content')
    <x-layout.nav page="Notices" />
    <x-notices.style title="Notices" />

    <section class="w-full bg-[#F5F8FD] py-12 md:py-16">
        <div class="mx-auto max-w-4xl px-4 sm:px-6">

            <p class="text-sm text-slate-500">
                {{ $notices->count() }} {{ Str::plural('notice', $notices->count()) }}
            </p>

            @forelse ($notices as $notice)
                @php
                    $date = $notice->created_at ? Carbon::parse($notice->created_at) : null;
                    $isNew = $date && $date->gt(now()->subDays(7));
                    $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $notice->notice)))));
                @endphp
                <a href="{{ url('notices/' . $notice->id) }}"
                    class="group mt-4 flex items-start gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-brand/30 hover:shadow-lg sm:gap-5 sm:p-5">

                    <div class="flex h-16 w-16 shrink-0 flex-col items-center justify-center rounded-lg bg-brand text-white">
                        @if ($date)
                            <span class="text-xl font-bold leading-none">{{ $date->format('d') }}</span>
                            <span class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-yellow-300">{{ $date->format('M Y') }}</span>
                        @else
                            <i class="fas fa-bell text-xl"></i>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        @if ($isNew)
                            <span class="mb-1.5 inline-block rounded bg-yellow-400 px-1.5 py-0.5 text-[10px] font-bold uppercase text-brand">New</span>
                        @endif
                        <p class="line-clamp-2 font-semibold leading-relaxed text-slate-800 group-hover:text-brand">{{ Str::limit($text, 220) }}</p>
                        <span class="mt-2 inline-flex items-center gap-2 text-sm font-semibold text-brand">
                            Read More <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                        </span>
                    </div>
                </a>
            @empty
                <div class="mt-6 rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                    <i class="fas fa-bell-slash mb-3 text-3xl text-slate-300"></i>
                    <p>No Recent News Available</p>
                </div>
            @endforelse

        </div>
    </section>
@endsection
