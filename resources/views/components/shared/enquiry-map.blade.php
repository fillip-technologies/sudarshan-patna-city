{{--
    "Get in Touch" section: enquiry form on the left, school map on the right.
    Used on the homepage (after Gallery Highlights) and on the Contact page.

    The form is the site's existing dynamic Admission Enquiry form:
    it posts to route('enquery.store') (FormController@storeData), is saved in the `enenquiries` table,
    and shows in Admin > Enquiry Forms (/list/enquiry), with Excel export and delete.
    form_source=inline tells this form (not the pop-up) to show the errors and old values after a failed submit.
    Master Poppins font, blue #00327b / white / yellow.
--}}
@props(['title' => 'Get in Touch', 'kicker' => 'Admission Enquiry'])

@php
    $address = config('school.name') . ', ' . config('school.address');
    $mapSrc = config('school.map_embed');
    $phone = config('school.phone');
    $email = config('school.email');
    $mine = old('form_source') === 'inline';           // errors / old values belong to this form
    $val = fn ($k) => $mine ? old($k) : '';
    $classes = ['Pre-Nursery', 'Nursery', 'LKG', 'UKG', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII'];
    $input = 'w-full rounded-xl border-2 border-transparent bg-slate-100 py-3.5 pl-11 pr-4 text-sm font-medium text-slate-800 placeholder-slate-500 outline-none transition focus:border-yellow-400 focus:bg-white focus:ring-4 focus:ring-yellow-400/20';
    $icon = 'pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-brand/60';
    $fields = [
        ['student_name', 'text', 'Student Name*', 'fa-user-graduate'],
        ['mobile_number', 'tel', 'Mobile Number*', 'fa-phone'],
        ['father_name', 'text', "Father's Name*", 'fa-user'],
        ['mother_name', 'text', "Mother's Name*", 'fa-user'],
    ];
@endphp


<section id="enquiry" class="relative w-full scroll-mt-24 overflow-hidden bg-brand-dark py-16 md:py-24">
    <span class="pointer-events-none absolute -left-24 top-10 h-80 w-80 rounded-full bg-yellow-400/10 blur-3xl"></span>
    <span class="pointer-events-none absolute -right-24 bottom-0 h-96 w-96 rounded-full bg-white/5 blur-3xl"></span>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">

        <div class="mx-auto max-w-2xl text-center">
            <p class="inline-flex items-center gap-3 text-xs font-bold uppercase tracking-[0.25em] text-yellow-400">
                <span class="h-0.5 w-8 bg-yellow-400"></span>{{ $kicker }}<span class="h-0.5 w-8 bg-yellow-400"></span>
            </p>
            <h2 class="mt-3 text-3xl font-extrabold text-white md:text-4xl">{{ $title }}</h2>
            <p class="mt-4 text-blue-100">
                Have a question about admissions or school life? Send us your details and our team will call you back.
            </p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-[1.15fr_1fr]">

            {{-- Form card --}}
            <div class="rounded-[2rem] bg-white p-6 shadow-2xl shadow-black/30 sm:p-9">
                <div class="mb-6 flex items-center gap-4">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-400 text-xl text-brand shadow-md">
                        <i class="fas fa-paper-plane"></i>
                    </span>
                    <div>
                        <h3 class="text-xl font-extrabold text-brand">Send an Enquiry</h3>
                        <p class="text-xs text-slate-500">Fields marked * are required</p>
                    </div>
                </div>

                @if ($mine && $errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        <p class="font-semibold">Please check the form:</p>
                        <ul class="mt-1 list-disc pl-5">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('enquery.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="form_source" value="inline">

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach ($fields as [$name, $type, $ph, $fa])
                            <div class="relative">
                                <i class="fas {{ $fa }} {{ $icon }}"></i>
                                <input type="{{ $type }}" name="{{ $name }}" value="{{ $val($name) }}" placeholder="{{ $ph }}" required
                                    @if ($type === 'tel') inputmode="numeric" maxlength="15" @else maxlength="255" @endif
                                    class="{{ $input }} {{ $mine && $errors->has($name) ? '!border-red-400' : '' }}">
                            </div>
                        @endforeach

                        <div class="relative">
                            <i class="fas fa-book-open {{ $icon }}"></i>
                            <select name="class" required class="{{ $input }} appearance-none {{ $mine && $errors->has('class') ? '!border-red-400' : '' }}">
                                <option value="" disabled @selected(! $val('class'))>Class Applying For*</option>
                                @foreach ($classes as $cls)
                                    <option value="{{ $cls }}" @selected($val('class') === $cls)>{{ $cls }}</option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
                        </div>

                        <div class="relative">
                            <i class="fas fa-location-dot {{ $icon }}"></i>
                            <input type="text" name="current_location" value="{{ $val('current_location') }}" placeholder="Current Location*" required maxlength="255"
                                class="{{ $input }} {{ $mine && $errors->has('current_location') ? '!border-red-400' : '' }}">
                        </div>
                    </div>

                    <div class="relative">
                        <i class="fas fa-comment-dots pointer-events-none absolute left-4 top-4 text-sm text-brand/60"></i>
                        <textarea name="message" rows="4" placeholder="Your Message*" required
                            class="{{ $input }} resize-none {{ $mine && $errors->has('message') ? '!border-red-400' : '' }}">{{ $val('message') }}</textarea>
                    </div>

                    <button type="submit"
                        class="group inline-flex w-full items-center justify-center gap-3 rounded-2xl bg-brand px-6 py-4 text-sm font-extrabold uppercase tracking-wider text-white shadow-lg shadow-brand/30 transition duration-300 hover:-translate-y-0.5 hover:bg-yellow-400 hover:text-brand">
                        Submit Enquiry
                        <i class="fas fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                    </button>

                    <p class="flex items-center justify-center gap-2 text-xs text-slate-400">
                        <i class="fas fa-lock"></i> We respect your privacy. Your details will not be shared.
                    </p>
                </form>
            </div>

            {{-- Right: contact tiles + map --}}
            <div class="flex min-w-0 flex-col gap-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <a href="tel:{{ str_replace(' ', '', $phone) }}" class="group flex items-center gap-4 rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur transition hover:bg-white/20">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-yellow-400 text-brand"><i class="fas fa-phone"></i></span>
                        <span class="min-w-0 text-white">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-yellow-300">Call us</span>
                            <span class="block text-sm font-semibold">{{ $phone }}</span>
                            <span class="block truncate text-xs text-blue-100">{{ $email }}</span>
                        </span>
                    </a>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}" target="_blank" rel="noopener"
                        class="group flex items-center gap-4 rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur transition hover:bg-white/20">
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-yellow-400 text-brand"><i class="fas fa-location-dot"></i></span>
                        <span class="min-w-0 text-white">
                            <span class="block text-[11px] font-bold uppercase tracking-wider text-yellow-300">Visit us</span>
                            <span class="block text-sm font-semibold leading-snug">Guzri Bazar, Near Sri Guru Govind Singh Hospital, Patna City, Patna - 800008</span>
                        </span>
                    </a>
                </div>

                {{-- Live Google map (all screen sizes) --}}
                <div class="relative isolate h-[340px] w-full overflow-hidden rounded-[2rem] bg-slate-100 shadow-2xl shadow-black/30 ring-4 ring-white/10 sm:h-[380px] lg:h-auto lg:min-h-[320px] lg:flex-1"
                    style="position:relative;width:100%;min-height:320px;">
                    <iframe src="{{ $mapSrc }}" title="Map: Sudarshan Central School, Patna City"
                        width="100%" height="100%"
                        class="absolute inset-0 block h-full w-full border-0"
                        style="position:absolute;top:0;right:0;bottom:0;left:0;width:100%;height:100%;border:0;display:block;"
                        allowfullscreen=""
                        referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($address) }}" target="_blank" rel="noopener"
                        class="absolute bottom-4 right-4 z-10 inline-flex items-center gap-2 rounded-full bg-yellow-400 px-5 py-2.5 text-xs font-extrabold uppercase tracking-wider text-brand shadow-lg transition hover:bg-white">
                        Get Directions <i class="fas fa-arrow-up-right-from-square"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if ($mine && $errors->any())
        <script>document.addEventListener('DOMContentLoaded', () => document.getElementById('enquiry').scrollIntoView());</script>
    @endif

</section>
