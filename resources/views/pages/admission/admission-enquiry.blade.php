@extends('layouts.app')

@section('title', 'Admission Enquiry | Sudarshan Central School, Patna City')
@section('meta_description', 'Send an admission enquiry to Sudarshan Central School, Patna City. Our admission team will call you back.')

@section('content')
    <x-layout.nav page="Admission Enquiry" banner="/sudharsan-city-image/school-assembly-group.jpg" />
    <x-admission.tabs active="admission-enquiry" />
    {{-- Same form as the homepage "Get in Touch" section: saved in Admin > Enquiry Forms --}}
    <x-shared.enquiry-map title="Admission Enquiry" kicker="Admissions Open 2027–28" />

    <section class="w-full bg-white py-12">
        <div class="mx-auto flex max-w-4xl flex-col items-center justify-between gap-5 rounded-[2rem] bg-[#F5F8FD] px-7 py-8 text-center ring-1 ring-brand/10 sm:flex-row sm:text-left">
            <div>
                <h2 class="text-xl font-extrabold text-brand">Already decided? Register online.</h2>
                <p class="mt-1 text-sm text-slate-600">Fill in the registration form and get your registration number instantly.</p>
            </div>
            <a href="{{ route('online-registration') }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-brand px-7 py-3.5 text-sm font-extrabold text-white transition hover:bg-yellow-400 hover:text-brand">
                <i class="fas fa-user-plus"></i> Online Registration
            </a>
        </div>
    </section>
@endsection
