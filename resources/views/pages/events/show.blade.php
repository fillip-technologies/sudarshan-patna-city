{{--
    Single Event detail page (/events/{id}). Dynamic: reads SchoolEvent (Admin > Manage Recent Events).
    Sidebar lists other recent events. Unknown id -> 404.
--}}
@extends('layouts.app')

@use('Illuminate\Support\Str')
@use('Illuminate\Support\Carbon')

@php
    $event = \App\Models\SchoolEvent::find($id);
    abort_if(! $event, 404);

    $date = $event->published_on ? Carbon::parse($event->published_on) : null;
    $img = $event->slider_img && is_file(public_path($event->slider_img))
        ? asset($event->slider_img)
        : asset('sudharsan-city-image/science-exhibition.jpg');

    $others = \App\Models\SchoolEvent::where('id', '!=', $event->id)
        ->orderByDesc('published_on')
        ->orderByDesc('id')
        ->limit(5)
        ->get();
@endphp

@section('title', Str::limit($event->title, 60) . ' | Recent Events | Sudarshan Central School, Patna City')
@section('meta_description', Str::limit(strip_tags((string) $event->description), 155))

@section('content')
    <x-layout.nav page="Recent Events" banner="/sudharsan-city-image/school-assembly-group.jpg" />

    <section class="w-full bg-[#F5F8FD] py-12 md:py-16">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_20rem]">

            {{-- Full Event Article --}}
            <article class="min-w-0 overflow-hidden rounded-[2rem] bg-white shadow-lg shadow-brand/10 ring-1 ring-brand/10">
                <div class="relative aspect-[16/9] w-full bg-slate-200">
                    <img src="{{ $img }}" alt="{{ $event->title }}" class="h-full w-full object-cover">
                    @if ($date)
                        <span class="absolute left-5 top-5 inline-flex items-center gap-2 rounded-full bg-yellow-400 px-4 py-1.5 text-xs font-extrabold uppercase tracking-wider text-brand shadow-lg">
                            <i class="fas fa-calendar-day"></i>
                            {{ $date->format('d F Y') }}
                        </span>
                    @endif
                </div>

                <div class="p-6 sm:p-9">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-yellow-600">School Event</p>
                    <h1 class="mt-2 text-2xl font-extrabold leading-tight text-brand sm:text-3xl">{{ $event->title }}</h1>
                    <span class="mt-3 block h-1 w-14 rounded-full bg-yellow-400"></span>

                    <div class="mt-6 space-y-4 text-base leading-8 text-slate-700">
                        {!! nl2br(e($event->description)) !!}
                    </div>

                    <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-6">
                        <a href="{{ url('events') }}"
                            class="inline-flex items-center gap-2 rounded-full bg-brand px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-yellow-400 hover:text-brand">
                            <i class="fas fa-arrow-left text-xs"></i> All Events
                        </a>
                        <a href="{{ url('/') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-5 py-3 text-sm font-bold text-brand transition hover:border-brand hover:bg-[#F5F8FD]">
                            Back to Home
                        </a>
                    </div>
                </div>
            </article>

            {{-- Sidebar: Other Events --}}
            <aside class="h-fit overflow-hidden rounded-[1.75rem] bg-white shadow-lg shadow-brand/10 ring-1 ring-brand/10">
                <div class="bg-brand px-5 py-4 text-white">
                    <h2 class="text-sm font-extrabold uppercase tracking-wider">More Recent Events</h2>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse ($others as $item)
                        @php
                            $otherDate = $item->published_on ? Carbon::parse($item->published_on)->format('d M Y') : null;
                        @endphp
                        <a href="{{ url('events/' . $item->id) }}" class="group flex items-start gap-3 px-5 py-4 transition hover:bg-[#F5F8FD]">
                            <span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-yellow-400/25 text-xs text-brand">
                                <i class="fas fa-calendar-check"></i>
                            </span>
                            <div class="min-w-0">
                                @if ($otherDate)
                                    <span class="block text-[11px] font-bold text-yellow-600">{{ $otherDate }}</span>
                                @endif
                                <p class="mt-0.5 line-clamp-2 text-sm font-bold text-slate-800 transition group-hover:text-brand">
                                    {{ $item->title }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <p class="px-5 py-6 text-sm text-slate-500">No other events right now.</p>
                    @endforelse
                </div>
            </aside>

        </div>
    </section>
@endsection
