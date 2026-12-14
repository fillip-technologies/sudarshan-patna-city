{{--
    Contact page (v3 UI + Patna City details, 2026-12-14).
    Source of truth: SCHOOL_DETAILS.md.
    Displays 3 elevated contact cards (Visit Us, Call Us, Email Us), followed by the shared
    "Get in Touch" enquiry form + map (components/shared/enquiry-map.blade.php).
    Master Poppins font, brand blue #00327b / brand-dark / yellow-400 / white.
--}}
@php
    $address = config('school.address');
    $phone = config('school.phone');
    $email = config('school.email');
    $mapQuery = config('school.name') . ', ' . $address;
    $cards = [
        [
            'icon' => 'fa-location-dot',
            'label' => 'Visit Us',
            'action' => 'Open in Maps',
            'lines' => [
                [config('school.name') . ', ' . $address, 'https://www.google.com/maps/search/?api=1&query=' . urlencode($mapQuery)],
            ],
        ],
        [
            'icon' => 'fa-phone',
            'label' => 'Call Us',
            'action' => 'Tap to Call',
            'lines' => [
                [$phone, 'tel:' . str_replace(' ', '', $phone)],
            ],
        ],
        [
            'icon' => 'fa-envelope',
            'label' => 'Email Us',
            'action' => 'Send an Email',
            'lines' => [
                [$email, 'mailto:' . $email],
            ],
        ],
    ];
@endphp

<section class="relative w-full overflow-hidden bg-[#F5F8FD] py-14 md:py-20">
    <div class="pointer-events-none absolute -left-20 top-0 h-64 w-64 rounded-full bg-yellow-400/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-20 bottom-0 h-72 w-72 rounded-full bg-brand/5 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-600">
                <span class="h-0.5 w-8 bg-yellow-400"></span>
                We Are Here to Help
                <span class="h-0.5 w-8 bg-yellow-400"></span>
            </p>
            <h1 class="mt-3 text-3xl font-extrabold leading-tight text-brand md:text-4xl">Contact Us</h1>
            <p class="mt-3 text-sm leading-relaxed text-slate-600 md:text-base">
                Reach out to Sudarshan Central School, Patna City for admissions, campus visits or general enquiries.
            </p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($cards as $card)
                <div class="group flex flex-col items-center rounded-[1.75rem] bg-white p-7 text-center shadow-lg shadow-brand/10 ring-1 ring-brand/10 transition duration-500 hover:-translate-y-1.5 hover:shadow-2xl hover:shadow-brand/20">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand text-xl text-yellow-400 shadow-md transition duration-300 group-hover:scale-105 group-hover:bg-yellow-400 group-hover:text-brand">
                        <i class="fas {{ $card['icon'] }}"></i>
                    </span>

                    <h2 class="mt-5 text-xl font-extrabold text-brand">{{ $card['label'] }}</h2>
                    <span class="mt-2 block h-0.5 w-8 rounded-full bg-yellow-400 transition-all duration-300 group-hover:w-14"></span>

                    <div class="mt-4 flex-1 space-y-1.5 text-sm leading-relaxed text-slate-600">
                        @foreach ($card['lines'] as [$text, $href])
                            <a href="{{ $href }}" @if (str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif
                                class="block break-words font-medium text-slate-700 transition hover:text-brand">
                                {{ $text }}
                            </a>
                        @endforeach
                    </div>

                    @php $primaryHref = $card['lines'][0][1]; @endphp
                    <a href="{{ $primaryHref }}" @if (str_starts_with($primaryHref, 'http')) target="_blank" rel="noopener" @endif
                        class="mt-6 inline-flex items-center gap-2 rounded-full bg-[#F5F8FD] px-4 py-2 text-xs font-bold uppercase tracking-wider text-brand ring-1 ring-brand/10 transition hover:bg-brand hover:text-white">
                        {{ $card['action'] }} <i class="fas fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-shared.enquiry-map kicker="Write to Us" title="Send Us a Message" />
