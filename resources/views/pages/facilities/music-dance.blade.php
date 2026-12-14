{{-- Facility page. Content and photos: resources/data/facilities.php (slug "music-dance"). --}}
@extends('layouts.app')

@php
    $facility = collect(include resource_path('data/facilities.php'))->firstWhere('slug', 'music-dance');
@endphp

@section('title', $facility['title'] . ' | ' . config('school.full_name'))
@section('meta_description', $facility['summary'])

@section('content')
    <x-layout.nav :page="'Facilities / ' . $facility['title']" />
    <x-facilities.detail slug="music-dance" />
@endsection
