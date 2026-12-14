@extends('layouts.app')

@section('title', 'Admission Overview | Sudarshan Central School, Patna City')
@section('meta_description', 'Admissions open at Sudarshan Central School, Patna City. Learn about the admission process, documents required, and send an enquiry or register online.')

@section('content')
    <x-layout.nav page="Admission Overview" banner="/sudharsan-city-image/school-assembly-group.jpg" />
    <x-admission.tabs active="admission-overview" />
    <x-admission.admission-enquiry />
@endsection
