{{--
    One Academics page (Activity Calendar, Education Policy, Educational Excursions, Fee Structure).
    Added 2026-12-16. Content and photos come from resources/data/academics.php, looked up by slug.
    Same design as the facility pages (components/facilities/detail.blade.php), with an Academics sidebar
    and extra block types: timeline, fees, note, links, contact.
--}}
@props(['slug'])

@php
    $pages = include resource_path('data/academics.php');
    $a = collect($pages)->firstWhere('slug', $slug);
    $photo = fn ($p) => $p && file_exists(public_path($p)) ? asset($p) : null;
    $img = $photo($a['page'] ?? null);
    $phone = config('school.phone');
    $email = config('school.email');
@endphp

{{-- Hero --}}
{{-- Updated 2026-12-16: the photo is shown clearly as the background (no blur, no blue cover),
     with a dark fade only on the left behind the text. Shorter height. --}}
<section class="relative flex h-[220px] w-full items-center overflow-hidden bg-brand-dark sm:h-[260px] md:h-[300px]">
    @if ($img)
        <img src="{{ $img }}" alt="{{ $a['title'] }} at Sudarshan Central School"
            class="absolute inset-0 h-full w-full object-cover object-center">
    @endif
    <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/35 to-transparent"></div>
    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-black/40 to-transparent"></div>

    <div class="relative mx-auto w-full max-w-6xl px-4 sm:px-6">
        <p class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.25em] text-yellow-300 drop-shadow">
            <span class="h-0.5 w-8 bg-yellow-400"></span>Academics
        </p>
        <h1 class="mt-3 flex items-center gap-3 text-2xl font-bold leading-tight text-white drop-shadow-lg md:text-4xl">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-yellow-400 text-base text-brand shadow-lg md:h-11 md:w-11 md:text-lg">
                <i class="fas {{ $a['icon'] }}"></i>
            </span>
            {{ $a['title'] }}
        </h1>
        <p class="mt-2 max-w-lg text-sm leading-relaxed text-white/90 drop-shadow md:text-base">{{ $a['tagline'] }}</p>
    </div>
    <span class="absolute inset-x-0 bottom-0 h-1.5 bg-yellow-400"></span>
</section>

{{-- Content + sidebar --}}
<section class="w-full bg-[#F5F8FD] py-12 md:py-16">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 sm:px-6 lg:grid-cols-[1fr_18rem] lg:gap-10">

        <article class="min-w-0 space-y-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-brand/10 sm:p-8 md:p-10">
            @foreach ($a['blocks'] as $b)
                @switch($b[0])
                    @case('lead')
                        <p class="border-l-4 border-yellow-400 pl-5 text-base leading-relaxed text-slate-700 md:text-[17px]">{{ $b[1] }}</p>
                        @break

                    @case('p')
                        <p class="text-base leading-relaxed text-slate-600">{{ $b[1] }}</p>
                        @break

                    @case('h')
                        <h2 class="!mt-10 flex items-center gap-3 text-lg font-semibold text-brand md:text-xl">
                            <span class="h-6 w-1.5 shrink-0 rounded-full bg-yellow-400"></span>{{ $b[1] }}
                        </h2>
                        @break

                    @case('cards')
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($b[1] as $c)
                                <div class="group rounded-2xl bg-[#F5F8FD] p-5 ring-1 ring-brand/10 transition hover:-translate-y-1 hover:bg-white hover:shadow-lg">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand text-sm font-semibold text-yellow-400 transition group-hover:bg-yellow-400 group-hover:text-brand">{{ $loop->iteration }}</span>
                                    <h3 class="mt-3 text-[15px] font-semibold text-brand">{{ $c[0] }}</h3>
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
                                <span class="inline-flex items-center gap-2 rounded-full bg-brand px-3.5 py-1.5 text-[13px] font-medium text-white shadow-sm">
                                    <i class="fas fa-check text-[10px] text-yellow-400"></i>{{ $chip }}
                                </span>
                            @endforeach
                        </div>
                        @break

                    @case('quote')
                        <blockquote class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand to-brand-dark px-7 py-5 text-base font-medium leading-relaxed text-white shadow-lg">
                            <i class="fas fa-quote-left absolute right-5 top-4 text-4xl text-white/10"></i>
                            <span class="absolute inset-y-0 left-0 w-1.5 bg-yellow-400"></span>
                            <span class="relative">{{ $b[1] }}</span>
                        </blockquote>
                        @break

                    @case('split')
                        <div class="grid items-stretch gap-4 sm:grid-cols-2">
                            <div class="flex flex-col justify-center rounded-2xl bg-[#F5F8FD] p-6 ring-1 ring-brand/10">
                                <h3 class="text-[15px] font-semibold text-brand">{{ $b[1] }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $b[2] }}</p>
                            </div>
                            @if ($src = $photo($b[3]))
                                <img src="{{ $src }}" alt="{{ $b[1] }}" loading="lazy" class="aspect-[4/3] h-full w-full rounded-2xl object-cover shadow-md">
                            @endif
                        </div>
                        @break

                    {{-- Month-by-month list: [when, title, text] --}}
                    @case('timeline')
                        <ol class="relative space-y-4 border-l-2 border-brand/15 pl-6 sm:ml-2">
                            @foreach ($b[1] as [$when, $title, $text])
                                <li class="relative">
                                    <span class="absolute -left-[2.05rem] top-3 flex h-4 w-4 items-center justify-center rounded-full bg-yellow-400 ring-4 ring-white"></span>
                                    <div class="flex flex-col gap-3 rounded-2xl bg-[#F5F8FD] p-4 ring-1 ring-brand/10 transition hover:bg-white hover:shadow-md sm:flex-row sm:items-center">
                                        <span class="inline-flex w-fit shrink-0 items-center justify-center rounded-full bg-brand px-3.5 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-yellow-300 sm:w-28">{{ $when }}</span>
                                        <div>
                                            <h3 class="text-[15px] font-semibold text-brand">{{ $title }}</h3>
                                            <p class="mt-0.5 text-sm leading-relaxed text-slate-600">{{ $text }}</p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                        @break

                    {{-- Fee table: [column headings, rows]; first column is the class, null shows a dash --}}
                    @case('fees')
                        <div class="overflow-x-auto rounded-2xl ring-1 ring-brand/10">
                            <table class="w-full whitespace-nowrap text-sm">
                                <thead class="bg-brand text-white">
                                    <tr>
                                        @foreach ($b[1] as $head)
                                            <th scope="col" class="px-3 py-3 font-semibold {{ $loop->first ? 'text-left' : 'text-right' }}">{{ $head }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="text-slate-700">
                                    @foreach ($b[2] as $row)
                                        <tr class="{{ $loop->even ? 'bg-[#F5F8FD]' : 'bg-white' }}">
                                            @foreach ($row as $cell)
                                                @if ($loop->first)
                                                    <th scope="row" class="px-3 py-3 text-left font-semibold text-brand">{{ $cell }}</th>
                                                @else
                                                    <td class="px-3 py-3 text-right">{{ $cell === null ? '–' : '₹' . number_format($cell) }}</td>
                                                @endif
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @break

                    @case('note')
                        <p class="flex gap-3 rounded-2xl bg-yellow-50 p-4 text-sm leading-relaxed text-slate-700 ring-1 ring-yellow-400/40">
                            <i class="fas fa-circle-info mt-0.5 text-yellow-600"></i><span>{{ $b[1] }}</span>
                        </p>
                        @break

                    {{-- Buttons to other pages: [text, href, icon] --}}
                    @case('links')
                        <div class="flex flex-wrap gap-3 !mt-8">
                            @foreach ($b[1] as [$text, $href, $icon])
                                <a href="{{ url($href) }}"
                                    class="group inline-flex items-center gap-2 rounded-full bg-[#F5F8FD] py-2 pl-2 pr-4 text-sm font-semibold text-brand ring-1 ring-brand/15 transition hover:-translate-y-0.5 hover:bg-brand hover:text-white">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand text-[11px] text-yellow-400 transition group-hover:bg-yellow-400 group-hover:text-brand">
                                        <i class="fas {{ $icon }}"></i>
                                    </span>
                                    {{ $text }}
                                </a>
                            @endforeach
                        </div>
                        @break

                    {{-- School office contact card: [title, text] --}}
                    @case('contact')
                        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-brand to-brand-dark p-6 text-white shadow-lg sm:p-7">
                            <span class="absolute inset-y-0 left-0 w-1.5 bg-yellow-400"></span>
                            <h3 class="text-lg font-semibold">{{ $b[1] }}</h3>
                            <p class="mt-1 text-sm text-blue-100">{{ $b[2] }}</p>
                            <div class="mt-5 flex flex-wrap gap-3">
                                <a href="tel:{{ str_replace(' ', '', $phone) }}"
                                    class="inline-flex items-center gap-2 rounded-full bg-yellow-400 px-4 py-2 text-sm font-semibold text-brand transition hover:bg-white">
                                    <i class="fas fa-phone"></i>{{ $phone }}
                                </a>
                                <a href="mailto:{{ $email }}"
                                    class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white hover:text-brand">
                                    <i class="fas fa-envelope"></i><span class="break-all">{{ $email }}</span>
                                </a>
                                <button type="button" onclick="openEnquiryForm()"
                                    class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/25 transition hover:bg-white hover:text-brand">
                                    <i class="fas fa-file-pen"></i>Send Enquiry
                                </button>
                            </div>
                        </div>
                        @break
                @endswitch
            @endforeach
        </article>

        {{-- Sidebar: Academics pages --}}
        <aside class="lg:sticky lg:top-28 lg:self-start">
            <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-brand/10">
                <h2 class="flex items-center gap-2 bg-gradient-to-r from-brand to-brand-dark px-5 py-3.5 text-[13px] font-semibold uppercase tracking-wider text-white">
                    <i class="fas fa-graduation-cap text-yellow-300"></i>Academics
                </h2>
                <ul class="space-y-1 p-2.5">
                    @foreach ($pages as $item)
                        @php $on = $item['slug'] === $slug; @endphp
                        <li>
                            <a href="{{ url($item['slug']) }}" @if ($on) aria-current="page" @endif
                                class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm transition {{ $on ? 'bg-brand font-semibold text-white shadow-md' : 'text-slate-700 hover:bg-[#F5F8FD] hover:text-brand' }}">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs transition {{ $on ? 'bg-yellow-400 text-brand' : 'bg-brand/10 text-brand group-hover:bg-brand group-hover:text-yellow-400' }}">
                                    <i class="fas {{ $item['icon'] }}"></i>
                                </span>
                                <span class="flex-1">{{ $item['title'] }}</span>
                                <i class="fas fa-chevron-right text-[10px] {{ $on ? 'text-yellow-300' : 'opacity-40' }}"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-5 rounded-3xl bg-yellow-400 p-5 text-brand shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[0.2em]">Admissions Open</p>
                <p class="mt-1 text-sm font-medium">Have a question? Our team is happy to help.</p>
                <button type="button" onclick="openEnquiryForm()"
                    class="mt-3 inline-flex items-center gap-2 rounded-full bg-brand px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-dark">
                    <i class="fas fa-file-pen text-yellow-400"></i>Admission Enquiry
                </button>
            </div>
        </aside>

    </div>
</section>
