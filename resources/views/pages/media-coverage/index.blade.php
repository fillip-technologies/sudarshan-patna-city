{{-- All newspaper clippings (/media-coverage), newest added first. Managed in Admin > Media Coverage. --}}
@extends('layouts.app')

@php $items = \App\Models\MediaCoverage::latest('id')->get(); @endphp

@section('title', 'Media Coverage | Sudarshan Central School, Patna City')
@section('meta_description', 'Newspaper reports about students and events of Sudarshan Central School, Patna City.')

@section('content')
    <x-layout.nav page="Media Coverage" banner="/sudharsan-city-image/school-assembly-group.jpg" />

    <section class="w-full bg-[#F5F8FD] py-14 md:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                    <span class="h-0.5 w-8 bg-yellow-400"></span> In the News
                </p>
                <h1 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">Media Coverage</h1>
                <p class="mt-2.5 text-sm leading-relaxed text-slate-600 md:text-base">
                    Our students and school events as reported by local newspapers.
                </p>
            </div>

            @if ($items->isEmpty())
                <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">
                    <i class="far fa-newspaper mb-3 text-4xl text-slate-300"></i>
                    <p class="font-medium">No news added yet. Check back soon!</p>
                </div>
            @else
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($items as $item)
                        <a href="{{ url('media-coverage/' . $item->id) }}"
                            class="group flex flex-col overflow-hidden rounded-3xl bg-white shadow-lg shadow-brand/10 ring-1 ring-brand/10 transition duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-brand/20">
                            <span class="relative block aspect-[4/3] border-b-4 border-yellow-400 bg-gradient-to-br from-brand to-brand-dark">
                                <img src="{{ asset($item->image) }}" alt="Newspaper clipping: {{ $item->title }}" loading="lazy"
                                    class="absolute inset-0 h-full w-full object-contain p-4 drop-shadow-xl">
                            </span>
                            <span class="flex flex-1 flex-col p-6">
                                <span class="text-xs font-semibold text-yellow-700">
                                    {{ collect([$item->newspaper, $item->published_on?->format('d M Y')])->filter()->implode(' · ') ?: 'Newspaper Report' }}
                                </span>
                                <span class="mt-1.5 line-clamp-2 text-lg font-bold leading-relaxed text-brand">{{ $item->title }}</span>
                                @if ($item->description)
                                    <span class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ $item->description }}</span>
                                @endif
                                <span class="mt-auto inline-flex items-center gap-2 pt-4 text-sm font-semibold text-brand">
                                    Read Full News <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                                </span>
                            </span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
