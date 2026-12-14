{{-- Facility page. Content and photos: resources/data/facilities.php (slug "smart-classes"). --}}
@extends('layouts.app')

@php
    $facility = collect(include resource_path('data/facilities.php'))->firstWhere('slug', 'smart-classes');
@endphp

@section('title', $facility['title'] . ' | ' . config('school.full_name'))
@section('meta_description', $facility['summary'])

@section('content')
    <x-layout.nav :page="'Facilities / ' . $facility['title']" />
    <x-facilities.detail slug="smart-classes" />
@endsection
