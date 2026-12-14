{{--
    All Recent Events (/events). Dynamic: reads from SchoolEvent (Admin > Manage Recent Events),
    ordered newest first. Each card opens /events/{id}.
    Master Poppins font, brand blue #00327b / brand-dark / yellow-400 / white.
--}}
@extends('layouts.app')

@use('Illuminate\Support\Str')
@use('Illuminate\Support\Carbon')

@php
    $events = \App\Models\SchoolEvent::orderByDesc('published_on')
        ->orderByDesc('id')
        ->get();
@endphp

@section('title', 'Recent Events | Sudarshan Central School, Patna City')
@section('meta_description', 'Recent school events, celebrations, exhibitions and activities at Sudarshan Central School, Patna City.')

@section('content')
    <x-layout.nav page="Recent Events" banner="/sudharsan-city-image/school-assembly-group.jpg" />

    <section class="relative w-full overflow-hidden bg-[#F5F8FD] py-14 md:py-20">
        <div class="pointer-events-none absolute -left-24 top-0 h-72 w-72 rounded-full bg-yellow-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-brand/5 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col items-center justify-between gap-6 text-center md:flex-row md:items-end md:text-left">
                <div class="max-w-2xl">
                    <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                        <span class="h-0.5 w-8 bg-yellow-400"></span>
                        Campus Life &amp; Celebrations
                        <span class="h-0.5 w-8 bg-yellow-400 md:hidden"></span>
                    </p>
                    <h1 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">Recent Events</h1>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-600 md:text-base">
                        Highlights from academic exhibitions, cultural programmes, sports meets and school celebrations.
                    </p>
                </div>

                <a href="{{ url('notices') }}"
                    class="inline-flex shrink-0 items-center gap-2 rounded-full bg-white px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-brand shadow-sm ring-1 ring-brand/15 transition hover:bg-brand hover:text-white">
                    <i class="fas fa-bullhorn text-yellow-500"></i> View Notices
                </a>
            </div>

            {{-- Events Grid --}}
            @if ($events->isEmpty())
                <div class="mt-10 rounded-[2rem] border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500 shadow-sm">
                    <i class="fas fa-calendar-days mb-3 text-4xl text-slate-300"></i>
                    <p class="font-medium">No recent events available right now. Check back soon!</p>
                </div>
            @else
                <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($events as $event)
                        @php
                            $date = $event->published_on ? Carbon::parse($event->published_on) : null;
                            $img = $event->slider_img && is_file(public_path($event->slider_img))
                                ? asset($event->slider_img)
                                : asset('sudharsan-city-image/science-exhibition.jpg');
                            $summary = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $event->description))));
                        @endphp
                        <a href="{{ url('events/' . $event->id) }}"
                            class="group flex flex-col overflow-hidden rounded-[1.75rem] bg-white shadow-lg shadow-brand/10 ring-1 ring-brand/10 transition duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-brand/20">

                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-200">
                                <img src="{{ $img }}" alt="{{ $event->title }}" loading="lazy"
                                    class="absolute inset-0 h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105">
                                <span class="absolute inset-0 bg-gradient-to-t from-brand-dark/50 via-transparent to-transparent"></span>

                                @if ($date)
                                    <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-yellow-400 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-brand shadow-md">
                                        <i class="fas fa-calendar-day text-[10px]"></i>
                                        {{ $date->format('d M Y') }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col justify-between p-6">
                                <div>
                                    <h2 class="text-xl font-extrabold leading-snug text-brand transition group-hover:text-brand-dark">
                                        {{ $event->title }}
                                    </h2>
                                    <span class="mt-2.5 block h-0.5 w-10 rounded-full bg-yellow-400 transition-all duration-300 group-hover:w-16"></span>
                                    <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-slate-600">
                                        {{ Str::limit($summary, 160) }}
                                    </p>
                                </div>

                                <span class="mt-5 inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-brand">
                                    Read More
                                    <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#F5F8FD] text-[10px] text-brand transition group-hover:bg-yellow-400">
                                        <i class="fas fa-arrow-right"></i>
                                    </span>
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
