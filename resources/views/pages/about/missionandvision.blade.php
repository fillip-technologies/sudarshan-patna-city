@extends('layouts.app')

@section('title', 'Mission, Vision & Core Values | Sudarshan Central School, Patna City')
@section('meta_description', 'The mission, vision and vision, mission and core values of Sudarshan Central School, Patna City: quality education that builds knowledge, discipline, creativity and values.')

@section('meta')
    <link rel="canonical" href="{{ url('mission-vision') }}" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Mission, Vision & Core Values | Sudarshan Central School" />
    <meta property="og:description" content="Quality education, strong values and equal opportunity for every child." />
    <meta property="og:url" content="{{ url('mission-vision') }}" />
    <meta property="og:image" content="{{ asset('sudharsan-city-image/science-exhibition.jpg') }}" />
    <meta name="twitter:card" content="summary_large_image" />
@endsection

@section('content')
    <x-layout.nav page="Mission, Vision & Core Values" banner="/sudharsan-city-image/campus-playground.jpg" />
    <x-about.mission-vision-corevalues />
@endsection
