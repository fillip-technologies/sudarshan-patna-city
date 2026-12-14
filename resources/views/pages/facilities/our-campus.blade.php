{{-- Facility page. Content and photos: resources/data/facilities.php (slug "our-campus"). --}}
@extends('layouts.app')

@php
    $facility = collect(include resource_path('data/facilities.php'))->firstWhere('slug', 'our-campus');
@endphp

@section('title', $facility['title'] . ' | ' . config('school.full_name'))
@section('meta_description', $facility['summary'])

@section('content')
    <x-layout.nav :page="'Facilities / ' . $facility['title']" />
    <x-facilities.detail slug="our-campus" />
@endsection
