@extends('layouts.app')

@section('title', config('school.full_name'))
@section('meta_description', 'Welcome to ' . config('school.full_name') . ' (' . config('school.short_address') . '). Established ' . config('school.established') . ' — ' . config('school.tagline') . '.')

@section('meta')
    <!--Canonical tag-->
    <link rel="canonical" href="{{ url('/') }}" />

    <!--Twitter card-->
    <meta name="twitter:title" content="{{ config('school.full_name') }}" />
    <meta name="twitter:url" content="{{ url('/') }}" />
    <meta name="twitter:description"
        content="Welcome to {{ config('school.full_name') }} ({{ config('school.short_address') }}). Established {{ config('school.established') }} — {{ config('school.tagline') }}." />
    <meta name="twitter:image"
        content="{{ asset(config('school.og_image')) }}" />
    <meta name="twitter:card" content="summary_large_image" />



    <!--Og Image-->
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ config('school.full_name') }}" />
    <meta property="og:description"
        content="Welcome to {{ config('school.full_name') }} ({{ config('school.short_address') }}). Established {{ config('school.established') }} — {{ config('school.tagline') }}." />
    <meta property="og:url" content="{{ url('/') }}" />
    <meta property="og:site_name" content="{{ config('school.full_name') }}" />
    <meta property="og:image"
        content="{{ asset(config('school.og_image')) }}" />
    <meta property="og:image:secure_url"
        content="{{ asset(config('school.og_image_alt')) }}" />
    <meta property="og:image:alt" content="{{ config('school.full_name') }}" />
    <meta property="og:image:type" content="image/jpeg" />
@endsection


@section('content')
    <x-home.slider :sliders="$sliders" :hnews="$hnews" />
    <x-home.founders />
    <x-home.notice-board :notices="$vnews" />
    <x-home.mission-vision />
    <x-home.founder-message />
    <x-home.trustees />
    {{-- Hidden for now (old "Learning Begins With Us" About section). Remove the comment marks to show it again. --}}
    <x-home.facilities />
    <x-home.insights />
    {{-- Hidden on request (2026-12-10): old numbers strip (18+ years, 3000+ students...) and "Our School Information" (another school's photo and campus figures). Remove the comment to show again. --}}
    {{-- <x-home.stat-section /> --}}
    {{-- <x-home.campus-information /> --}}
    {{-- Hidden on request (2026-12-10): famous quotes strip (Malcolm X, Aristotle...). Remove the comment to show again. --}}
    {{-- <x-home.quote /> --}}
    <x-home.authority />
    <x-home.awards />
    {{-- Hidden on request (2026-12-10): "O'Quinn Schools" events slider (empty images), "Global Learning With Germany" and the partner logos strip (Goethe, Torrins...). Remove the comment to show again. --}}
    {{-- <x-home.highlights :schoolevent="$schoolevent" /> --}}
    {{-- Hidden on request (2026-12-10): alumni section "See Yourself Here" (empty). Remove the comment to show again. --}}
    {{-- <x-home.students-testimonials :alumni="$alumni" /> --}}
    {{-- <x-home.germany /> --}}
    {{-- "Recent Activities" was replaced by Media Coverage (2026-12-23). Events are still on /events. --}}
    <x-home.media-coverage :items="$mediaCoverage" />
    <x-home.news-event :galleries="$galleries" />

    {{-- Get in Touch: enquiry form (Admin > Enquiry Forms) + map. Same component as the Contact page. --}}
    <x-shared.enquiry-map />
    {{-- <x-home.partners /> --}}
@endsection
