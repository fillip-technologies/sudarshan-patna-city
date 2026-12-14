{{--
    One facility page (used by every page in resources/views/pages/facilities).
    Content and photos come from resources/data/facilities.php, looked up by slug.
    Redesigned: split hero (title + framed photo), content in a white card, sidebar with icon pills.
    Font comes from the master layout.
--}}
@props(['slug'])

@php
    $facilities = include resource_path('data/facilities.php');
    $f = collect($facilities)->firstWhere('slug', $slug);
    $photo = fn ($p) => $p && file_exists(public_path($p)) ? asset($p) : null;
    $img = $photo($f['page']) ?? $photo($f['home']);
@endphp

{{-- Hero --}}
<section class="relative w-full overflow-hidden bg-brand-dark">
    @if ($img)
        <img src="{{ $img }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full scale-110 object-cover blur-md brightness-[0.45]">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-brand-dark/95 via-brand/70 to-brand/20"></div>

    <div class="relative mx-auto grid max-w-6xl items-center gap-8 px-4 py-12 sm:px-6 md:py-16 lg:grid-cols-[1.1fr_1fr]">
        <div>
            <p class="flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-300">
                <span class="h-0.5 w-8 bg-yellow-400"></span>School Facilities
            </p>
            <div class="mt-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-400 text-2xl text-brand shadow-lg">
                <i class="fas {{ $f['icon'] }}"></i>
            </div>
            <h1 class="mt-4 text-3xl font-extrabold leading-tight text-white md:text-5xl">{{ $f['title'] }}</h1>
            <p class="mt-3 max-w-md text-base leading-relaxed text-blue-100 md:text-lg">{{ $f['tagline'] }}</p>
        </div>
        @if ($img)
            <div class="overflow-hidden rounded-3xl border-4 border-white/20 shadow-2xl shadow-black/40">
                <img src="{{ $img }}" alt="{{ $f['title'] }} at Sudarshan Central School" class="aspect-[16/10] w-full object-cover">
            </div>
        @endif
    </div>
    <span class="absolute inset-x-0 bottom-0 h-1.5 bg-yellow-400"></span>
</section>

{{-- Content + sidebar --}}
<section class="w-full bg-[#F5F8FD] py-12 md:py-16">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_18rem] lg:gap-10">

        <article class="min-w-0 space-y-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-brand/10 sm:p-8 md:p-10">
            @foreach ($f['blocks'] as $b)
                @switch($b[0])
                    @case('lead')
                        <p class="border-l-4 border-yellow-400 pl-5 text-lg font-medium leading-relaxed text-slate-800 md:text-xl">{{ $b[1] }}</p>
                        @break

                    @case('p')
                        <p class="text-base leading-relaxed text-slate-600">{{ $b[1] }}</p>
                        @break

                    @case('h')
                        <h2 class="!mt-10 flex items-center gap-3 text-xl font-bold text-brand md:text-2xl">
                            <span class="h-7 w-1.5 shrink-0 rounded-full bg-yellow-400"></span>{{ $b[1] }}
                        </h2>
                        @break

                    @case('cards')
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($b[1] as $c)
                                <div class="group rounded-2xl bg-[#F5F8FD] p-5 ring-1 ring-brand/10 transition hover:-translate-y-1 hover:bg-white hover:shadow-lg">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand text-sm font-bold text-yellow-400 transition group-hover:bg-yellow-400 group-hover:text-brand">{{ $loop->iteration }}</span>
                                    <h3 class="mt-3 font-bold text-brand">{{ $c[0] }}</h3>
                                    <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $c[1] }}</p>
                                </div>
                            @endforeach
                        </div>
                        @break

                    @case('list')
                        <ul class="grid gap-3 sm:grid-cols-2">
                            @foreach ($b[1] as $li)
                                <li class="flex gap-3 rounded-xl bg-[#F5F8FD] p-3.5 text-sm text-slate-700">
                                    <i class="fas fa-circle-check mt-0.5 text-brand"></i><span>{{ $li }}</span>
                                </li>
                            @endforeach
                        </ul>
                        @break

                    @case('chips')
                        <div class="flex flex-wrap gap-2.5">
                            @foreach ($b[1] as $chip)
                                <span class="inline-flex items-center gap-2 rounded-full bg-brand px-4 py-2 text-sm font-medium text-white shadow-sm">
                                    <i class="fas fa-check text-[10px] text-yellow-400"></i>{{ $chip }}
                                </span>
                            @endforeach
                        </div>
                        @break

                    @case('quote')
                        <blockquote class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand to-brand-dark px-7 py-6 text-base font-semibold leading-relaxed text-white shadow-lg md:text-lg">
                            <i class="fas fa-quote-left absolute right-5 top-4 text-4xl text-white/10"></i>
                            <span class="absolute inset-y-0 left-0 w-1.5 bg-yellow-400"></span>
                            <span class="relative">{{ $b[1] }}</span>
                        </blockquote>
                        @break

                    @case('split')
                        <div class="grid items-stretch gap-4 sm:grid-cols-2">
                            <div class="flex flex-col justify-center rounded-2xl bg-[#F5F8FD] p-6 ring-1 ring-brand/10">
                                <h3 class="font-bold text-brand">{{ $b[1] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $b[2] }}</p>
                            </div>
                            @if ($src = $photo($b[3]))
                                <img src="{{ $src }}" alt="{{ $b[1] }}" loading="lazy" class="aspect-[4/3] h-full w-full rounded-2xl object-cover shadow-md">
                            @endif
                        </div>
                        @break

                    @case('image')
                        @if ($src = $photo($b[1]))
                            <figure class="overflow-hidden rounded-2xl shadow-md sm:max-w-sm">
                                <img src="{{ $src }}" alt="{{ $b[2] ?? $f['title'] }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                            </figure>
                        @endif
                        @break
                @endswitch
            @endforeach
        </article>

        {{-- Sidebar --}}
        <aside class="lg:sticky lg:top-6 lg:self-start">
            <x-layout.sidebar :active="$slug" />
        </aside>

    </div>
</section>
