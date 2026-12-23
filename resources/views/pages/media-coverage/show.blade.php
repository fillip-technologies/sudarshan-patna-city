{{-- One newspaper clipping (/media-coverage/{id}) with a list of other news. Unknown id -> 404. --}}
@extends('layouts.app')

@use('Illuminate\Support\Str')

@php
    $item = \App\Models\MediaCoverage::find($id);
    abort_if(! $item, 404);
    $others = \App\Models\MediaCoverage::where('id', '!=', $item->id)->latest('id')->limit(5)->get();
@endphp

@section('title', Str::limit($item->title, 60) . ' | Media Coverage | Sudarshan Central School, Patna City')
@section('meta_description', Str::limit($item->description ?: $item->title, 155))

@section('content')
    <x-layout.nav page="Media Coverage" banner="/sudharsan-city-image/school-assembly-group.jpg" />

    <section class="w-full bg-[#F5F8FD] py-12 md:py-16">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_21rem] lg:px-8">

            <article class="min-w-0 overflow-hidden rounded-3xl bg-white shadow-lg shadow-brand/10 ring-1 ring-brand/10">
                <div class="p-6 sm:p-9">
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-semibold text-yellow-700">
                        <span><i class="far fa-newspaper mr-1.5"></i>{{ $item->newspaper ?: 'Newspaper Report' }}</span>
                        @if ($item->published_on)
                            <span><i class="far fa-calendar mr-1.5"></i>{{ $item->published_on->format('d F Y') }}</span>
                        @endif
                    </div>
                    <h1 class="mt-3 text-2xl font-bold leading-relaxed text-brand sm:text-3xl sm:leading-relaxed">{{ $item->title }}</h1>
                    <span class="mt-3 block h-1 w-14 rounded-full bg-yellow-400"></span>
                    @if ($item->description)
                        <p class="mt-5 text-base leading-8 text-slate-700">{!! nl2br(e($item->description)) !!}</p>
                    @endif

                    {{-- Clipping: tap to open the original file, so it can be zoomed on a phone --}}
                    <a href="{{ asset($item->image) }}" target="_blank" rel="noopener" class="mt-6 block rounded-2xl border border-slate-200 bg-slate-50 p-2 sm:p-4">
                        <img src="{{ asset($item->image) }}" alt="Newspaper clipping: {{ $item->title }}" class="mx-auto w-full max-w-4xl rounded-lg">
                    </a>
                    <p class="mt-2 text-center text-xs text-slate-500"><i class="fas fa-magnifying-glass-plus mr-1"></i>Tap the clipping to open and zoom it</p>

                    <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-6">
                        <a href="{{ url('media-coverage') }}"
                            class="inline-flex items-center gap-2 rounded-full bg-brand px-6 py-3 text-sm font-bold text-white shadow-md transition hover:bg-yellow-400 hover:text-brand">
                            <i class="fas fa-arrow-left text-xs"></i> All News
                        </a>
                        <a href="{{ url('/') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-5 py-3 text-sm font-bold text-brand transition hover:border-brand hover:bg-[#F5F8FD]">
                            Back to Home
                        </a>
                    </div>
                </div>
            </article>

            @if ($others->isNotEmpty())
                <aside class="h-fit overflow-hidden rounded-3xl bg-white shadow-lg shadow-brand/10 ring-1 ring-brand/10">
                    <h2 class="border-b-2 border-yellow-400 bg-brand px-5 py-4 text-sm font-bold uppercase tracking-wider text-white">More News</h2>
                    <div class="divide-y divide-slate-100">
                        @foreach ($others as $other)
                            <a href="{{ url('media-coverage/' . $other->id) }}" class="group flex items-center gap-3 px-4 py-3.5 transition hover:bg-[#F5F8FD]">
                                <img src="{{ asset($other->image) }}" alt="" loading="lazy" class="h-16 w-20 shrink-0 rounded-lg bg-slate-100 object-cover object-top ring-1 ring-slate-200">
                                <span class="min-w-0">
                                    @if ($other->newspaper)<span class="block text-[11px] font-semibold text-yellow-700">{{ $other->newspaper }}</span>@endif
                                    <span class="line-clamp-2 text-sm font-semibold leading-6 text-slate-800 transition group-hover:text-brand">{{ $other->title }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </aside>
            @endif
        </div>
    </section>
@endsection
