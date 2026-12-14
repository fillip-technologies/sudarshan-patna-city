{{--
    One notice in full (/notices/{id}). Dynamic: the notice text (rich text from Admin > Notice), its date,
    and its link (shown as a button, e.g. a PDF). Sidebar: other latest notices.
    $id comes from the route. Unknown id -> 404.
--}}
@extends('layouts.app')

@use('Illuminate\Support\Str')
@use('Illuminate\Support\Carbon')

@php
    $notice = \App\Models\HNews::where('type', 'v')->find($id);
    abort_if(! $notice, 404);

    $date = $notice->created_at ? Carbon::parse($notice->created_at) : null;
    $plain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', $notice->notice)))));

    $others = \App\Models\HNews::where('type', 'v')->where('id', '!=', $notice->id)
        ->orderByDesc('id')
        ->limit(5)->get();

    // File uploaded in the admin lives in public/uploads/notices; its path is stored in `link`.
    $file = $notice->link && str_starts_with($notice->link, 'uploads/notices/') && is_file(public_path($notice->link)) ? $notice->link : null;
    $fileUrl = $file ? asset($file) : null;
    $fileType = $file ? (preg_match('/\.pdf$/i', $file) ? 'pdf' : 'image') : null;
@endphp

@section('title', Str::limit($plain, 60) . ' | Notices | Sudarshan Central School')
@section('meta_description', Str::limit($plain, 155))

@section('content')
    <x-layout.nav page="Notices" />
    <x-notices.style title="Notice" />

    <section class="w-full bg-[#F5F8FD] py-12 md:py-16">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_19rem]">

            {{-- Full notice --}}
            <article class="min-w-0 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
                <div class="flex flex-wrap items-center gap-3 border-b border-slate-100 px-6 py-4 sm:px-8">
                    <span class="inline-flex items-center gap-2 rounded-full bg-brand/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider text-brand">
                        <i class="fas fa-bullhorn"></i> Notice
                    </span>
                    @if ($date)
                        <span class="inline-flex items-center gap-2 text-sm text-slate-500">
                            <i class="far fa-calendar text-brand"></i> {{ $date->format('d F Y') }}
                        </span>
                        @if ($date->gt(now()->subDays(7)))
                            <span class="rounded bg-yellow-400 px-1.5 py-0.5 text-[10px] font-bold uppercase text-brand">New</span>
                        @endif
                    @endif
                </div>

                <div class="notice-content px-6 py-6 text-base leading-8 text-slate-700 sm:px-8 sm:py-8 sm:text-lg">
                    {!! $notice->notice !!}
                </div>

                {{-- Attachment uploaded in the admin (image shown inline, PDF in a viewer) --}}
                @if ($file)
                    <div class="px-6 pb-8 sm:px-8">
                        @if ($fileType === 'image')
                            <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-xl ring-1 ring-slate-200">
                                <img src="{{ $fileUrl }}" alt="Notice attachment" class="mx-auto h-auto w-full object-contain">
                            </a>
                        @else
                            <div class="overflow-hidden rounded-xl ring-1 ring-slate-200">
                                <div class="flex items-center gap-3 bg-brand px-4 py-3 text-white">
                                    <i class="fas fa-file-pdf text-xl text-yellow-300"></i>
                                    <span class="min-w-0 flex-1 truncate text-sm font-medium">{{ basename($file) }}</span>
                                </div>
                                <iframe src="{{ $fileUrl }}#view=FitH" title="Notice PDF" class="hidden h-[70vh] w-full bg-slate-100 md:block"></iframe>
                                <p class="px-4 py-4 text-sm text-slate-500 md:hidden">Tap "Open PDF" below to read this notice.</p>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 px-6 py-5 sm:px-8">
                    @if ($file)
                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-2 rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-yellow-400 hover:text-brand">
                            <i class="fas {{ $fileType === 'pdf' ? 'fa-file-pdf' : 'fa-image' }}"></i> {{ $fileType === 'pdf' ? 'Open PDF' : 'View Image' }}
                        </a>
                        <a href="{{ $fileUrl }}" download
                            class="inline-flex items-center gap-2 rounded-lg bg-yellow-400 px-5 py-2.5 text-sm font-semibold text-brand transition hover:bg-yellow-300">
                            <i class="fas fa-download"></i> Download
                        </a>
                    @elseif ($notice->link)
                        <a href="{{ $notice->link }}" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-2 rounded-lg bg-brand px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-yellow-400 hover:text-brand">
                            <i class="fas fa-link"></i> Open Link
                        </a>
                    @endif
                    <a href="{{ url('notices') }}"
                        class="inline-flex items-center gap-2 rounded-lg border-2 border-brand px-5 py-2 text-sm font-semibold text-brand transition hover:bg-brand hover:text-white">
                        <i class="fas fa-arrow-left"></i> All Notices
                    </a>
                </div>
            </article>

            {{-- Other notices --}}
            <aside class="lg:sticky lg:top-6 lg:self-start">
                <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
                    <h2 class="bg-brand px-5 py-3.5 text-sm font-semibold uppercase tracking-wider text-white">
                        <i class="fas fa-bell mr-2 text-yellow-300"></i>Other Notices
                    </h2>
                    @forelse ($others as $o)
                        @php $od = $o->created_at ? Carbon::parse($o->created_at) : null; @endphp
                        <a href="{{ url('notices/' . $o->id) }}" class="group flex gap-3 border-b border-slate-100 px-5 py-3.5 last:border-0 hover:bg-[#F5F8FD]">
                            <span class="w-14 shrink-0 text-xs font-semibold uppercase text-brand">{{ $od ? $od->format('d M') : '' }}</span>
                            <span class="line-clamp-2 text-sm text-slate-700 group-hover:text-brand">
                                {{ Str::limit(trim(html_entity_decode(strip_tags(str_replace('<', ' <', $o->notice)))), 90) }}
                            </span>
                        </a>
                    @empty
                        <p class="px-5 py-4 text-sm text-slate-500">No other notices.</p>
                    @endforelse
                </div>
            </aside>

        </div>
    </section>
@endsection
